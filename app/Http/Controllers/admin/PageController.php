<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Page;
use App\Models\PageSection;
use Illuminate\Support\Str;

class PageController extends Controller
{
    //  LIST
    public function index()
    {
        $pages = Page::latest()->get();
        return view('admin.pages.index', compact('pages'));
    }

    // CREATE
    public function create()
    {
        return view('admin.pages.add');
    }

    //  STORE
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
        ]);

        $page = Page::create([
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'type' => $request->type ?? 'page',
            'meta_title' => $request->meta_title,
            'meta_description' => $request->meta_description,
           'status' => $request->status ?? 1,
        ]);

       
        if ($request->sections) {
            foreach ($request->sections as $key => $section) {

                $imageName = null;

                if (isset($section['image'])) {
                    $file = $section['image'];
                    $imageName = uniqid() . '.' . $file->extension();
                    $file->move(public_path('uploads/sections'), $imageName);
                }

                PageSection::create([
                    'page_id' => $page->id,
                    'title' => $section['title'] ?? null,
                    'description' => $section['description'] ?? null,
                    'image' => $imageName,
                    'image_position' => $section['image_position'] ?? 'left',
                    'sort_order' => $key
                ]);
            }
        }

        return redirect()->route('pages.index')->with('success', 'Page Created');
    }

    // 📌 EDIT
    public function edit($id)
    {
        $page = Page::with('sections')->findOrFail($id);
        return view('admin.pages.edit', compact('page'));
    }

    // 📌 UPDATE
    public function update(Request $request, $id)
    {
        $page = Page::findOrFail($id);

        $request->validate([
            'title' => 'required|max:255',
        ]);

        $page->update([
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'type' => $request->type,
            'meta_title' => $request->meta_title,
            'meta_description' => $request->meta_description,
            'status' => $request->status,
        ]);

        // old sections delete
        PageSection::where('page_id', $page->id)->delete();

        // new sections
        if ($request->sections) {
            foreach ($request->sections as $key => $section) {

                $imageName = null;

                if (isset($section['image'])) {
                    $file = $section['image'];
                    $imageName = uniqid() . '.' . $file->extension();
                    $file->move(public_path('uploads/sections'), $imageName);
                }

                PageSection::create([
                    'page_id' => $page->id,
                    'title' => $section['title'] ?? null,
                    'description' => $section['description'] ?? null,
                    'image' => $imageName,
                    'image_position' => $section['image_position'] ?? 'left',
                    'sort_order' => $key
                ]);
            }
        }

        return redirect()->route('pages.index')->with('success', 'Page Updated');
    }

    // 📌 DELETE
    public function destroy($id)
    {
        PageSection::where('page_id', $id)->delete();
        Page::findOrFail($id)->delete();

        return back()->with('success', 'Page Deleted');
    }
}