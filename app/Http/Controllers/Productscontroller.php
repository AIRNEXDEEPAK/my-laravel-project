<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class Productscontroller extends Controller
{
   
    public function index()
{
    $products = Product::latest()->get();
    return view('Products', compact('products'));
}

     public function ccreate(){
      
        return view('create_product');
    }

   public function store(Request $request)
{
    $validated = $request->validate([
        'productname' => 'required|string|max:255',
        'sku'         => 'nullable|string|max:100',
        'price'       => 'nullable|numeric',
        'stock'       => 'nullable|integer'
    ]);

    Product::create($validated);

    return redirect()->route('Products')->with('success', 'Product added successfully!');
}

public function edit($id)
{
    $product = Product::findOrFail($id);
    return view('edit_product', compact('product'));
}


// Update method
public function update(Request $request, $id)
{
    $validated = $request->validate([
        'productname' => 'required|string|max:255',
        'sku'         => 'nullable|string|max:100',
        'price'       => 'nullable|numeric',
        'stock'       => 'nullable|integer'
    ]);

    $product = Product::findOrFail($id);
    $product->update($validated);

    return redirect()->route('Products')->with('success', 'Product updated successfully!');
}

public function destroy($id)
{
    $product = Product::findOrFail($id);
    $product->delete();

    return redirect()->route('products')->with('success', 'Product deleted successfully.');
}

}
