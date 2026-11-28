<?php

use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Models\Post;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    $allPosts = Post::with('user:id,name')
        ->latest()
        ->get()
        ->map(function ($post) {
            $post->can_edit = auth()->check() && (auth()->id() === $post->user_id || is_null($post->user_id));
            return $post;
        });

    $categoryMeta = [
        'Makanan Berat' => [
            'subtitle' => 'Hidangan utama kaya rempah Nusantara untuk meja makan keluarga.',
            'accent' => 'coral',
        ],
        'Jajanan' => [
            'subtitle' => 'Kue pasar, gorengan renyah, dan camilan tradisi lintas daerah.',
            'accent' => 'yellow',
        ],
        'Minuman' => [
            'subtitle' => 'Sajian hangat berempah hingga es penyegar pelepas dahaga.',
            'accent' => 'teal',
        ],
    ];

    $categorySummaries = $allPosts
        ->filter(fn ($post) => !empty($post->category))
        ->groupBy('category')
        ->map(function ($items, $category) use ($categoryMeta) {
            $sampleWithImage = $items->first(fn ($item) => !empty($item->image));
            $meta = $categoryMeta[$category] ?? [
                'subtitle' => 'Pilihan resep khas Nusantara dari kategori ' . $category . '.',
                'accent' => 'coral',
            ];

            return [
                'name' => $category,
                'count' => $items->count(),
                'avg_time' => (int) round($items->avg('cooking_time') ?: 0),
                'image' => $sampleWithImage?->image,
                'subtitle' => $meta['subtitle'],
                'accent' => $meta['accent'],
            ];
        })
        ->values();

    // Pick a diverse set of up to 4 spotlight recipes (prioritizing one per category with images)
    $spotlightPosts = collect();
    foreach ($categorySummaries as $summary) {
        $pick = $allPosts->first(fn ($p) => $p->category === $summary['name'] && !empty($p->image));
        if ($pick) {
            $spotlightPosts->push($pick);
        }
    }
    foreach ($allPosts as $post) {
        if ($spotlightPosts->count() >= 4) {
            break;
        }
        if (!$spotlightPosts->contains('id', $post->id)) {
            $spotlightPosts->push($post);
        }
    }

    return Inertia::render('Landing', [
        'featuredPosts' => $allPosts->take(6)->values(),
        'recipes' => $allPosts->values(),
        'spotlightPosts' => $spotlightPosts->values(),
        'categorySummaries' => $categorySummaries,
        'totalPosts' => $allPosts->count(),
        'totalCategories' => $categorySummaries->count(),
        'stats' => [
            'totalPosts' => $allPosts->count(),
            'totalCategories' => $categorySummaries->count(),
            'quickCount' => $allPosts->filter(fn ($p) => $p->cooking_time && $p->cooking_time <= 40)->count(),
            'easyCount' => $allPosts->where('difficulty', 'Mudah')->count(),
            'avgTime' => $allPosts->count() ? (int) round($allPosts->avg('cooking_time') ?: 0) : 0,
            'myCount' => auth()->check() ? $allPosts->where('user_id', auth()->id())->count() : 0,
        ],
    ]);
})->name('landing');

Route::get('/dashboard', function () {
    return redirect()->route('posts.index');
})->middleware(['auth'])->name('dashboard');

// Public recipe browsing
Route::get('/posts', [PostController::class, 'index'])->name('posts.index');

Route::middleware('auth')->group(function () {
    Route::get('/posts/create', [PostController::class, 'create'])->name('posts.create');
    Route::post('/posts', [PostController::class, 'store'])->name('posts.store');
    Route::get('/posts/{post}/edit', [PostController::class, 'edit'])->name('posts.edit');
    Route::put('/posts/{post}', [PostController::class, 'update'])->name('posts.update');
    Route::delete('/posts/{post}', [PostController::class, 'destroy'])->name('posts.destroy');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Detail route placed after /posts/create
Route::get('/posts/{post}', [PostController::class, 'show'])->name('posts.show');

require __DIR__.'/auth.php';
