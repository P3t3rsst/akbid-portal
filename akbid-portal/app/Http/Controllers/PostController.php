<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PostController extends Controller
{
    public function indexBerita(Request $request): View
    {
        return $this->renderIndex($request, Post::TYPE_BERITA, [
            'heading' => 'Berita Kampus',
            'subtitle' => 'Liputan prestasi, kerja sama mitra kesehatan, akademik, dan kegiatan sivitas Akademi Kebidanan Bhakti Husada.',
            'indexRoute' => 'posts.index',
            'showRoute' => 'posts.show',
            'badgeClass' => 'bg-primary-container text-on-primary-container',
            'emptyMessage' => 'Belum ada berita yang sesuai dengan pencarian Anda.',
        ]);
    }

    public function showBerita(Post $post): View
    {
        abort_unless($post->type === Post::TYPE_BERITA && $post->published_at !== null && $post->published_at->lte(now()), 404);

        return $this->renderShow($post, [
            'heading' => 'Berita Kampus',
            'indexRoute' => 'posts.index',
            'showRoute' => 'posts.show',
            'badgeClass' => 'bg-primary-container text-on-primary-container',
        ]);
    }

    public function indexPengumuman(Request $request): View
    {
        return $this->renderIndex($request, Post::TYPE_PENGUMUMAN, [
            'heading' => 'Pengumuman Resmi',
            'subtitle' => 'Informasi jadwal akademik, penerimaan mahasiswa baru, uji kompetensi, dan pengumuman resmi kampus.',
            'indexRoute' => 'announcements.index',
            'showRoute' => 'announcements.show',
            'badgeClass' => 'bg-warm-rose-container text-on-warm-rose-container',
            'emptyMessage' => 'Belum ada pengumuman yang sesuai dengan pencarian Anda.',
        ]);
    }

    public function showPengumuman(Post $post): View
    {
        abort_unless($post->type === Post::TYPE_PENGUMUMAN && $post->published_at !== null && $post->published_at->lte(now()), 404);

        return $this->renderShow($post, [
            'heading' => 'Pengumuman Resmi',
            'indexRoute' => 'announcements.index',
            'showRoute' => 'announcements.show',
            'badgeClass' => 'bg-warm-rose-container text-on-warm-rose-container',
        ]);
    }

    /**
     * @param  array<string, string>  $meta
     */
    private function renderIndex(Request $request, string $type, array $meta): View
    {
        $search = trim((string) $request->query('q', ''));
        $category = trim((string) $request->query('kategori', ''));

        $query = Post::query()
            ->published()
            ->where('type', $type);

        if ($search !== '') {
            $query->where(function ($sub) use ($search): void {
                $like = '%'.$search.'%';
                $sub->where('title', 'like', $like)
                    ->orWhere('excerpt', 'like', $like)
                    ->orWhere('body', 'like', $like);
            });
        }

        if ($category !== '') {
            $query->where('category', $category);
        }

        $posts = $query->orderByDesc('published_at')->paginate(6)->withQueryString();

        $categories = Post::query()
            ->published()
            ->where('type', $type)
            ->whereNotNull('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        return view('posts.index', compact('posts', 'categories', 'search', 'category', 'meta', 'type'));
    }

    /**
     * @param  array<string, string>  $meta
     */
    private function renderShow(Post $post, array $meta): View
    {
        $post->loadMissing('author');

        $related = Post::query()
            ->published()
            ->where('type', $post->type)
            ->where('id', '!=', $post->id)
            ->orderByDesc('published_at')
            ->limit(3)
            ->get();

        return view('posts.show', compact('post', 'related', 'meta'));
    }
}
