<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('equipment')->paginate(15);
        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories',
            'description' => 'nullable|string',
        ]);

        Category::create($validated);

        logActivity('create', 'Category', null, 'Membuat kategori baru: ' . $validated['name']);

        return redirect()->route('categories.index')->with('success', 'Kategori berhasil dibuat.');
    }

    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
            'description' => 'nullable|string',
        ]);

        $category->update($validated);

        logActivity('update', 'Category', $category->id, 'Mengupdate kategori: ' . $category->name);

        return redirect()->route('categories.index')->with('success', 'Kategori berhasil diupdate.');
    }

    public function destroy(Category $category)
    {
        if ($category->equipment()->count() > 0) {
            return back()->with('error', 'Tidak dapat menghapus kategori yang masih memiliki alat.');
        }

        $category->delete();

        logActivity('delete', 'Category', $category->id, 'Menghapus kategori: ' . $category->name);

        return redirect()->route('categories.index')->with('success', 'Kategori berhasil dihapus.');
    }
}
