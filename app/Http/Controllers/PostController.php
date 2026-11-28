<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;

/**
 * Class PostController
 * 
 * Mengelola alur CRUD (Create, Read, Update, Delete) serta filtering,
 * pencarian, dan penghitungan statistik resep pada aplikasi "Dapur Kita".
 */
class PostController extends Controller
{
    /**
     * Menampilkan katalog/indeks resep masakan.
     * Mendukung live search, filter kategori, tingkat kesulitan, resep cepat,
     * serta filter resep milik pengguna sendiri.
     */
    public function index(Request $request)
    {
        // Ambil seluruh resep beserta nama pembuat (relasi user), urutkan dari yang terbaru
        $posts = Post::with('user:id,name')->latest()->get()->map(function ($post) {
            // Tentukan apakah user aktif punya hak akses untuk mengedit resep ini
            $post->can_edit = auth()->check() && (auth()->id() === $post->user_id || is_null($post->user_id));
            return $post;
        });

        // Ambil daftar kategori unik yang tersedia
        $categories = $posts
            ->pluck('category')
            ->filter()
            ->unique()
            ->sort()
            ->values();

        // Hitung jumlah resep per kategori untuk indikator badge
        $categoryCounts = $posts
            ->filter(fn ($post) => !empty($post->category))
            ->groupBy('category')
            ->map(fn ($items) => $items->count());

        // Kirim data ke komponen Vue Post/Index melalui Inertia
        return Inertia::render('Post/Index', [
            'posts' => $posts->values(),
            'categories' => $categories,
            'categoryCounts' => $categoryCounts,
            'can_create' => auth()->check(),
            // Statistik ringkas dapur untuk bar metrik di halaman indeks
            'stats' => [
                'total' => $posts->count(),
                'categories' => $categories->count(),
                'quickCount' => $posts->filter(fn ($p) => $p->cooking_time && $p->cooking_time <= 40)->count(),
                'easyCount' => $posts->where('difficulty', 'Mudah')->count(),
                'myCount' => auth()->check() ? $posts->where('user_id', auth()->id())->count() : 0,
            ],
            // Nilai filter awal dari query string URL
            'filters' => [
                'q' => (string) $request->query('q', ''),
                'category' => (string) $request->query('category', 'Semua'),
                'difficulty' => (string) $request->query('difficulty', 'Semua'),
                'quick' => $request->boolean('quick'),
                'mine' => $request->boolean('mine'),
            ],
        ]);
    }

    /**
     * Menampilkan halaman formulir pembuatan resep baru.
     * Hanya dapat diakses oleh user yang sudah terautentikasi (auth).
     */
    public function create()
    {
        return Inertia::render('Post/Create');
    }

    /**
     * Menampilkan halaman detail resep.
     * Menyertakan data hak edit serta 3 rekomendasi resep serupa sekategori.
     */
    public function show(Post $post)
    {
        // Muat relasi pembuat resep
        $post->load('user:id,name');
        $canEdit = auth()->check() && (auth()->id() === $post->user_id || is_null($post->user_id));

        // Ambil maksimal 3 resep lain dengan kategori yang sama sebagai rekomendasi terkait
        $related = Post::where('id', '!=', $post->id)
            ->where('category', $post->category)
            ->take(3)
            ->get();

        return Inertia::render('Post/Show', [
            'post' => $post,
            'can_edit' => $canEdit,
            'related' => $related,
        ]);
    }

    /**
     * Menyimpan data resep baru ke dalam database.
     * Mendukung upload file gambar langsung ke storage publik atau input URL gambar.
     */
    public function store(Request $request)
    {
        // Validasi input form resep
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'description' => 'required|string',
            'ingredients' => 'required|string',
            'steps' => 'required|string',
            'cooking_time' => 'required|integer|min:1',
            'difficulty' => 'required|in:Mudah,Sedang,Sulit',
            'servings' => 'required|integer|min:1',
            'image' => 'nullable|string',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
        ]);

        $data = $request->only([
            'title', 'category', 'description', 'ingredients', 'steps',
            'cooking_time', 'difficulty', 'servings',
        ]);
        // Sinkronisasi kolom content legacy dengan deskripsi
        $data['content'] = $request->description;
        // Asosiasikan dengan user pembuat yang sedang login
        $data['user_id'] = auth()->id();

        // Penanganan upload berkas gambar
        if ($request->hasFile('image_file')) {
            $path = $request->file('image_file')->store('recipes', 'public');
            $data['image'] = '/storage/' . $path;
        } elseif ($request->filled('image')) {
            $data['image'] = $request->image;
        }

        $post = Post::create($data);

        return Redirect::route('posts.show', $post->id)->with('message', 'Resep berhasil ditambahkan ke koleksi!');
    }

    /**
     * Menampilkan halaman formulir pengeditan resep.
     * Dilengkapi pengecekan hak akses (authorization check).
     */
    public function edit(Post $post)
    {
        // Cegah pengguna mengedit resep milik pengguna lain
        if ($post->user_id && auth()->id() !== $post->user_id) {
            abort(403, 'Anda tidak memiliki hak untuk mengedit resep ini.');
        }

        return Inertia::render('Post/Edit', [
            'post' => $post,
        ]);
    }

    /**
     * Memperbarui data resep di dalam database.
     */
    public function update(Request $request, Post $post)
    {
        // Pengecekan otorisasi pengguna
        if ($post->user_id && auth()->id() !== $post->user_id) {
            abort(403, 'Anda tidak memiliki hak untuk mengubah resep ini.');
        }

        // Validasi input pembaruan resep
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'description' => 'required|string',
            'ingredients' => 'required|string',
            'steps' => 'required|string',
            'cooking_time' => 'required|integer|min:1',
            'difficulty' => 'required|in:Mudah,Sedang,Sulit',
            'servings' => 'required|integer|min:1',
            'image' => 'nullable|string',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
        ]);

        $data = $request->only([
            'title', 'category', 'description', 'ingredients', 'steps',
            'cooking_time', 'difficulty', 'servings',
        ]);
        $data['content'] = $request->description;

        // Perbarui gambar jika ada file baru diunggah atau URL baru dimasukkan
        if ($request->hasFile('image_file')) {
            $path = $request->file('image_file')->store('recipes', 'public');
            $data['image'] = '/storage/' . $path;
        } elseif ($request->filled('image')) {
            $data['image'] = $request->image;
        }

        $post->update($data);

        return Redirect::route('posts.show', $post->id)->with('message', 'Resep berhasil diperbarui!');
    }

    /**
     * Menghapus resep dari database.
     */
    public function destroy(Post $post)
    {
        // Pengecekan otorisasi sebelum menghapus
        if ($post->user_id && auth()->id() !== $post->user_id) {
            abort(403, 'Anda tidak memiliki hak untuk menghapus resep ini.');
        }

        $post->delete();

        return Redirect::route('posts.index')->with('message', 'Resep berhasil dihapus dari koleksi.');
    }
}
