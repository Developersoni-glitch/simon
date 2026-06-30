<?php
namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    // ================= LIST =================
       public function index()
{
    $allProducts = Product::with('category')
        ->latest()
        ->get();

    return view('admin.products.index', compact('allProducts'));
}

    // ================= ADD =================
    public function add()
    {
        $categories = Category::all();
        return view('admin.products.add', compact('categories'));
    }

    // ================= SAVE =================
    public function save(Request $request)
    {
        $request->validate([
            'name'        => 'required',
            'category_id' => 'required',
            'price'       => 'nullable|numeric',
            'stock'       => 'nullable|numeric',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png',
        ]);

        $product = new Product();

        $product->category_id = $request->category_id;
        $product->name        = $request->name;

        // SIMPLE SLUG
        $product->slug = Str::slug($request->name);

        $product->description = $request->description;
        $product->price       = $request->price;
        $product->stock       = $request->stock;
        $product->status      = 1;

        // IMAGE
        if ($request->hasFile('image')) {

            $file = 'product-' . time() . '.' . $request->image->extension();

            $request->image->move(public_path('uploads/products'), $file);

            $product->image = $file;
        }

        $product->save();

        return redirect('admin/products')
            ->with('success', 'Product Added Successfully');
    }

// ================= EDIT =================
    public function edit($slug)
    {
        $product = Product::with('images')
            ->where('slug', $slug)
            ->firstOrFail();

        $categories = Category::all();

        return view('admin.products.edit', compact('product', 'categories'));
    }

// ================= UPDATE =================
    public function update_product(Request $request, $slug)
    {
        $product = Product::where('slug', $slug)->firstOrFail();

        $request->validate([
            'name'        => 'required',
            'category_id' => 'required',
        ]);

        $product->category_id = $request->category_id;
        $product->name        = $request->name;

        // SIMPLE SLUG
        $product->slug = Str::slug($request->name);

        $product->description = $request->description;
        $product->price       = $request->price;
        $product->stock       = $request->stock;
        $product->status      = $request->status ?? 1;

        // IMAGE UPDATE
        if ($request->hasFile('image')) {

            if (
                $product->image &&
                file_exists(public_path('uploads/products/' . $product->image))
            ) {
                unlink(public_path('uploads/products/' . $product->image));
            }

            $file = 'product-' . time() . '.' . $request->image->extension();

            $request->image->move(public_path('uploads/products'), $file);

            $product->image = $file;
        }

        $product->save();

        return redirect('admin/products')
            ->with('success', 'Product Updated Successfully');
    }

    // ================= DELETE =================
    public function delete_product($slug)
    {
        $product = Product::where('slug', $slug)->firstOrFail();

        if ($product->image && file_exists(public_path('uploads/products/' . $product->image))) {
            unlink(public_path('uploads/products/' . $product->image));
        }

        $product->delete();

        return back()->with('success', 'Product Deleted');
    }

    // ================= STATUS =================
    public function status($slug, $status)
    {
        $product         = Product::where('slug', $slug)->firstOrFail();
        $product->status = $status;
        $product->save();

        return back()->with('success', 'Status Updated');
    }

    // ================= GALLERY =================

    public function store_image(Request $request)
    {
        if ($request->hasFile('image')) {

            foreach ($request->file('image') as $img) {

                $file = 'gallery-' . time() . rand(1, 9999) . '.' . $img->extension();
                $img->move(public_path('uploads/products'), $file);

                ProductImage::create([
                    'product_id' => $request->product_id,
                    'image'      => $file,
                ]);
            }
        }

        return back()->with('success', 'Images Uploaded Successfully');
    }

    public function destroyimage(Request $request)
    {
        $image = ProductImage::findOrFail($request->id);

        if ($image->image && file_exists(public_path('uploads/products/' . $image->image))) {
            unlink(public_path('uploads/products/' . $image->image));
        }

        $image->delete();

        return response()->json(['success' => true]);
    }

    public function reorder_image(Request $request, $id)
    {
        $image             = ProductImage::findOrFail($id);
        $image->sort_order = $request->position;
        $image->save();

        return response()->json(['status' => true]);
    }

    // ================= OPTIONAL =================

    public function update_image(Request $request)
    {
        return back();
    }

    public function delete_variation($id, $product_id)
    {
        return back();
    }

    public function delete_extras($id)
    {
        return back();
    }

    public function getProductVariantsPossibilities(Request $request)
    {
        return response()->json([]);
    }

    public function productVariantsEdit($product_id)
    {
        return view('admin.products.variants');
    }

    public function reorder_product(Request $request)
    {
        return response()->json(['status' => true]);
    }
}
