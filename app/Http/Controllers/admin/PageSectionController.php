<?php

namespace App\Http\Controllers\Admin; 

use App\Http\Controllers\Controller; 
use Illuminate\Http\Request;
use App\Models\PageSection;

class PageSectionController extends Controller
{
    //  STORE SECTION
    public function store(Request $request)
    {
        $request->validate([
            'page_id' => 'required|exists:pages,id',
            'title' => 'required|max:255',
            'description' => 'nullable',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'image_position' => 'nullable|in:left,right',
            'sort_order' => 'nullable|integer'
        ]);

        $section = new PageSection();

        $section->page_id = $request->page_id;
        $section->title = $request->title;
        $section->description = $request->description;
        $section->image_position = $request->image_position ?? 'left';
        $section->sort_order = $request->sort_order ?? 0;

        // 🔥 Image Upload
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $fileName = uniqid() . '.' . $file->extension(); // ✅ unique name
            $file->move(public_path('uploads/sections'), $fileName);
            $section->image = $fileName;
        }

        $section->save();

        return back()->with('success', 'Section Added Successfully');
    }

    // 📌 EDIT SECTION
    public function edit($id)
    {
        $section = PageSection::findOrFail($id);
        return view('admin.pages.section_edit', compact('section'));
    }

    // 📌 UPDATE SECTION
    public function update(Request $request, $id)
    {
        $section = PageSection::findOrFail($id);

        $request->validate([
            'title' => 'required|max:255',
            'description' => 'nullable',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'image_position' => 'nullable|in:left,right',
            'sort_order' => 'nullable|integer'
        ]);

        $section->title = $request->title;
        $section->description = $request->description;
        $section->image_position = $request->image_position ?? 'left';
        $section->sort_order = $request->sort_order ?? 0;

        // 🔥 Image Upload (Replace)
        if ($request->hasFile('image')) {

            // old image delete (optional but best)
            if ($section->image && file_exists(public_path('uploads/sections/' . $section->image))) {
                unlink(public_path('uploads/sections/' . $section->image));
            }

            $file = $request->file('image');
            $fileName = uniqid() . '.' . $file->extension();
            $file->move(public_path('uploads/sections'), $fileName);

            $section->image = $fileName;
        }

        $section->save();

        return back()->with('success', 'Section Updated Successfully');
    }

    // 📌 DELETE SECTION
    public function delete($id)
    {
        $section = PageSection::findOrFail($id);

        // 🔥 Image delete
        if ($section->image && file_exists(public_path('uploads/sections/' . $section->image))) {
            unlink(public_path('uploads/sections/' . $section->image));
        }

        $section->delete();

        return back()->with('success', 'Section Deleted Successfully');
    }
}