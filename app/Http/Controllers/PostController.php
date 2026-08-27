<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Institution;
use App\Models\Post;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        return $this->renderList($request, null, 'Berita & Informasi Terpadu');
    }

    public function news(Request $request): View
    {
        return $this->renderList($request, 'news', 'Warta & Berita Terkini');
    }

    public function articles(Request $request): View
    {
        return $this->renderList($request, 'article', 'Artikel & Wawasan Edukasi');
    }

    public function announcements(Request $request): View
    {
        return $this->renderList($request, 'announcement', 'Pengumuman Resmi');
    }

    public function show(string $slug): View
    {
        $post = Post::where('slug', $slug)
            ->where('status', 'published')
            ->where('published_at', '<=', now())
            ->with(['author', 'category', 'institution', 'tags'])
            ->firstOrFail();

        $relatedPosts = Post::published()
            ->where('id', '!=', $post->id)
            ->where(function ($q) use ($post) {
                $q->where('category_id', $post->category_id)
                    ->orWhere('institution_id', $post->institution_id);
            })
            ->latest('published_at')
            ->limit(3)
            ->get();

        return view('public.posts.show', compact('post', 'relatedPosts'));
    }

    protected function renderList(Request $request, ?string $type, string $pageTitle): View
    {
        $query = Post::published()->with(['category', 'author', 'institution']);

        if ($type) {
            $query->where('type', $type);
        }

        if ($categorySlug = $request->input('category')) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $categorySlug));
        }

        if ($tagSlug = $request->input('tag')) {
            $query->whereHas('tags', fn ($q) => $q->where('slug', $tagSlug));
        }

        if ($institutionSlug = $request->input('institution')) {
            $query->whereHas('institution', fn ($q) => $q->where('slug', $institutionSlug));
        }

        if ($search = $request->input('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('excerpt', 'like', "%{$search}%")
                    ->orWhere('body', 'like', "%{$search}%");
            });
        }

        $posts = $query->latest('published_at')->paginate(9)->withQueryString();
        $categories = Category::where('type', 'post')->where('is_active', true)->get();
        $tags = Tag::all();
        $institutions = Institution::active()->get();

        return view('public.posts.index', compact(
            'posts',
            'categories',
            'tags',
            'institutions',
            'type',
            'pageTitle'
        ));
    }
}
