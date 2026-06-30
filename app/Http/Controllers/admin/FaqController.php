<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class FaqController extends Controller
{
    public function index()
    {
        $faqs = Faq::orderBy('id', 'desc')->get();
        return view('admin.faq.index', compact('faqs'));
    }

    public function add()
    {
        return view('admin.faq.add');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'question' => 'required|string|max:255',
            'answer' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $faq = new Faq();
        $faq->question = $request->question;
        $faq->answer = $request->answer;

        if ($request->hasFile('image')) {
            $imageName = 'faq-' . time() . '.' . $request->image->extension();
            $request->image->move(storage_path('app/public/admin-assets/images/faq/'), $imageName);
            $faq->image = $imageName;
        }

        $faq->save();

        return redirect('admin/faq')->with('success', 'FAQ added successfully');
    }

    public function edit($id)
    {
        $faq = Faq::findOrFail($id);
        return view('admin.faq.edit', compact('faq'));
    }

    public function update(Request $request, $id)
    {
        $faq = Faq::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'question' => 'required|string|max:255',
            'answer' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $faq->question = $request->question;
        $faq->answer = $request->answer;

        if ($request->hasFile('image')) {
            // Delete old image
            if ($faq->image && file_exists(storage_path('app/public/admin-assets/images/faq/' . $faq->image))) {
                unlink(storage_path('app/public/admin-assets/images/faq/' . $faq->image));
            }
            $imageName = 'faq-' . time() . '.' . $request->image->extension();
            $request->image->move(storage_path('app/public/admin-assets/images/faq/'), $imageName);
            $faq->image = $imageName;
        }

        $faq->update();

        return redirect('admin/faq')->with('success', 'FAQ updated successfully');
    }

    public function destroy($id)
    {
        $faq = Faq::findOrFail($id);
        if ($faq->image && file_exists(storage_path('app/public/admin-assets/images/faq/' . $faq->image))) {
            unlink(storage_path('app/public/admin-assets/images/faq/' . $faq->image));
        }
        $faq->delete();

        return redirect()->back()->with('success', 'FAQ deleted successfully');
    }
}

