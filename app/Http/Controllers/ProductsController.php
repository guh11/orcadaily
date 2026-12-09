<?php

namespace App\Http\Controllers;

use App\Models\Products;
use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Validation\Rule;

class ProductsController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('q');

        $products = Products::query()
            ->when($search, function ($query, $search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('name', 'LIKE', "%{$search}%")
                        ->orWhere('category_name', 'LIKE', "%{$search}%")
                        ->orWhere('description', 'LIKE', "%{$search}%");
                });
            })
            ->latest()
            ->get();

        $categories = Products::query()
            ->whereNotNull('category_name')
            ->pluck('category_name')
            ->map(fn ($name) => trim((string) $name))
            ->filter()
            ->unique(fn ($name) => strtolower($name))
            ->values();

        return view('products.index', compact('products', 'search', 'categories'));
    }

    public function show($id)
    {
        $product = Products::findOrFail($id);
        $relatedProducts = Products::where('id', '!=', $id)->take(4)->get();

        return view('products.show', compact('product', 'relatedProducts'));
    }

    public function adminIndex()
    {
        $products = Products::orderBy('id', 'desc')->get();
        $categories = $products->pluck('category_name')->filter()->unique()->values();
        $categoryOptions = Category::orderBy('name')->pluck('name');

        return view('admin.products.index', compact('products', 'categories', 'categoryOptions'));

    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_name' => ['required', Rule::in(Category::pluck('name')->all())],
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'weight_gram' => 'nullable|integer|min:0',
            'description' => 'nullable|string',
            'image_file' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
        ], [
            'category_name.in' => 'Kategori tidak valid. Pilih dari daftar kategori.',
        ]);

        $imagePath = 'img';
        if ($request->hasFile('image_file')) {
            $imagePath = $request->file('image_file')->store('products', 'public');
        }

        Products::create([
            'name' => $validated['name'],
            'category_name' => $validated['category_name'],
            'price' => $validated['price'],
            'stock' => $validated['stock'],
            'weight_gram' => $validated['weight_gram'] ?? 0,
            'description' => $validated['description'] ?? null,
            'image' => $imagePath,
        ]);

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $products = Products::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_name' => ['required', Rule::in(Category::pluck('name')->all())],
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'weight_gram' => 'nullable|integer|min:0',
            'description' => 'nullable|string',
            'image_file' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
        ], [
            'category_name.in' => 'Kategori tidak valid. Pilih dari daftar kategori.',
        ]);

        $imagePath = $products->image;
        if ($request->hasFile('image_file')) {
            $imagePath = $request->file('image_file')->store('products', 'public');
        }

        $products->update([
            'name' => $validated['name'],
            'category_name' => $validated['category_name'],
            'price' => $validated['price'],
            'stock' => $validated['stock'],
            'weight_gram' => $validated['weight_gram'] ?? $products->weight_gram,
            'description' => $validated['description'] ?? $products->description,
            'image' => $imagePath,
        ]);
        
        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $products = Products::findOrFail($id);
        $products->delete();

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil dihapus.');
    }
}