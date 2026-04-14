<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class BlogController extends Controller
{
    /**
     * Public Website: Listing Page with Filters
     */
    public function index(Request $request): View
    {
        $categories = Category::orderBy('name', 'asc')->get();

        $blogs = Blog::query()
            ->when($request->filled('search'), function ($q) use ($request) {
                $q->where('title', 'LIKE', "%{$request->search}%");
            })
            ->when($request->filled('category'), function ($q) use ($request) {
                $q->where('category', $request->category);
            })
            ->latestFirst()
            ->paginate(5)
            ->withQueryString();

        return view('blog', compact('blogs', 'categories'));
    }

    /**
     * Admin Panel: Blog Dashboard
     */
    public function admin_index(): View
    {
        $blogs = Blog::latestFirst()->get();
        return view('admin.blog.index', compact('blogs'));
    }

    public function create(): View
    {
        $categories = Category::orderBy('name', 'asc')->get();
        return view('admin.blog.create', compact('categories'));
    }

    public function show($category, $slug): View
    {
        // Slug se blog find karein
        $blog = Blog::where('slug', $slug)->firstOrFail();

        // SEO Tip: Agar koi galat category URL mein likhe toh usey sahi URL par redirect kar dein
        $currentCategorySlug = Str::slug($blog->category);
        if ($category !== $currentCategorySlug) {
            return redirect()->route('blog-details', [$currentCategorySlug, $slug]);
        }

        return view('blog-details', compact('blog'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'title'            => 'required|string|max:255|unique:blogs,title',
            'slug'             => 'nullable|string|max:255|unique:blogs,slug', // Manual Slug Validation
            'content'          => 'required',
            'category'         => 'required|exists:categories,name',
            'image'            => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'schema_tag'       => 'nullable|string',
            'meta_title'       => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
        ]);

        $data = $request->only(['title', 'content', 'category', 'schema_tag', 'meta_title', 'meta_description']);

        // Agar user ne slug diya hai toh wo use karein, warna title se banayein
        $data['slug'] = $request->slug ? Str::slug($request->slug) : Str::slug($request->title);
        $data['image'] = $this->uploadFile($request->file('image'));

        Blog::create($data);
        return redirect()->route('admin.blog-index')->with('success', 'Blog published successfully!');
    }


    public function edit(int $id): View
    {
        $blog = Blog::findOrFail($id);
        $categories = Category::orderBy('name', 'asc')->get();
        return view('admin.blog.edit', compact('blog', 'categories'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $blog = Blog::findOrFail($id);

        $request->validate([
            'title'            => "required|string|max:255|unique:blogs,title,{$id}",
            'slug'             => "nullable|string|max:255|unique:blogs,slug,{$id}", // Ignore current ID
            'content'          => 'required',
            'category'         => 'required|exists:categories,name',
            'image'            => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'meta_title'       => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
        ]);

        $data = $request->only(['title', 'content', 'category', 'schema_tag', 'meta_title', 'meta_description']);

        // Custom slug ya title-based slug
        $data['slug'] = $request->slug ? Str::slug($request->slug) : Str::slug($request->title);

        if ($request->hasFile('image')) {
            $this->removeFile($blog->image);
            $data['image'] = $this->uploadFile($request->file('image'));
        }

        $blog->update($data);
        return redirect()->route('admin.blog-index')->with('success', 'Blog updated successfully!');
    }

    public function delete(int $id): RedirectResponse
    {
        $blog = Blog::findOrFail($id);
        $this->removeFile($blog->image);
        $blog->delete();

        return redirect()->route('admin.blog-index')->with('success', 'Blog deleted successfully!');
    }

    /**
     * --------------------------------------------------------------------------
     * Private Helper Methods (Encapsulation)
     * --------------------------------------------------------------------------
     */

    private function uploadFile($file): string
    {
        $filename = 'blog_' . time() . '_' . uniqid() . '.' . $file->extension();
        $file->move(public_path('uploads/blogs/'), $filename);
        return $filename;
    }

    private function removeFile(?string $filename): void
    {
        if ($filename) {
            $path = public_path('uploads/blogs/' . $filename);
            if (File::exists($path)) {
                File::delete($path);
            }
        }
    }
}
