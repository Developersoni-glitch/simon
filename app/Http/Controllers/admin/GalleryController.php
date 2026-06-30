<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\GalleryImage;

class GalleryController extends Controller
{
    // LIST
    public function index()
    {
        $galleryImages = GalleryImage::with('category')
                        ->latest()
                        ->get();

        return view(
            'admin.gallery.index',
            compact('galleryImages')
        );
    }

    // ADD FORM
    public function create()
    {
        $categories = Category::where('status', 1)->get();

        return view(
            'admin.gallery.add',
            compact('categories')
        );
    }

    // STORE
    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required',
            'image.*' => 'required|image|mimes:jpg,jpeg,png,webp'
        ]);

        if ($request->hasFile('image')) {

            foreach ($request->file('image') as $img) {

                $imageName = 'gallery-' . time() .
                             rand(111,999) . '.' .
                             $img->extension();

                $img->move(
                    public_path('uploads/gallery'),
                    $imageName
                );

                GalleryImage::create([
                    'category_id' => $request->category_id,
                    'image' => $imageName
                ]);
            }
        }

        return redirect('admin/gallery')
                ->with('success', 'Gallery Images Added');
    }



    // EDIT
public function edit($id)
{
    $gallery = GalleryImage::findOrFail($id);

    $categories = Category::where('status',1)->get();

    return view(
        'admin.gallery.edit',
        compact('gallery','categories')
    );
}


// UPDATE
public function update(Request $request, $id)
{
    $gallery = GalleryImage::findOrFail($id);

    $request->validate([
        'category_id' => 'required'
    ]);

    $gallery->category_id = $request->category_id;

    // IMAGE UPDATE
    if ($request->hasFile('image')) {

        // OLD DELETE
        if ($gallery->image &&
            file_exists(
                public_path(
                    'uploads/gallery/' . $gallery->image
                )
            )) {

            unlink(
                public_path(
                    'uploads/gallery/' . $gallery->image
                )
            );
        }

        $imageName = 'gallery-' .
                     time() . '.' .
                     $request->image->extension();

        $request->image->move(
            public_path('uploads/gallery'),
            $imageName
        );

        $gallery->image = $imageName;
    }

    $gallery->save();

    return redirect('admin/gallery')
            ->with(
                'success',
                'Gallery Updated Successfully'
            );
}

    // DELETE
    public function destroy($id)
    {
        $image = GalleryImage::findOrFail($id);

        if ($image->image &&
            file_exists(
                public_path(
                    'uploads/gallery/' . $image->image
                )
            )) {

            unlink(
                public_path(
                    'uploads/gallery/' . $image->image
                )
            );
        }

        $image->delete();

        return back()->with(
            'success',
            'Image Deleted Successfully'
        );
    }
}