<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;

class TeamController extends Controller
{
   public function index()
{
    $teams = Team::latest()->get();

    return view('admin.teams.index', compact('teams'));
}

public function add()
{
    return view('admin.teams.add');
}



public function save(Request $request)
{
    $request->validate([
        'full_name'   => 'required',
        'designation' => 'required',
        'experience'  => 'required',
        'bio'         => 'required',
        'image'       => 'required|image|mimes:jpg,jpeg,png,webp',
    ]);

    $imageName = time().'.'.$request->image->extension();

    $request->image->move(
        public_path('uploads/teams'),
        $imageName
    );

    $team = new Team();

    $team->full_name   = $request->full_name;
    $team->slug        = Str::slug($request->full_name);
    $team->designation = $request->designation;
    $team->experience  = $request->experience;
    $team->bio         = $request->bio;
    $team->image       = $imageName;
    $team->image_alt   = $request->image_alt;
    $team->status      = $request->status;

    $team->save();

    return redirect()->route('teams.index')
        ->with('success', 'Team Member Added Successfully');
}

//edit function 
public function edit($id)
{
    $team = Team::findOrFail($id);

    return view('admin.teams.edit', compact('team'));
}

//update 

public function update(Request $request, $id)
{
    $team = Team::findOrFail($id);

    $team->full_name = $request->full_name;
    $team->slug = Str::slug($request->full_name);
    $team->designation = $request->designation;
    $team->experience = $request->experience;
    $team->bio = $request->bio;
    $team->image_alt = $request->image_alt;
    $team->status = $request->status;

    if ($request->hasFile('image')) {

        if ($team->image && file_exists(public_path('uploads/teams/' . $team->image))) {
            unlink(public_path('uploads/teams/' . $team->image));
        }

        $imageName = time() . '.' . $request->image->extension();

        $request->image->move(
            public_path('uploads/teams'),
            $imageName
        );

        $team->image = $imageName;
    }

    $team->save();

    return redirect()->route('teams.index')
        ->with('success', 'Team Member Updated Successfully');
}

public function delete($id)
{
    $team = Team::findOrFail($id);

    if ($team->image && file_exists(public_path('uploads/teams/' . $team->image))) {
        unlink(public_path('uploads/teams/' . $team->image));
    }

    $team->delete();

    return redirect()->back()
        ->with('success', 'Team Member Deleted Successfully');
}

}