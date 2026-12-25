<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesPortalImages;
use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PostController extends Controller
{
    use HandlesPortalImages;

    public function index(Request $request): View
    {
        $type = trim((string) $request->query('type', ''));
        $search = trim((string) $request->query('q', ''));

        $query = Post::query();

        if (in_array($type, [Post::TYPE_BERITA, Post::TYPE_PENGUMUMAN], true)) {
            $query->where('type', $type);
        } else {
            $type = '';
        }

        if ($search !== '') {
            $query->where(function ($sub) use ($search): void {
                $like = '%'.$search.'%';
                $sub->where('title', 'like', $like)
                    ->orWhere('category', 'like', $like)
                    ->orWhere('excerpt', 'like', $like);
            });
        }

        $posts = $query
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.posts.index', compact('posts', 'type', 'search'));
    }

    public function create(): View
    {
        return view('admin.posts.form', [
            'post' => new Post([
                'type' => Post::TYPE_BERITA,
                'published_at' => now(),
            ]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatePost($request);

        $imagePath = $this->storeUploadedImage($request->file('image'), 'posts');

        Post::create([
            'title' => $validated['title'],
            'type' => $validated['type'],
            'category' => $validated['category'] ?? null,
            'excerpt' => $validated['excerpt'],
            'body' => $validated['body'],
            'image_path' => $imagePath,
            'published_at' => $validated['published_at'] ?? now(),
            'user_id' => $request->user()?->id,
        ]);

        return redirect()
            ->route('admin.posts.index')
            ->with('status', 'Berita/pengumuman berhasil ditambahkan.');
    }

    public function edit(Post $post): View
    {
        return view('admin.posts.form', compact('post'));
    }

    public function update(Request $request, Post $post): RedirectResponse
    {
        $validated = $this->validatePost($request);

        $payload = [
            'title' => $validated['title'],
            'type' => $validated['type'],
            'category' => $validated['category'] ?? null,
            'excerpt' => $validated['excerpt'],
            'body' => $validated['body'],
            'published_at' => $validated['published_at'] ?? $post->published_at,
        ];

        if ($request->hasFile('image')) {
            $newPath = $this->storeUploadedImage($request->file('image'), 'posts');
            $this->deleteStoredImage($post->image_path);
            $payload['image_path'] = $newPath;
        } elseif ($request->boolean('remove_image')) {
            $this->deleteStoredImage($post->image_path);
            $payload['image_path'] = null;
        }

        $post->update($payload);

        return redirect()
            ->route('admin.posts.index')
            ->with('status', 'Berita/pengumuman berhasil diperbarui.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $this->deleteStoredImage($post->image_path);
        $post->delete();

        return redirect()
            ->route('admin.posts.index')
            ->with('status', 'Berita/pengumuman berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatePost(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', Rule::in([Post::TYPE_BERITA, Post::TYPE_PENGUMUMAN])],
            'category' => ['nullable', 'string', 'max:100'],
            'excerpt' => ['required', 'string', 'max:1000'],
            'body' => ['required', 'string'],
            'published_at' => ['nullable', 'date'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_image' => ['nullable', 'boolean'],
        ], [
            'title.required' => 'Judul wajib diisi.',
            'type.required' => 'Tipe konten wajib dipilih.',
            'excerpt.required' => 'Ringkasan wajib diisi.',
            'body.required' => 'Isi konten wajib diisi.',
            'image.image' => 'File harus berupa gambar.',
            'image.mimes' => 'Format gambar yang diizinkan: JPG, JPEG, PNG, atau WebP.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);
    }
}
