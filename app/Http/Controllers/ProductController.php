<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Tag;

class ProductController extends Controller
{

    public function index()
    {
        $products = Product::with(['category', 'tags'])->get();
        return view('products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        $tags = Tag::all();
        return view('products.create', compact('categories', 'tags'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:1',
            'category_id' => 'required|exists:categories,id',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id'
        ]);

        $product = Product::create($request->only('name', 'price', 'category_id'));

        if ($request->tags) {
            $product->tags()->attach($request->tags);
        }

        return redirect()->route('item.index')->with('success', 'Продукт успішно додано!');
    }

    public function show($id)
    {
        $product = Product::with(['category', 'tags'])->findOrFail($id);
        return view('products.show', compact('product'));
    }
}
