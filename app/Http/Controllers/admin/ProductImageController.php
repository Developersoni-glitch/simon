<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\ProductImage;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductImageController extends Controller
{
    // 📌 SHOW GALLERY
    public function index($id)
    {
        $product = Product::with('images')->findOrFail($id);

        return view(
            'admin.products.gallery',
            compact('product')
        );
    }


    // 📌 STORE MULTIPLE IMAGES
    public function store(Request $request)
    {
        $request->validate([

            'product_id' => 'required',

            'images.*' => 'required|image|mimes:jpg,jpeg,png,webp',

            'title' => 'nullable|array',

            'size' => 'nullable|array',

        ]);

        // CREATE FOLDER IF NOT EXISTS
        $destinationPath = public_path('uploads/products');

        if (!file_exists($destinationPath)) {

            mkdir($destinationPath, 0777, true);
        }

        // UPLOAD IMAGES
        if ($request->hasFile('images')) {

            foreach ($request->file('images') as $key => $img) {

                $fileName = time().'_'.rand(111,999).'.'.$img->getClientOriginalExtension();

                $img->move($destinationPath, $fileName);

                ProductImage::create([

                    'product_id' => $request->product_id,

                    'image' => $fileName,

                    'title' => $request->title[$key] ?? null,

                    'size' => $request->size[$key] ?? null,

                    'sort_order' => 0,

                ]);
            }
        }

        return back()->with(
            'success',
            'Images uploaded successfully'
        );
    }


    // 📌 EDIT IMAGE PAGE
    public function edit($id)
    {
        $image = ProductImage::findOrFail($id);

        return view(
            'admin.products.editimage',
            compact('image')
        );
    }


    // 📌 UPDATE IMAGE
    public function update(Request $request, $id)
    {
        $image = ProductImage::findOrFail($id);

        $request->validate([

            'title' => 'nullable|string|max:255',

            'size' => 'nullable|string|max:255',

            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp'

        ]);

        // IMAGE UPDATE
        if ($request->hasFile('image')) {

            // OLD IMAGE PATH
            $oldPath = public_path(
                'uploads/products/'.$image->image
            );

            // DELETE OLD IMAGE
            if (
                file_exists($oldPath) &&
                !empty($image->image)
            ) {
                unlink($oldPath);
            }

            // NEW IMAGE
            $file = $request->file('image');

            $fileName = time().'_'.$file->getClientOriginalName();

            $file->move(
                public_path('uploads/products'),
                $fileName
            );

            // SAVE IMAGE NAME
            $image->image = $fileName;
        }

        // UPDATE OTHER DATA
        $image->title = $request->title;

        $image->size = $request->size;

        $image->save();

        // REDIRECT BACK TO GALLERY
        return redirect(
            'admin/products/gallery/'.$image->product_id
        )->with(
            'success',
            'Image updated successfully'
        );
    }


    // 📌 DELETE IMAGE
    public function delete($id)
    {
        $image = ProductImage::findOrFail($id);

        // IMAGE PATH
        $path = public_path(
            'uploads/products/'.$image->image
        );

        // DELETE IMAGE
        if (
            file_exists($path) &&
            !empty($image->image)
        ) {
            unlink($path);
        }

        // DELETE DATABASE RECORD
        $image->delete();

        return back()->with(
            'success',
            'Image deleted successfully'
        );
    }


    // 📌 REORDER IMAGE
    public function reorder(Request $request)
    {
        foreach ($request->order as $item) {

            ProductImage::where(
                'id',
                $item['id']
            )->update([

                'sort_order' => $item['position']

            ]);
        }

        return response()->json([

            'status' => 1,

            'message' => 'Image order updated successfully'

        ]);
    }
}