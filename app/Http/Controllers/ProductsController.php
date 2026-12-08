<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Products;

class ProductsController extends Controller
{
    public function index()
    {
        $products = Products::all();

        return view('products.index', compact('products'));
    }
    public function create()
    {
        return view('products.create');
    }
    public function show($id)
    {
    $products = Products::findOrFail($id);

        dd($products->toArray());

    return view('products.show', compact('products'));
    }
    public function edit($id)
    {
        $products = Products::findOrFail($id);

        return view('products.edit', compact('products'));
    }
    
    public function store(Request $request)
    {
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'price' => 'required|numeric|min:0',
        'stock' => 'required|integer|min:0',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'description' => 'nullable|string',
    ]);

    if ($request->hasFile('image') && $request->file('image')->isValid()) {
        $file = $request->file('image');
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('/storage/products'), $filename);
        $validated['image'] = 'products/' . $filename;
    }

    Products::create($validated);

    return redirect()->route('products.index')->with('success', 'Produk berhasil ditambahkan.');
    }
    public function update(Request $request, $id)
    {
    $products = Products::findOrFail($id);

    $validated = $request->validate([
        'name' => 'required|string|max:100',
        'price' => 'required|numeric',
        'stock' => 'required|integer|min:0',
        'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        'description' => 'nullable|string',
    ]);

    if ($request->hasFile('image') && $request->file('image')->isValid()) {
        if ($products->image && file_exists(public_path('storage/' . $products->image))) {
            unlink(public_path('storage/' . $products->image));
        }

        $file = $request->file('image');
        $filename = time() . '_' . $file->getClientOriginalName();
        $destination = public_path('storage/products');

        if (!file_exists($destination)) {
            mkdir($destination, 0755, true);
        }

        $file->move($destination, $filename);
        $validated['image'] = 'products/' . $filename;
    }

    $products->update($validated);

    return redirect()
        ->route('products.index')->with('success', 'Produk berhasil diperbarui.');
    }
    public function destroy($id)
    {
        $products = Products::findOrFail($id);

        $products->delete();

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }

}