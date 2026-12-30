<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BlogAdminController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim($request->string('q')->toString());
        $status = $request->string('status')->toString();

        $blogs = Blog::query()
            ->when($search !== '', fn ($q) => $q->where('title', 'like', "%{$search}%")->orWhere('category', 'like', "%{$search}%"))
            ->when(in_array($status, ['published', 'draft']), fn ($q) => $q->where('status', $status))
            ->latest('created_at')
            ->paginate(12)
            ->withQueryString();

        return view('admin.blogs.index', compact('blogs', 'search', 'status'));
    }

    public function create(): View
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.blogs.form', ['blog' => new Blog(['status' => 'published', 'content_format' => 'html']), 'categories' => $categories]);
    }

    public function edit(Blog $blog): View
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.blogs.form', compact('blog', 'categories'));
    }

    public function builder(?Blog $blog = null): View
    {
        $blog = $blog ?? new Blog(['status' => 'published', 'content_format' => 'sections', 'sections' => []]);
        $categories = Category::orderBy('name')->get();
        return view('admin.blogs.builder', compact('blog', 'categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateBlog($request);
        $data['slug'] = Blog::generateUniqueSlug($data['slug'] ?: $data['title']);
        $data['featured_image'] = $this->handleImageUpload($request, 'featured_image', 'uploads/blogs') ?? ($request->input('featured_image_url') ?: '');
        $data['category_id'] = $this->resolveCategoryId($data['category']);

        $blog = Blog::create($data);

        return redirect()->route('admin.blogs.index')
            ->with('success', "Blog \"{$blog->title}\" published successfully!");
    }

    public function update(Request $request, Blog $blog): RedirectResponse
    {
        $data = $this->validateBlog($request);
        $data['slug'] = Blog::generateUniqueSlug($data['slug'] ?: $data['title'], $blog->id);
        $data['category_id'] = $this->resolveCategoryId($data['category']);

        if ($request->hasFile('featured_image')) {
            $data['featured_image'] = $this->handleImageUpload($request, 'featured_image', 'uploads/blogs');
        } elseif ($request->filled('featured_image_url')) {
            $data['featured_image'] = $request->input('featured_image_url');
        } else {
            $data['featured_image'] = $blog->featured_image;
        }

        $blog->update($data);

        return redirect()->route('admin.blogs.index')
            ->with('success', "Blog \"{$blog->title}\" updated successfully!");
    }

    public function destroy(Blog $blog): RedirectResponse
    {
        $title = $blog->title;
        $blog->delete();

        return redirect()->route('admin.blogs.index')
            ->with('success', "Blog \"{$title}\" deleted.");
    }

    public function uploadSectionImage(Request $request): JsonResponse
    {
        $request->validate([
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:5120'],
        ]);

        $path = $this->handleImageUpload($request, 'image', 'uploads/blogs');
        return response()->json([
            'path' => $path,
            'url' => asset($path),
        ]);
    }

    protected function validateBlog(Request $request): array
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'author' => ['nullable', 'string', 'max:100'],
            'excerpt' => ['nullable', 'string', 'max:1000'],
            'content' => ['nullable', 'string'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'meta_keywords' => ['nullable', 'string', 'max:500'],
            'canonical_url' => ['nullable', 'url', 'max:500'],
            'status' => ['required', 'in:published,draft'],
            'content_format' => ['nullable', 'in:html,sections'],
            'sections_json' => ['nullable', 'string'],
            'featured_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:5120'],
            'featured_image_url' => ['nullable', 'string', 'max:500'],
        ]);

        $validated['author'] = $validated['author'] ?: (auth()->user()->name ?? 'Admin');
        $validated['content_format'] = $validated['content_format'] ?? 'html';
        $validated['content'] = $validated['content'] ?? '';

        if (!empty($validated['sections_json'])) {
            $decoded = json_decode($validated['sections_json'], true);
            $validated['sections'] = is_array($decoded) ? array_values($decoded) : [];
            $validated['content_format'] = 'sections';
            if (empty($validated['content']) && !empty($validated['sections'])) {
                $parts = [];
                foreach ($validated['sections'] as $s) {
                    if (!empty($s['heading'])) $parts[] = '<h2>' . e($s['heading']) . '</h2>';
                    if (!empty($s['content'])) $parts[] = '<p>' . nl2br(e($s['content'])) . '</p>';
                }
                $validated['content'] = implode("\n", $parts);
            }
        }
        unset($validated['sections_json'], $validated['featured_image_url']);

        if (empty($validated['excerpt'])) {
            $validated['excerpt'] = Str::limit(strip_tags($validated['content']), 180);
        }

        return $validated;
    }

    protected function resolveCategoryId(string $categoryName): ?int
    {
        $category = Category::firstOrCreate(
            ['slug' => Str::slug($categoryName)],
            ['name' => $categoryName]
        );
        return $category->id;
    }

    protected function handleImageUpload(Request $request, string $field, string $dir): ?string
    {
        if (!$request->hasFile($field)) {
            return null;
        }
        $file = $request->file($field);
        $targetDir = public_path($dir);
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }
        $filename = time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
        $file->move($targetDir, $filename);
        return $dir . '/' . $filename;
    }
}
