# How Taddabur works

## Four Imams

The Four Imams module explains the lives, students, works and methodology of Abu Hanifa, Malik, al-Shafi'i and Ahmad ibn Hanbal. It is read-only for visitors: no sign-in is needed, there is no editing screen, and all content comes from seeders.

Content status (as of 25 November 2026): all text follows one base source, the Four Imams series by Shaykh Ali Hammuda (Islam21c, 2021), which is set in `config/scholars.php`. Where other sources disagree, the pages say so. No scholar has reviewed the content yet, and every source is marked "Pending review". The pages say so.

### What a visitor sees

- **Index page** (`/scholars`, route `scholars.index`): one card per imam, ordered by birth year, with the Arabic name, the school badge and the lifespan in AH. An "About this content" note sits under the cards.
- **Profile page** (`/scholars/{slug}`, route `scholars.show`): a header with the name and school, then seven tabs: Biography, Methodology, Quotes, Famous Students, Major Works, Trials & Tests and Sources. The note under the tabs says whether a scholar has reviewed the section.
- **Slugs:** imam-abu-hanifa, imam-malik, imam-al-shafii and imam-ahmad-ibn-hanbal. An unknown slug returns a 404, and there are no create, edit or delete routes.
- **Sidebar:** lists the four imams in birth order and highlights the current one. On small screens it opens from the "All Scholars" button and closes by tapping the overlay, pressing Escape or choosing a link.

### How a page is built

1. `routes/web.php` maps `/scholars` and `/scholars/{scholar:slug}` to the controller, and Laravel finds the imam by slug.
2. `app/Http/Controllers/ScholarController.php` loads the imam with its teachings, quotes, students, works, sources and claim checks in one go, so the number of queries does not grow with the amount of content.
3. `resources/views/scholars/show.blade.php` builds the header and tabs and includes one partial per tab from `resources/views/scholars/partials`. Arabic text is rendered right to left with the Arabic language attribute.
4. The view extends `resources/views/layouts/scholars.blade.php`, which extends `resources/views/layouts/app.blade.php`, loads `public/css/scholars.css` and `public/js/scholars.js`, and includes the sidebar partial.
5. `app/View/Composers/ScholarSidebarComposer.php` gives the sidebar its list of imams from the database, so the sidebar never needs editing when content changes.
6. Text fields are printed with the `@honor` directive, registered in `app/Providers/AppServiceProvider.php`. It escapes the text first and then wraps the symbol ﷺ in a styled span through `app/Helpers/ArabicHelper.php`.

### Data model

Migrations are in `database/migrations`. Every table below except `scholars` belongs to an imam and is deleted with it.

| Table | Holds | Notes |
| ----- | ----- | ----- |

| `scholars` | One row per imam: name, Arabic name, birth and death year (AH), school, biography, early life, trials | The school is one of hanafi, maliki, shafi_i or hanbali. The slug is unique and used in the URL. |

| `scholar_teachings` | Methodology items | Shown in the order of the `order_index` column. |

| `scholar_quotes` | A quote in Arabic and English with its source | Empty for now, see the rules below. |

| `scholar_students` | Name, optional Arabic name, description | |
| `scholar_works` | Title, optional Arabic title, description | |
| `scholar_sources` | Reference works for an imam, with a status | The status is `pending` (shown as "Pending review") or `reviewed`. New rows start as pending. |

`scholar_claim_checks` | One checked statement with its result and source reference | The result is `found`, `differs` or `unverified`. |

### What we show about checking

The Sources tab lists the reference works and then a "What we checked" part. Every checked statement sits in one of three groups:

- **Found in the cited source:** the passage was read in the work named. It shows what the source says, not that every detail is beyond dispute.
- **Accounts differ:** the sources that were found disagree with each other.
- **Not verified:** the statement could not be checked, so it is not written in the page text.

Each source also carries a badge, "Pending review" or "Reviewed". An imam with no checks yet shows a plain notice that its content has not been individually checked.

Other rules the pages follow:

- No quotes are shown until their wording and source have been checked. The tab says: "No quotes are shown yet. Quotes are added only after their wording and source have been checked."
- The "About this content" note is in `resources/views/scholars/partials/source-note.blade.php`. On a profile page it says "This section has not yet been reviewed by a scholar." until at least one source of that imam is marked reviewed.
- The words "verified" and "authentic" are never used for a statement.
- A source is marked reviewed only after a scholar has confirmed it in writing, and a scholar's name is never shown without their permission.

### Content and seeding

```powershell
php artisan db:seed --class=ScholarSeeder
```

`database/seeders/ScholarSeeder.php` holds the imam profiles, students, works and methodology text. It updates each imam by slug and replaces its students, works and teachings, so running it again is safe. It then calls two more seeders:

- `database/seeders/ScholarSourceSeeder.php` adds missing sources and never changes the status of an existing one.
- `database/seeders/ScholarClaimCheckSeeder.php` replaces the checked statements of every imam.

Rules for editing content:

- Follow the base source in `config/scholars.php`, in our own words. Do not copy its sentences or its translations, and name it on the page.
- Word a disputed point as "reported" or "accounts differ", and add the disagreement to `database/seeders/ScholarClaimCheckSeeder.php` with its source.
- Every statement on a page needs a "found" row that names a part of the base series. A statement that could not be checked goes there as not verified and stays out of the page text.
- An imam whose base source names no books keeps an empty Works tab, and the tab says why.
- A quote needs the Arabic text, an English translation and a source that names the book and page. The seeder test rejects vague sources such as "attributed".

To mark a source as reviewed after a scholar's written confirmation:

```powershell
php artisan tinker --execute="App\Models\ScholarSource::where('title', 'Al-Jawahir al-Mudiyyah')->update(['status' => 'reviewed']);"
```

To give a scholar a review sheet, export every checked statement to a CSV file that opens in Excel, with empty columns for the verdict and the volume and page:

```powershell
php artisan scholars:export-review-sheet "C:\path\to\four-imams-review-sheet.csv"
```

The command is in `app/Console/Commands/ExportScholarReviewSheet.php`.

### Deploying changes

Deployment is manual. After pulling the code on the server:

```powershell
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan db:seed --class=ScholarSeeder --force
php artisan optimize:clear
```

Back up the database first. Seeding replaces the imam text, so manual edits made in the database would be lost. Source statuses are kept.

### Tests

Run everything with `php artisan test`.

| File                                             | Guards                                                                                    |
| ------------------------------------------------ | ----------------------------------------------------------------------------------------- |
| `tests/Feature/ScholarPagesTest.php`             | Routes, 404s, read-only routes, escaping, honorific wrapping, query count, the about note |
| `tests/Feature/ScholarLayoutTest.php`            | Sidebar order, active link, breadcrumb, mobile toggle without inline handlers             |
| `tests/Feature/ScholarSeederTest.php`            | Four imams, years, complete data, removed claims staying out, safe reseeding              |
| `tests/Feature/ScholarSourcesTest.php`           | Sources tab, status badges, reviewed status kept on reseed, the review note               |
| `tests/Feature/ScholarClaimChecksTest.php`       | Grouping under the three labels, escaping, all three groups for every imam                |
| `tests/Feature/ExportScholarReviewSheetTest.php` | The CSV export                                                                            |
| `tests/Unit/ArabicHelperTest.php`                | Honorific wrapping                                                                        |
| `tests/Feature/FourImamsDocsTest.php`            | This section still matches the code: paths, routes, commands, tables and labels           |

### Known limits (as of 25 November 2026)

- No scholar has reviewed the content yet.
- Every page follows one series written in a devotional style. Its footnotes name classical works (such as Tarikh Baghdad, Siyar A'lam al-Nubala and Tartib al-Madarik) but give no volume or page, and none of those works has been consulted.
- The series contains slips of its own, for example a CE birth date for Malik that does not match 93 AH. These are listed under "Accounts differ".
- Comparisons with other sources use encyclopedias, academic studies, Wikipedia, popular question-and-answer sites and one blog; each statement names its source.
- Arabic spellings of names were not checked.
- No quotes are shown, and the Works tab of Abu Hanifa is empty because the series names no books.
- Source status can only be changed from the command line; there is no admin screen for it yet.
