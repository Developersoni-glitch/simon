<?php
namespace App\Http\Controllers\admin;
use App\Http\Controllers\Controller;
use App\Models\Features;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
class FeaturesController extends Controller
{
    public function index(Request $request)
    {
        $features = Features::orderBy('id', 'desc')->get();
        return view('admin.features.index', compact('features'));
    }
    public function add(Request $request)
    {
        return view('admin.features.add');
    }
    public function save(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $features = new Features();
        $features->title = $request->title;
        $features->description = $request->description;

        if ($request->hasFile('image')) {
            $featureimage = 'feature-' . time() . '.' . $request->image->extension();
            $request->image->move('uploads/features', $featureimage);
            $features->image = $featureimage;
        }

        $features->save();
        return redirect('admin/features')->with('success', 'Feature added successfully');
    }
    public function edit($id)
    {
        $editfeature = Features::findOrFail($id);
        return view('admin.features.edit', compact('editfeature'));
    }
    public function update(Request $request, $id)
    {
        $editfeature = Features::findOrFail($request->id);
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $editfeature->title = $request->title;
        $editfeature->description = $request->description;

       if ($request->hasFile('image')) {
            $featureimage = 'feature-' . time() . '.' . $request->image->extension();
            $request->image->move('uploads/features', $featureimage);
            $editfeature->image = $featureimage;
        }

        $editfeature->update();
        return redirect('admin/features')->with('success', 'Feature updated successfully');
    }
    public function delete($id)
    {
        $feature = Features::findOrFail($id);
        if ($feature->image && file_exists('uploads/features/' . $feature->image)) {
            unlink('uploads/features/' . $feature->image);
        }
        $feature->delete();
        return redirect()->back()->with('success', 'Feature deleted successfully');
    }
}
