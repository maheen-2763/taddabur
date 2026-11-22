<?php

// app/Providers/AppServiceProvider.php

namespace App\Providers;

use App\Listeners\EndSessionsAfterPasswordReset;
use App\Listeners\LogAuthActivity;
use App\Listeners\SendWelcomeEmail;
use App\Mail\ResetPasswordMail;
use App\Models\Complaint;
use App\Models\Hadith;
use App\Models\Story;
use App\Models\StoryChapter;
use App\Models\Surah;
use App\Observers\AdminContentObserver;
use App\Observers\StoryChapterObserver;
use App\Observers\StoryObserver;
use App\Services\BookmarkService;
use App\Services\DashboardService;
use App\Services\NoteService;
use App\Services\QuranApiService;
use App\Services\QuranService;
use App\Services\StoryService;
use App\View\Composers\ScholarSidebarComposer;
use Google\Client as GoogleClient;
use Google\Service\Drive as GoogleServiceDrive;
use Illuminate\Auth\Events\Verified;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use League\Flysystem\Filesystem;
use Masbug\Flysystem\GoogleDriveAdapter;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Register as singletons — Laravel creates ONE instance
        // and reuses it everywhere it's injected (efficient)
        $this->app->singleton(QuranApiService::class);
        $this->app->singleton(QuranService::class);
        $this->app->singleton(StoryService::class);
        $this->app->singleton(BookmarkService::class);
        $this->app->singleton(NoteService::class);
        $this->app->singleton(DashboardService::class);
    }

    public function boot(): void
    {

        Storage::extend('google', function ($app, $config) {
            $client = new GoogleClient;
            $client->setClientId($config['clientId']);
            $client->setClientSecret($config['clientSecret']);
            $client->refreshToken($config['refreshToken']);

            $service = new GoogleServiceDrive($client);
            $adapter = new GoogleDriveAdapter($service, $config['folderId'] ?? null);

            return new FilesystemAdapter(new Filesystem($adapter), $adapter, $config);
        });

        if (config('app.force_https', false)) {
            URL::forceScheme('https');
        }

        View::composer('admin.layout', fn ($view) => $view->with('openComplaintsCount', Complaint::open()->count()));

        Story::observe(StoryObserver::class);

        foreach (AdminContentObserver::MODELS as $model) {
            $model::observe(AdminContentObserver::class);
        }

        StoryChapter::observe(StoryChapterObserver::class);
        Route::bind('surah', function ($value) {
            return Surah::where('number', $value)->firstOrFail();
        });

        View::composer('layouts.app', function ($view) {
            $view->with('devNoteHadith', Hadith::find(14516));
        });

        Blade::directive('honor', function ($expression) {
            return "<?php echo \\App\\Helpers\\ArabicHelper::wrapHonorificsInHtml(e({$expression})); ?>";
        });

        View::composer(
            'scholars.partials.sidebar',
            ScholarSidebarComposer::class
        );

        Event::subscribe(LogAuthActivity::class);

        Event::subscribe(EndSessionsAfterPasswordReset::class);

        Event::listen(Verified::class, SendWelcomeEmail::class);

        Paginator::useBootstrapFive();

        Password::defaults(fn () => Password::min(8)->letters()->numbers());

        ResetPassword::toMailUsing(function ($user, string $token) {
            $url = url(route('password.reset', [
                'token' => $token,
                'email' => $user->getEmailForPasswordReset(),
            ], false));
            $broker = config('auth.defaults.passwords');

            return (new ResetPasswordMail($url, $user->name, (int) config("auth.passwords.$broker.expire", 60)))
                ->to($user->email);
        });

        RateLimiter::for('login', fn (Request $r) => Limit::perMinute(20)->by($r->ip()));
        RateLimiter::for('register', fn (Request $r) => Limit::perHour(10)->by($r->ip()));
        RateLimiter::for('password-email', fn (Request $r) => [
            Limit::perMinute(3)->by($r->ip()),
            Limit::perHour(5)->by(Str::lower((string) $r->input('email'))),
        ]);
        RateLimiter::for('password-reset', fn (Request $r) => Limit::perMinute(5)->by($r->ip()));
        RateLimiter::for('verification-send', fn (Request $r) => [
            Limit::perMinute(1)->by($r->user()?->id ?: $r->ip()),
            Limit::perHour(6)->by($r->user()?->id ?: $r->ip()),
        ]);
    }
}
