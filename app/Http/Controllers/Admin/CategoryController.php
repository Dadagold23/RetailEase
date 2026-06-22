<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
use App\Models\Tenant;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::with('tenant')->latest()->paginate(12);
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        $category = new Category();
        $tenants = Tenant::orderBy('name')->get();

        return view('admin.categories.create', compact('category', 'tenants'));
    }

    public function store(StoreCategoryRequest $request)
    {
        Category::create($request->validated());

        return redirect()->route('admin.categories.index')->with('success', 'Category created successfully.');
    }

    public function show(Category $category)
    {
        $category->load('tenant', 'products');
        return view('admin.categories.show', compact('category'));
    }

    public function edit(Category $category)
    {
        $tenants = Tenant::orderBy('name')->get();

        return view('admin.categories.edit', compact('category', 'tenants'));
    }

    public function update(UpdateCategoryRequest $request, Category $category)
    {
        $category->update($request->validated());

        return redirect()->route('admin.categories.index')->with('success', 'Category updated successfully.');
    }

    public function destroy(Category $category)
    {
        $category->delete();

        return redirect()->route('admin.categories.index')->with('success', 'Category deleted successfully.');
    }
}
