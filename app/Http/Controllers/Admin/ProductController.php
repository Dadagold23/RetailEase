<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Models\Tenant;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::forCurrentTenant()->with(['tenant', 'category'])->latest()->paginate(12);
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $product = new Product();
        $tenants = Tenant::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();

        if (auth()->user()->role?->slug !== 'super-admin') {
            $data['tenant_id'] = auth()->user()->tenant_id;
        }

        return view('admin.products.create', compact('product', 'tenants', 'categories'));
    }

    public function store(StoreProductRequest $request)
    {
        Product::create($request->validated());
        
        if (auth()->user()->role?->slug !== 'super-admin') {
            $data['tenant_id'] = auth()->user()->tenant_id;
        }

        return redirect()->route('admin.products.index')->with('success', 'Product created successfully.');
    }

    public function show(Product $product)
    {
        $product->load('tenant', 'category');
        return view('admin.products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        $tenants = Tenant::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();

        return view('admin.products.edit', compact('product', 'tenants', 'categories'));
    }

    public function update(UpdateProductRequest $request, Product $product)
    {
        $product->update($request->validated());

        return redirect()->route('admin.products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Product deleted successfully.');
    }
}
