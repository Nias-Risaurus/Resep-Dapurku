<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $posts = Post::with('user:id,name')->latest()->get()->map(function ($post) {
            $post->can_edit = auth()->check() && (auth()->id() === $post->user_id || is_null($post->user_id));
            return $post;
        });

        $categories = $posts
            ->pluck('category')
            ->filter()
            ->unique()
            ->sort()
            ->values();

        $categoryCounts = $posts
            ->filter(fn ($post) => !empty($post->category))
            ->groupBy('category')
            ->map(fn ($items) => $items->count());

        return Inertia::render('Post/Index', [
            'posts' => $posts->values(),
            'categories' => $categories,
            'categoryCounts' => $categoryCounts,
            'can_create' => auth()->check(),
            'stats' => [
                'total' => $posts->count(),
                'categories' => $categories->count(),
                'quickCount' => $posts->filter(fn ($p) => $p->cooking_time && $p->cooking_time <= 40)->count(),
                'easyCount' => $posts->where('difficulty', 'Mudah')->count(),
                'myCount' => auth()->check() ? $posts->where('user_id', auth()->id())->count() : 0,
            ],
            'filters' => [
                'q' => (string) $request->query('q', ''),
                'category' => (string) $request->query('category', 'Semua'),
                'difficulty' => (string) $request->query('difficulty', 'Semua'),
                'quick' => $request->boolean('quick'),
                'mine' => $request->boolean('mine'),
            ],
        ]);
    }

    public function create()
    {
        return Inertia::render('Post/Create');
    }

    public function show(Post $post)
    {
        $post->load('user:id,name');
        $canEdit = auth()->check() && (auth()->id() === $post->user_id || is_null($post->user_id));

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

    public function store(Request $request)
    {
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
        $data['user_id'] = auth()->id();

        if ($request->hasFile('image_file')) {
            $path = $request->file('image_file')->store('recipes', 'public');
            $data['image'] = '/storage/' . $path;
        } elseif ($request->filled('image')) {
            $data['image'] = $request->image;
        }

        $post = Post::create($data);

        return Redirect::route('posts.show', $post->id)->with('message', 'Resep berhasil ditambahkan ke koleksi!');
    }

    public function edit(Post $post)
    {
        if ($post->user_id && auth()->id() !== $post->user_id) {
            abort(403, 'Anda tidak memiliki hak untuk mengedit resep ini.');
        }

        return Inertia::render('Post/Edit', [
            'post' => $post,
        ]);
    }

    public function update(Request $request, Post $post)
    {
        if ($post->user_id && auth()->id() !== $post->user_id) {
            abort(403, 'Anda tidak memiliki hak untuk mengubah resep ini.');
        }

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

        if ($request->hasFile('image_file')) {
            $path = $request->file('image_file')->store('recipes', 'public');
            $data['image'] = '/storage/' . $path;
        } elseif ($request->filled('image')) {
            $data['image'] = $request->image;
        }

        $post->update($data);

        return Redirect::route('posts.show', $post->id)->with('message', 'Resep berhasil diperbarui!');
    }

    public function destroy(Post $post)
    {
        if ($post->user_id && auth()->id() !== $post->user_id) {
            abort(403, 'Anda tidak memiliki hak untuk menghapus resep ini.');
        }

        $post->delete();

        return Redirect::route('posts.index')->with('message', 'Resep berhasil dihapus dari koleksi.');
    }
}
