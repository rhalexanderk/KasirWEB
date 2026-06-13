<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::latest()->get();

        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'barcode' => 'required',
            'name'    => 'required',
            'price'   => 'required|numeric',
            'stock'   => 'required|numeric'
        ]);

        Product::create([
            'barcode' => $request->barcode,
            'name'    => $request->name,
            'price'   => $request->price,
            'stock'   => $request->stock
        ]);

    return redirect('/products');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $product = Product::findOrFail($id);

        return view('products.edit', compact('product'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'barcode' => 'required',
            'name'    => 'required',
            'price'   => 'required|numeric',
            'stock'   => 'required|numeric'
        ]);

        $product = Product::findOrFail($id);

        $product->update([
            'barcode' => $request->barcode,
            'name'    => $request->name,
            'price'   => $request->price,
            'stock'   => $request->stock
        ]);

        return redirect('/products');
    }

    public function destroy(string $id)
    {
        Product::findOrFail($id)->delete();

        return redirect('/products');
    }
}