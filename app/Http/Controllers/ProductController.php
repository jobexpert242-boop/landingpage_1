<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        $product = Product::first();

        return Inertia::render('Admin/Products/Product', [
            'product' => $product
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required',
            'heading1' => 'required',
            'heading2' => 'required',
            'video' => 'required',
            'regular_price' => 'required|integer',
            'discount_price' => 'required|integer',
            'return_day' => 'required|integer',
            'facility' => 'required',
            'why_us_product' => 'required',
            'phone' => 'required|integer',
            'image' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('images/products', 'public');
        }

        Product::create($data);

        return back()->with('status', 'Product Created');
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $data = $request->validate([
            'name' => 'required',
            'heading1' => 'required',
            'heading2' => 'required',
            'video' => 'required',
            'regular_price' => 'required|integer',
            'discount_price' => 'required|integer',
            'return_day' => 'required|integer',
            'facility' => 'required',
            'why_us_product' => 'required',
            'phone' => 'required|integer',
            'image' => 'sometimes|nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        unset($data['image']);

        if ($request->hasFile('image')) {

            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }

            $data['image'] = $request->file('image')->store('images/products', 'public');
        }

        $product->update($data);

        return back()->with('status', 'Product Updated');
    }
}
