<?php

namespace App\Http\Controllers;

use App\Models\Prophet;
use App\Models\Story;
use App\Models\ReadingProgress;
use App\Models\StoryChapter;
use App\Services\StoryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use App\Services\BookmarkService;
use App\Models\Note;
use App\Models\Surah;
use App\Models\Ayah;
use App\Models\Translation;
use App\Models\AyahTranslation;

class StoryController extends Controller
{
    public function __construct(
        private StoryService $storyService,
        private BookmarkService $bookmarkService,
    ) {}

    // GET /stories
    public function index(Request $request): View|RedirectResponse
    {
        // ─────────────────────────────────────────────
        // Multi-part prophets (currently only Muhammad ﷺ) don't belong
        // in this general grid — send them to the locked journey page
        // instead, before we even touch the story query below.
        // ─────────────────────────────────────────────
        if ($prophetSlug = $request->get('prophet')) {
            $prophet = Prophet::where('slug', $prophetSlug)->first();

            if ($prophet) {
                $publishedCount = Story::where('prophet_id', $prophet->id)
                    ->published()
                    ->count();

                if ($publishedCount > 1) {
                    return redirect()->route('prophets.journey', $prophet->slug);
                }
            }
        }

        // ✅ Service handles filtering, plan checks, pagination
        $stories  = $this->storyService->getStoriesForListing(
            Auth::user(),
            $request->get('category'),
            $request->get('difficulty'),
            $request->get('prophet')
        );

        // ✅ New line — attach progress data if logged in
        $this->storyService->attachUserProgress($stories, Auth::user());
        // ✅ Service handles prophet listing
        $prophets = $this->storyService->getAllProphets();

        // ✅ NEW — count of published stories per difficulty level
        $difficultyCounts = $this->storyService->getDifficultyCounts();

        // ✅ NEW — smart logic: prophet+difficulty combo returned nothing?
        // find out which difficulty this prophet's story actually exists at
        $actualDifficulty = null;
        $prophet = null;

        if ($request->get('prophet')) {
            $prophet = Prophet::where('slug', $request->get('prophet'))->first();

            if ($request->get('difficulty') && $stories->isEmpty()) {
                $actualDifficulty = $this->storyService->getAvailableDifficultyForProphet($request->get('prophet'));
            }
        }

        return view('stories.index', compact('stories', 'prophets', 'difficultyCounts', 'actualDifficulty', 'prophet'));
    }

    // GET /stories/{story:slug}

    public function show(Story $story): View
    {
        $user = Auth::user();


        $story->load(['chapters' => fn($q) => $q->orderBy('order'), 'prophet']);

        $progress = $user
            ? ReadingProgress::where('user_id', $user->id)
            ->where('story_id', $story->id)
            ->first()
            : null;

        $completedChapterIds = $user
            ? $this->storyService->getCompletedChapterIds($user, $story)
            : [];

        $totalChapters = $story->chapters->count();
        $isStoryCompleted = $user && $totalChapters > 0 && count($completedChapterIds) === $totalChapters;


        // ✅ Naya — sirf tab 'continue' maano jab user ne genuinely kuch start kiya ho
        $hasStarted = $progress && $progress->last_chapter_id;

        $continueChapter = (!$isStoryCompleted && $hasStarted)
            ? $this->storyService->getContinueChapter($story, $completedChapterIds)
            : null;

        return view('stories.show', compact('story', 'progress', 'completedChapterIds', 'isStoryCompleted', 'totalChapters', 'continueChapter'));
    }



    // GET /stories/{story:slug}/{chapter}
    public function chapter(Story $story, StoryChapter $chapter): View
    {
        abort_if($chapter->story_id !== $story->id, 404);

        $user = Auth::user();

        $data = $this->storyService->getChapterWithContext($story, $chapter);
        $totalChapters = $data['allChapters']->count();
        $data['totalChapters'] = $totalChapters;

        if ($user) {
            $data['progress'] = $this->storyService->saveStoryProgress($user, $story, $chapter);
            $data['isChapterCompleted'] = $this->storyService->isChapterCompleted($user, $chapter);
            $data['isBookmarked'] = $this->bookmarkService->isBookmarked($user, 'chapter', $chapter->id);

            $completedIds = $this->storyService->getCompletedChapterIds($user, $story);
            $data['completedChapterIds'] = $completedIds;
            $data['completedChaptersCount'] = count($completedIds);
            $data['isStoryCompleted'] = count($completedIds) === $totalChapters;
            $data['chapterNotes'] = Note::forUser($user->id)
                ->where('story_chapter_id', $chapter->id)
                ->latest()
                ->get(['id', 'title', 'content']);
        } else {
            $data['isChapterCompleted'] = false;
            $data['completedChapterIds'] = [];
            $data['completedChaptersCount'] = 0;
            $data['isStoryCompleted'] = false;
            $data['isBookmarked'] = false;
        }

        return view('stories.chapter', $data);
    }

    public function ayahPreview(Request $request, int $surahNumber, int $ayahNumber): JsonResponse
    {
        $surahModel = Surah::where('number', $surahNumber)->firstOrFail();

        // "32:7-9" jaisi range ke liye, max 10 ayah
        $from = $ayahNumber;
        $to = min(max((int) $request->query('to', $from), $from), $from + 9);

        $ayahs = Ayah::where('surah_id', $surahModel->id)
            ->whereBetween('number', [$from, $to])
            ->orderBy('number')
            ->get(['id', 'number', 'text_arabic']);

        abort_if($ayahs->isEmpty(), 404);

        $slug = $request->query('translation')
            ?: Auth::user()?->preferred_translation
            ?: 'sahih-international';

        $translation = Translation::where('slug', $slug)->where('is_active', true)->first()
            ?? Translation::where('slug', 'sahih-international')->first();

        $texts = $translation
            ? AyahTranslation::where('translation_id', $translation->id)
            ->whereIn('ayah_id', $ayahs->pluck('id'))
            ->pluck('text', 'ayah_id')
            : collect();

        return response()->json([
            'surah'            => $surahModel->name_transliteration,
            'surah_number'     => $surahModel->number,
            'translation_name' => $translation?->name,
            'author'           => $translation?->author,
            'ayahs'            => $ayahs->map(fn($a) => [
                'number' => $a->number,
                'arabic' => $a->text_arabic,
                'text'   => $texts[$a->id] ?? null,
            ])->values(),
        ]);
    }



    // GET /prophets
    public function prophets(): View
    {
        // ✅ Service handles prophet listing with story counts
        $prophets = $this->storyService->getAllProphetsPaginated();

        return view('prophets.index', compact('prophets'));
    }

    // GET /prophets/{prophet:slug}
    public function prophetStories(Prophet $prophet): View
    {
        // ✅ Load stories_count so the view can display it correctly
        $prophet->loadCount('stories');

        // ✅ Service filters by user plan automatically
        $stories = $this->storyService->getStoriesForProphet($prophet, Auth::user());

        return view('prophets.show', compact('prophet', 'stories'));
    }

    // POST /stories/{story}/chapters/{chapter}/complete (AJAX)
    public function markComplete(Story $story, StoryChapter $chapter): JsonResponse
    {
        abort_if($chapter->story_id !== $story->id, 404);

        $user = Auth::user();

        $this->storyService->markChapterComplete($user, $story, $chapter);
        $this->storyService->saveStoryProgress($user, $story, $chapter);

        $percentage = $this->storyService->getCompletionPercentage($user, $story);
        $isStoryCompleted = $percentage === 100;

        return response()->json([
            'status'           => 'completed',
            'percentage'       => $percentage,
            'isStoryCompleted' => $isStoryCompleted,
            'message'          => $isStoryCompleted
                ? 'Alhamdulillah! You completed this story.'
                : "Progress: {$percentage}%",
        ]);
    }
    //wipes the progress, then sends the user straight to Chapter 1 to begin again.
    public function resetProgress(Story $story): RedirectResponse
    {
        $user = Auth::user();

        $this->storyService->resetStoryProgress($user, $story);

        return redirect()
            ->route('stories.show', $story->slug)
            ->with('success', 'Progress reset. Start whenever you\'re ready, In Shaa Allah.');
    }
}
