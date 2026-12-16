<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::where('user_id', auth()->id())->get();

        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:income,expense',
        ]);

        $data['user_id'] = auth()->id();

        Category::create($data);

        return redirect()
            ->route('categories.index')
            ->with('success', 'Kategori berhasil ditambahkan');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(Category $category)
    {
        
    $category = Category::where('user_id', auth()->id())
        ->findOrFail($category->id);

    return view('categories.edit', compact('category'));
}
    

    public function update(Request $request, Category $category)
{
    $category = Category::where('user_id', auth()->id())
        ->findOrFail($category->id);

    $data = $request->validate([
        'name' => 'required|string|max:255',
        'type' => 'required|in:income,expense',
    ]);

    $category->update($data);

    return redirect()->route('categories.index')
        ->with('success', 'Kategori berhasil diperbarui');
}
   public function destroy(Category $category)
{
    $category = Category::where('user_id', auth()->id())
        ->findOrFail($category->id);

    $category->delete();

    return redirect()->route('categories.index')
        ->with('success', 'Kategori berhasil dihapus');
}
}