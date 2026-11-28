<?php

use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Models\Post;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

/*
|--------------------------------------------------------------------------
| Web Routes - Aplikasi Resep "Dapur Kita"
|--------------------------------------------------------------------------
| File ini mendefinisikan seluruh rute web aplikasi Dapur Kita.
| Menggunakan Laravel Breeze dengan stack Inertia.js + Vue 3.
|
*/

// =========================================================================
// 1. LANDING PAGE & DASHBOARD PUBLIK
// =========================================================================
/**
 * Rute Halaman Utama (Landing Page)
 * Menampilkan hero spotlight carousel, kategori bento masakan Nusantara,
 * metrik ringkasan dapur, serta eksplorasi resep interaktif.
 */
Route::get('/', function () {
    // Mengambil semua resep terbaru beserta relasi pembuatnya (user)
    $allPosts = Post::with('user:id,name')
        ->latest()
        ->get()
        ->map(function ($post) {
            // Tandai apakah pengguna yang sedang login berhak mengedit resep ini
            $post->can_edit = auth()->check() && (auth()->id() === $post->user_id || is_null($post->user_id));
            return $post;
        });

    // Metadata visual untuk kartu kategori di section Bento Grid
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

    // Rekapitulasi per kategori: jumlah resep, rata-rata waktu masak, dan sampel foto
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

    // Memilih hingga 4 resep spotlight unggulan untuk slider carousel di bagian Hero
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

    // Render halaman Landing melalui Inertia.js dengan data yang sudah disiapkan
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

// =========================================================================
// 2. DASHBOARD REDIRECT (SETELAH LOGIN)
// =========================================================================
/**
 * Rute Dashboard default dari Breeze
 * Diarahkan langsung ke halaman daftar resep utama agar chef bisa langsung melihat koleksi.
 */
Route::get('/dashboard', function () {
    return redirect()->route('posts.index');
})->middleware(['auth'])->name('dashboard');

// =========================================================================
// 3. EKSPLORASI RESEP PUBLIK
// =========================================================================
// Menampilkan seluruh katalog resep dengan fitur filter, pencarian, dan sorting
Route::get('/posts', [PostController::class, 'index'])->name('posts.index');

// =========================================================================
// 4. MANAJEMEN RESEP & PROFIL (MEMBUTUHKAN LOGIN / AUTHENTICATION)
// =========================================================================
Route::middleware('auth')->group(function () {
    // Form tambah resep baru
    Route::get('/posts/create', [PostController::class, 'create'])->name('posts.create');
    // Proses simpan resep baru
    Route::post('/posts', [PostController::class, 'store'])->name('posts.store');
    // Form ubah resep yang sudah ada
    Route::get('/posts/{post}/edit', [PostController::class, 'edit'])->name('posts.edit');
    // Proses pembaruan data resep
    Route::put('/posts/{post}', [PostController::class, 'update'])->name('posts.update');
    // Proses hapus resep dari koleksi
    Route::delete('/posts/{post}', [PostController::class, 'destroy'])->name('posts.destroy');

    // Pengaturan Akun & Profil Pengguna (Laravel Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// =========================================================================
// 5. DETAIL RESEP PUBLIK
// =========================================================================
// Rute detail diletakkan setelah /posts/create agar parameter {post} tidak bertabrakan dengan keyword 'create'
Route::get('/posts/{post}', [PostController::class, 'show'])->name('posts.show');

// Rute otentikasi bawaan Laravel Breeze (Login, Register, Logout, Reset Password)
require __DIR__.'/auth.php';

