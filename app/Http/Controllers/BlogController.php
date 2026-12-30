<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(Request $request, ?string $category = null): View
    {
        $activeCategory = $category ?: $request->string('category')->toString();
        $search = trim($request->string('search')->toString() ?: $request->string('q')->toString());
        $author = trim($request->string('author')->toString());

        $query = Blog::published()->latest('published_at')->latest('id');

        if ($activeCategory !== '') {
            $slug = Str::slug($activeCategory);
            $query->where(function ($q) use ($activeCategory, $slug) {
                $q->whereRaw('LOWER(category) = ?', [strtolower($activeCategory)])
                    ->orWhereRaw("LOWER(REPLACE(category, ' ', '-')) = ?", [$slug]);
            });
        }

        if ($author !== '') {
            $query->whereRaw('LOWER(author) = ?', [strtolower($author)]);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $term = "%{$search}%";
                $q->where('title', 'like', $term)
                    ->orWhere('excerpt', 'like', $term)
                    ->orWhere('content', 'like', $term);
            });
        }

        $blogs = $query->paginate(6)->withQueryString();
        $categories = Category::orderBy('name')->get();
        $popularBlogs = Blog::published()->orderByDesc('views')->take(5)->get();

        return view('pages.blog', compact('blogs', 'categories', 'popularBlogs', 'activeCategory', 'search', 'author'));
    }

    public function showBySlug(string $slug): View|RedirectResponse
    {
        $blog = Blog::published()->where('slug', $slug)->first();

        if (!$blog) {
            // Check if slug is actually a category page
            $category = Category::where('slug', Str::slug($slug))->first();
            if ($category) {
                return redirect()->route('blog.category', $category->slug, 301);
            }
            abort(404);
        }

        return redirect()->route('blog.detail.category', [
            'category' => $blog->category_slug,
            'slug' => $blog->slug,
        ], 301);
    }

    public function show(string $category, string $slug): View|RedirectResponse
    {
        $blog = Blog::published()->where('slug', $slug)->firstOrFail();

        // Enforce canonical category URL for SEO
        if (Str::slug($category) !== $blog->category_slug) {
            return redirect()->route('blog.detail.category', [
                'category' => $blog->category_slug,
                'slug' => $blog->slug,
            ], 301);
        }

        // Increment views once per session per post
        $viewKey = 'viewed_blog_' . $blog->id;
        if (!session()->has($viewKey)) {
            $blog->increment('views');
            session()->put($viewKey, true);
        }

        $relatedBlogs = Blog::published()
            ->where('id', '!=', $blog->id)
            ->where('category', $blog->category)
            ->latest('published_at')
            ->take(3)
            ->get();

        if ($relatedBlogs->count() < 3) {
            $more = Blog::published()
                ->where('id', '!=', $blog->id)
                ->whereNotIn('id', $relatedBlogs->pluck('id'))
                ->latest('published_at')
                ->take(3 - $relatedBlogs->count())
                ->get();
            $relatedBlogs = $relatedBlogs->concat($more);
        }

        return view('pages.blog-detail', compact('blog', 'relatedBlogs'));
    }
}
