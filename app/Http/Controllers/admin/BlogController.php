<?php


namespace App\Http\Controllers\admin;


use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;

class BlogController extends Controller
{
    //  LIST
    public function index()
    {
        $blogs = Blog::latest()->get();
        return view('admin.blog.index', compact('blogs'));
    }

    //  ADD FORM

    public function add()
    {
        return view('admin.blog.add');
    }

    public function save(Request $request)
{
    $validator = Validator::make($request->all(), [
        'title' => 'required|string|max:255',
        'description' => 'required|string',
        'image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
    ]);

    if ($validator->fails()) {
        return redirect()->back()
            ->withErrors($validator)
            ->withInput();
    }

    $slug = Str::slug($request->title);

    // image upload
    $blogimage = 'blog-' . time() . '.' . $request->image->extension();

    $request->image->move(public_path('uploads/blog'), $blogimage);

    // save blog
    $blog = new Blog();

    $blog->title = $request->title;
    $blog->slug = $slug;
    $blog->description = $request->description;
    $blog->image = $blogimage;

    $blog->image_alt = $request->image_alt;
$blog->meta_title = $request->meta_title;
$blog->meta_description = $request->meta_description;

    $blog->save();

    return redirect('admin/blogs')
        ->with('success', 'Blog added successfully');
}


    //  EDIT FORM
    public function edit($id)
    {
        $blog = Blog::findOrFail($id);
        return view('admin.blog.edit', compact('blog'));
    }

    //  UPDATE
    public function update(Request $request, $id)
    {
        $blog = Blog::findOrFail($id);

        $request->validate([
            'title' => 'required|max:255',
            'description' => 'required',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',

             'image_alt' => 'nullable|max:255',
            'meta_title' => 'nullable|max:255',
            'meta_description' => 'nullable'
                ]);

        if ($request->hasFile('image')) {

            // old image delete
            if ($blog->image && file_exists(public_path('uploads/blog/' . $blog->image))) {
                unlink(public_path('uploads/blog/' . $blog->image));
            }

            $imageName = 'blog_' . time() . '.' . $request->image->extension();
            $request->image->move(public_path('uploads/blog'), $imageName);

            $blog->image = $imageName;
        }

     $request->validate([
    'title' => 'required|max:255',
    'description' => 'required',
    'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',

    'image_alt' => 'nullable|max:255',
    'meta_title' => 'nullable|max:255',
    'meta_description' => 'nullable'
]);
        return redirect()->route('blogs.index')->with('success', 'Blog Updated');
    }

    // 📌 DELETE
    public function destroy($id)
    {
        $blog = Blog::findOrFail($id);

        if ($blog->image && file_exists(public_path('uploads/blog/' . $blog->image))) {
            unlink(public_path('uploads/blog/' . $blog->image));
        }

        $blog->delete();

        return back()->with('success', 'Blog Deleted');
    }
}