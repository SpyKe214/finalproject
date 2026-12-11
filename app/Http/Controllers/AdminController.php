<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function index()
    {
        $products = Product::latest()->get();
        
        return view('admin.dashboard', compact('products'));
    }

    public function create()
    {
        return view('admin.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'brand' => 'required|string',
            'size' => 'required|string',
            'condition' => 'required|in:Nuevo,Usado',
            'price' => 'required|numeric|min:0',
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048', 
        ]);

        $imagePath = $request->file('image')->store('products', 'public');

        Product::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'description' => $request->description,
            'brand' => $request->brand,
            'size' => $request->size,
            'condition' => $request->condition,
            'price' => $request->price,
            'status' => 'active',
            'image_path' => $imagePath,
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Zapatilla añadida correctamente.');
    }

    public function edit(Product $product)
    {
        if ($product->user_id !== Auth::id()) abort(403);
        
        return view('admin.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        if ($product->user_id !== Auth::id()) abort(403);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'brand' => 'required|string',
            'size' => 'required|string',
            'condition' => 'required|in:Nuevo,Usado',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048', 
        ]);

        $data = $request->except(['image']);

        if ($request->hasFile('image')) {
            if ($product->image_path && $product->image_path !== 'default.png') {
                Storage::disk('public')->delete($product->image_path);
            }
            $data['image_path'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        return redirect()->route('admin.dashboard')->with('success', 'Zapatilla actualizada correctamente.');
    }

    public function destroy(Product $product)
    {
        if ($product->user_id !== Auth::id()) abort(403);

        if ($product->image_path && $product->image_path !== 'default.png') {
            Storage::disk('public')->delete($product->image_path);
        }
        
        $product->delete();

        return redirect()->route('admin.dashboard')->with('success', 'Zapatilla eliminada.');
    }
}