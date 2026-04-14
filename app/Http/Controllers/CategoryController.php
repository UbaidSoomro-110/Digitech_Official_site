<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Blog;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        // Order by name so the list is easy to read
        $categories = Category::orderBy('name', 'asc')->get();
        return view('admin.category.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name'
        ]);

        Category::create(['name' => $request->name]);

        return back()->with('success', 'New category created successfully!');
    }

    public function destroy($id)
    {
        $category = Category::findOrFail($id);

        // Optimization: Prevent deletion if category is in use
        $usageCount = Blog::where('category', $category->name)->count();

        if ($usageCount > 0) {
            return back()->with('error', "Cannot delete! This category is used by $usageCount blog(s).");
        }

        $category->delete();
        return back()->with('success', 'Category removed successfully!');
    }
}
