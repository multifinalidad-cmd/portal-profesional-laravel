<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\PostCategory;
use App\Models\Tag;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        $categories = PostCategory::query()
            ->visible()
            ->withCount(['posts' => fn ($query) => $query->published()])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $activeCategory = null;

        if ($request->filled('categoria')) {
            $activeCategory = PostCategory::query()
                ->visible()
                ->where('slug', $request->string('categoria')->toString())
                ->first();

            abort_if($activeCategory === null, 404);
        }

        $activeTag = null;

        if ($request->filled('etiqueta')) {
            $activeTag = Tag::query()
                ->where('slug', $request->string('etiqueta')->toString())
                ->first();

            abort_if($activeTag === null, 404);
        }

        $search = trim($request->string('buscar')->toString());
        $search = mb_substr($search, 0, 100);

        $posts = Post::query()
            ->published()
            ->with(['category', 'cover', 'author', 'tags'])
            ->when($activeCategory, fn ($query) => $query->where('post_category_id', $activeCategory->getKey()))
            ->when($activeTag, fn ($query) => $query->whereHas('tags', fn ($tags) => $tags->whereKey($activeTag->getKey())))
            ->when($search !== '', function ($query) use ($search): void {
                $like = '%'.$search.'%';

                $query->where(function ($query) use ($like): void {
                    $query->where('title', 'like', $like)
                        ->orWhere('excerpt', 'like', $like)
                        ->orWhere('body', 'like', $like);
                });
            })
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(9)
            ->withQueryString();

        $tags = Tag::query()
            ->whereHas('posts', fn ($query) => $query->published())
            ->withCount(['posts' => fn ($query) => $query->published()])
            ->orderBy('name')
            ->get();

        return view('blog.index', [
            'posts' => $posts,
            'categories' => $categories,
            'tags' => $tags,
            'activeCategory' => $activeCategory,
            'activeTag' => $activeTag,
            'search' => $search,
        ]);
    }

    public function show(Post $post): View
    {
        abort_unless($post->isPubliclyVisible(), 404);

        $post->load(['category', 'cover', 'author', 'tags']);

        $related = Post::query()
            ->published()
            ->whereKeyNot($post->getKey())
            ->when(
                $post->post_category_id,
                fn ($query) => $query->where('post_category_id', $post->post_category_id),
            )
            ->with(['category', 'cover', 'author', 'tags'])
            ->orderByDesc('published_at')
            ->limit(3)
            ->get();

        if ($related->isEmpty()) {
            $related = Post::query()
                ->published()
                ->whereKeyNot($post->getKey())
                ->with(['category', 'cover', 'author', 'tags'])
                ->orderByDesc('published_at')
                ->limit(3)
                ->get();
        }

        return view('blog.show', [
            'post' => $post,
            'related' => $related,
        ]);
    }
}
