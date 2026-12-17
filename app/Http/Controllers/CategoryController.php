<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Category;

class CategoryController extends Controller
{
    // List all categories
    public function index()
    {
        $categories = Category::withCount('chats')->orderBy('name')->get();
        return view('categories.index', compact('categories'));
    }

    // Show create category form
    public function create()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        return view('categories.create');
    }

    // Store a newly created category
    public function store(Request $request)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:categories,name'],
        ]);

        Category::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
        ]);

        return redirect()->route('categories.index')->with('success', 'Category created successfully!');
    }

    // Show a single category and its chats
    public function show(Category $category)
    {
        $chats = $category->chats()->with('user', 'category')->latest()->paginate(10);
        return view('categories.show', compact('category', 'chats'));
    }

    // Show edit category form
    public function edit(Category $category)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        return view('categories.edit', compact('category'));
    }

    // Update an existing category
    public function update(Request $request, Category $category)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:categories,name,' . $category->id],
        ]);

        $category->update([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
        ]);

        return redirect()->route('categories.index')->with('success', 'Category updated successfully!');
    }

    // Delete a category (only if it has no chats attached)
    public function destroy(Category $category)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        if ($category->chats()->count() > 0) {
            return redirect()->route('categories.index')
                ->with('error', 'Cannot delete a category that still has chats.');
        }

        $category->delete();

        return redirect()->route('categories.index')->with('success', 'Category deleted successfully!');
    }
}