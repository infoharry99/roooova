<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminBlogController extends Controller
{
    public function index(): View
    {
        $blogs = Blog::latest()->paginate(15);

        return view('admin.blogs.index', compact('blogs'));
    }

    public function create(): View
    {
        return view('admin.blogs.form', ['blog' => new Blog(['is_published' => true, 'author_name' => 'Rova Editorial'])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateBlog($request);
        $slug = $this->uniqueSlug(($validated['slug'] ?? null) ?: $validated['title']);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $this->uploadImage($request->file('image'));
        }

        $isPublished = $request->boolean('is_published');

        Blog::create([
            'title' => $validated['title'],
            'slug' => $slug,
            'excerpt' => $validated['excerpt'] ?? null,
            'content' => $validated['content'],
            'image_path' => $imagePath,
            'author_name' => ($validated['author_name'] ?? null) ?: 'Rova Editorial',
            'meta_title' => $validated['meta_title'] ?? null,
            'meta_description' => $validated['meta_description'] ?? null,
            'is_published' => $isPublished,
            'published_at' => $isPublished ? now() : null,
        ]);

        return redirect()->route('admin.blogs.index')
            ->with('admin_success', 'Blog post created successfully.');
    }

    public function edit(Blog $blog): View
    {
        return view('admin.blogs.form', compact('blog'));
    }

    public function update(Request $request, Blog $blog): RedirectResponse
    {
        $validated = $this->validateBlog($request, $blog->id);
        $slug = $this->uniqueSlug(($validated['slug'] ?? null) ?: $validated['title'], $blog->id);

        $imagePath = $blog->image_path;
        if ($request->hasFile('image')) {
            if ($blog->image_path && File::exists(public_path($blog->image_path))) {
                File::delete(public_path($blog->image_path));
            }
            $imagePath = $this->uploadImage($request->file('image'));
        }

        $isPublished = $request->boolean('is_published');

        $blog->update([
            'title' => $validated['title'],
            'slug' => $slug,
            'excerpt' => $validated['excerpt'] ?? null,
            'content' => $validated['content'],
            'image_path' => $imagePath,
            'author_name' => ($validated['author_name'] ?? null) ?: 'Rova Editorial',
            'meta_title' => $validated['meta_title'] ?? null,
            'meta_description' => $validated['meta_description'] ?? null,
            'is_published' => $isPublished,
            'published_at' => $isPublished ? ($blog->published_at ?? now()) : null,
        ]);

        return redirect()->route('admin.blogs.index')
            ->with('admin_success', 'Blog post updated successfully.');
    }

    public function destroy(Blog $blog): RedirectResponse
    {
        if ($blog->image_path && File::exists(public_path($blog->image_path))) {
            File::delete(public_path($blog->image_path));
        }
        $blog->delete();

        return redirect()->route('admin.blogs.index')
            ->with('admin_success', 'Blog post deleted.');
    }

    private function validateBlog(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'string', 'max:220'],
            'excerpt' => ['nullable', 'string', 'max:600'],
            'content' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
            'author_name' => ['nullable', 'string', 'max:120'],
            'meta_title' => ['nullable', 'string', 'max:200'],
            'meta_description' => ['nullable', 'string', 'max:320'],
        ]);
    }

    private function uniqueSlug(string $source, ?int $ignoreId = null): string
    {
        $base = Str::slug($source) ?: 'blog-post';
        $slug = $base;
        $i = 2;

        while (Blog::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = "{$base}-{$i}";
            $i++;
        }

        return $slug;
    }

    private function uploadImage($file): string
    {
        $dir = public_path('uploads/blogs');
        if (!File::isDirectory($dir)) {
            File::makeDirectory($dir, 0755, true);
        }
        $filename = time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
        $file->move($dir, $filename);

        return 'uploads/blogs/' . $filename;
    }
}
