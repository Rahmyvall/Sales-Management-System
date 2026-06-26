<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Tampilkan semua data kategori
     */
    public function index(Request $request)
    {
        $query = Category::query();

        // fitur search
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        $categories = $query->latest()->paginate(10);

        return view('admin.categories.index', [
            'categories' => $categories,
            'title' => 'Data Category'
        ]);
    }

    /**
     * Form create
     */
    public function create()
    {
        return view('admin.categories.create', [
            'title' => 'Tambah Category'
        ]);
    }

    /**
     * Simpan data kategori baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'category_name' => 'required|string|max:255',
            'description'   => 'nullable|string',
        ]);

        Category::create([
            'category_name' => $request->category_name,
            'description'   => $request->description,
        ]);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Category berhasil ditambahkan!');
    }

    /**
     * Detail kategori
     */
    public function show($id)
    {
        $category = Category::findOrFail($id);

        return view('admin.categories.show', [
            'category' => $category,
            'title' => 'Detail Category'
        ]);
    }

    /**
     * Form edit
     */
    public function edit($id)
    {
        $category = Category::findOrFail($id);

        return view('admin.categories.edit', [
            'category' => $category,
            'title' => 'Edit Category'
        ]);
    }

    /**
     * Update data kategori
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'category_name' => 'required|string|max:255',
            'description'   => 'nullable|string',
        ]);

        $category = Category::findOrFail($id);

        $category->update([
            'category_name' => $request->category_name,
            'description'   => $request->description,
        ]);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Category berhasil diupdate!');
    }

    /**
     * Hapus data kategori
     */
    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Category berhasil dihapus!');
    }
}