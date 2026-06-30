<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\Request;

class BannerController extends Controller
{
    // LIST
    public function index()
    {
        $banners = Banner::latest()->get();
        return view('admin.banner.banner', compact('banners'));
    }

    // ADD FORM
    public function create()
    {
       return view('admin.banner.add');
    }

    // STORE
    public function store(Request $request)
    {
        $request->validate([
            'banner_image' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $imageName = 'banner-' . time() . '.' . $request->banner_image->extension();
        $request->banner_image->move('uploads/banners', $imageName);

        $banner = new Banner();
        $banner->banner_image = $imageName;
        $banner->vendor_id = null;
        $banner->save();

        return redirect('admin/banners')->with('success', 'Banner added successfully');
    }

    // EDIT
    public function edit($id)
    {
        $banner = Banner::findOrFail($id);
        $getbannerdata = $banner;
        return view('admin.banner.edit', compact('getbannerdata'));
    }

    // UPDATE
    public function update(Request $request, $id)
    {
        $banner = Banner::findOrFail($id);

        $request->validate([
            'banner_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('banner_image')) {

            // old delete
            if ($banner->banner_image && file_exists('uploads/banners/' . $banner->banner_image)) {
                unlink('uploads/banners/' . $banner->banner_image);
            }

            $imageName = 'banner-' . time() . '.' . $request->banner_image->extension();
            $request->banner_image->move('uploads/banners', $imageName);

            $banner->banner_image = $imageName;
        }

        $banner->save();

        return redirect('admin/banners')->with('success', 'Banner updated successfully');
    }

    // DELETE
    public function destroy($id)
    {
        $banner = Banner::findOrFail($id);

        if ($banner->banner_image && file_exists('uploads/banners/' . $banner->banner_image)) {
            unlink('uploads/banners/' . $banner->banner_image);
        }

        $banner->delete();

        return back()->with('success', 'Banner deleted successfully');
    }
}