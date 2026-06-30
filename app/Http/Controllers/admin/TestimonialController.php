<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonials;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TestimonialController extends Controller
{
    // LIST
    public function index()
    {
        $testimonials = Testimonials::orderBy('id', 'desc')->get();
        return view('admin.testimonial.index', compact('testimonials'));
    }

    // ADD FORM
    public function add()
    {
        return view('admin.testimonial.add');
    }

    // SAVE
    public function save(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'        => 'required|string|max:255',
            'position'    => 'nullable|string|max:255',
            'description' => 'required|string',
            'rating'      => 'required|integer|min:1|max:5',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $testimonial = new Testimonials();
        $testimonial->name = $request->name;
        $testimonial->position = $request->position;
        $testimonial->description = $request->description;
        $testimonial->star = $request->rating;

        // IMAGE UPLOAD
        if ($request->hasFile('image')) {

            $imageName = 'testimonial-' . time() . '.' . $request->image->extension();

            $request->image->move(public_path('uploads/testimonials/'), $imageName);

            $testimonial->image = $imageName;
        }

        $testimonial->save();

        return redirect('admin/testimonials')->with('success', 'Testimonial added successfully');
    }

    // EDIT FORM
    public function edit($id)
    {
        $edittestimonial = Testimonials::findOrFail($id);
        return view('admin.testimonial.edit', compact('edittestimonial'));
    }

    // UPDATE
    public function update(Request $request, $id)
    {
        $testimonial = Testimonials::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name'        => 'required|string|max:255',
            'position'    => 'nullable|string|max:255',
            'description' => 'required|string',
            'rating'      => 'required|integer|min:1|max:5',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $testimonial->name = $request->name;
        $testimonial->position = $request->position;
        $testimonial->description = $request->description;
        $testimonial->star = $request->rating;

        // IMAGE UPDATE
        if ($request->hasFile('image')) {

            // old delete
            if ($testimonial->image && file_exists(public_path('uploads/testimonials/' . $testimonial->image))) {
                unlink(public_path('uploads/testimonials/' . $testimonial->image));
            }

            $imageName = 'testimonial-' . time() . '.' . $request->image->extension();

            $request->image->move(public_path('uploads/testimonials/'), $imageName);

            $testimonial->image = $imageName;
        }

        $testimonial->save();

        return redirect('admin/testimonials')->with('success', 'Testimonial updated successfully');
    }

    // DELETE
    public function delete($id)
    {
        $testimonial = Testimonials::findOrFail($id);

        if ($testimonial->image && file_exists(public_path('uploads/testimonials/' . $testimonial->image))) {
            unlink(public_path('uploads/testimonials/' . $testimonial->image));
        }

        $testimonial->delete();

        return redirect()->back()->with('success', 'Testimonial deleted successfully');
    }
}