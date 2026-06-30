<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
  
    public function index()
    {
        $categories = Category::latest()->get();
        return view('admin.store_categories.index', compact('categories'));
    }

    // 📌 CREATE PAGE
    public function create()
    {
        return view('admin.store_categories.create');
    }

    // 📌 STORE
   public function store(Request $request)
{
    $request->validate([
        'name' => 'required|unique:categories,name'
    ],[
        'name.unique' => 'This category already exists.'
    ]);

    Category::create([
        'name'        => $request->name,
        'slug'        => Str::slug($request->name),
        'description' => $request->description,
        'status'      => 1
    ]);

    return redirect()->route('categories.index')
        ->with('success', 'Category created successfully');
}

    // 📌 EDIT PAGE
    public function edit($id)
    {
        $category = Category::findOrFail($id);
        return view('admin.store_categories.edit', compact('category'));
    }

    // 📌 UPDATE
    public function update(Request $request, $id)
{
    $category = Category::findOrFail($id);

    $request->validate([
        'name' => 'required|unique:categories,name,' . $id
    ],[
        'name.unique' => 'This category already exists.'
    ]);

    $category->update([
        'name'        => $request->name,
        'slug'        => Str::slug($request->name),
        'description' => $request->description,
        'status'      => $request->status ?? 1
    ]);

    return redirect()->route('categories.index')
        ->with('success', 'Category updated successfully');
}

    // 📌 DELETE (soft style like your system)
    public function delete($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return back()->with('success', 'Category deleted successfully');
    }

    // 📌 STATUS CHANGE (optional)
    public function status($id)
    {
        $category = Category::findOrFail($id);
        $category->status = !$category->status;
        $category->save();

        return back()->with('success', 'Status updated');
    }
}