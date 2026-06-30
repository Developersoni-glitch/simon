<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::latest()->get();

        return view('admin.services.index', compact('services'));
    }

    public function add()
    {
        return view('admin.services.add');
    }

    public function save(Request $request)
    {
        $request->validate([
            'page_title'       => 'required|max:255',
            'image'            => 'required|image|mimes:jpg,jpeg,png,webp',
            'content'          => 'required',
            'duration'         => 'required|numeric',
            'price'            => 'nullable|numeric',
            'status'           => 'required'
        ]);

        $imageName = null;

        if ($request->hasFile('image')) {

            $imageName = time() . '_' . rand(1111,9999) . '.' .
                $request->image->extension();

            $request->image->move(
                public_path('uploads/services'),
                $imageName
            );
        }

        Service::create([
            'page_title'       => $request->page_title,
            'slug'             => Str::slug($request->page_title),
            'image'            => $imageName,
            'image_alt'        => $request->image_alt,
            'meta_title'       => $request->meta_title,
            'meta_description' => $request->meta_description,
            'content'          => $request->content,
            'duration'         => $request->duration,
            'price'            => $request->price,
            'status'           => $request->status,
        ]);

        return redirect()
            ->route('services.index')
            ->with('success', 'Service Added Successfully');
    }

    public function edit($id)
    {
        $service = Service::findOrFail($id);

        return view('admin.services.edit', compact('service'));
    }

    public function update(Request $request, $id)
    {
        $service = Service::findOrFail($id);

        $request->validate([
            'page_title'       => 'required|max:255',
            'content'          => 'required',
            'duration'         => 'required|numeric',
            'price'            => 'nullable|numeric',
            'status'           => 'required',
            'image'            => 'nullable|image|mimes:jpg,jpeg,png,webp',
        ]);

        $service->page_title       = $request->page_title;
        $service->slug             = Str::slug($request->page_title);
        $service->image_alt        = $request->image_alt;
        $service->meta_title       = $request->meta_title;
        $service->meta_description = $request->meta_description;
        $service->content          = $request->content;
        $service->duration         = $request->duration;
        $service->price            = $request->price;
        $service->status           = $request->status;

        if ($request->hasFile('image')) {

            if (
                $service->image &&
                file_exists(public_path('uploads/services/' . $service->image))
            ) {
                unlink(
                    public_path('uploads/services/' . $service->image)
                );
            }

            $imageName = time() . '_' . rand(1111,9999) . '.' .
                $request->image->extension();

            $request->image->move(
                public_path('uploads/services'),
                $imageName
            );

            $service->image = $imageName;
        }

        $service->save();

        return redirect()
            ->route('services.index')
            ->with('success', 'Service Updated Successfully');
    }

    public function delete($id)
    {
        $service = Service::findOrFail($id);

        if (
            $service->image &&
            file_exists(public_path('uploads/services/' . $service->image))
        ) {
            unlink(
                public_path('uploads/services/' . $service->image)
            );
        }

        $service->delete();

        return redirect()
            ->back()
            ->with('success', 'Service Deleted Successfully');
    }
}