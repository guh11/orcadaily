<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Products;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('products')->orderBy('name')->get();

        return view('admin.categories.index', compact('categories'));
    }
        public function store(Request $request)
    {
        $request->merge(['name' => trim(preg_replace('/\s+/', ' ', (string) $request->input('name')))]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:categories,name'],
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.max'      => 'Nama kategori maksimal 100 karakter.',
            'name.unique'   => 'Kategori dengan nama itu sudah ada.',
        ]);

        Category::create($validated);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }
        public function update(Request $request, Category $category)
    {
        $request->merge(['name' => trim(preg_replace('/\s+/', ' ', (string) $request->input('name')))]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:categories,name'],
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.max'      => 'Nama kategori maksimal 100 karakter.',
            'name.unique'   => 'Kategori dengan nama itu sudah ada.',
        ]);

        $oldName = $category->name;

        DB::transaction(function () use ($category, $validated, $oldName) {
            $category->update($validated);
            Products::where('category_name', $oldName)->update(['category_name' => $validated['name']]);
        });

        return redirect()->route('admin.categories.index')
            ->with('success', 'Nama kategori diperbarui.');
    }
        public function destroy(Category $category)
    {
        $used = Products::where('category_name', $category->name)->count();

        if ($used > 0) {
            return redirect()->route('admin.categories.index')->withErrors([
                'category' => 'Kategori "' . $category->name . '" masih dipakai ' . $used . ' produk.',
            ]);
        }

        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}