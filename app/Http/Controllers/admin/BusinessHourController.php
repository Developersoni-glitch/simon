<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BusinessHour;
use Illuminate\Http\Request;

class BusinessHourController extends Controller
{
    public function index()
    {
        $hours = BusinessHour::orderBy('id','ASC')->get();

        return view('admin.business-hours.index',compact('hours'));
    }

    public function create()
    {
        return view('admin.business-hours.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'day_name'=>'required',
            'start_time'=>'required',
            'end_time'=>'required',
        ]);

        BusinessHour::create([
            'day_name'=>$request->day_name,
            'start_time'=>$request->start_time,
            'end_time'=>$request->end_time,
            'status'=>$request->status
        ]);

        return redirect()
            ->route('business-hours.index')
            ->with('success','Business hour added successfully');
    }

    public function edit($id)
    {
        $hour = BusinessHour::findOrFail($id);

        return view(
            'admin.business-hours.edit',
            compact('hour')
        );
    }

    public function update(Request $request,$id)
    {
        $hour = BusinessHour::findOrFail($id);

        $hour->update([
            'day_name'=>$request->day_name,
            'start_time'=>$request->start_time,
            'end_time'=>$request->end_time,
            'status'=>$request->status
        ]);

        return redirect()
            ->route('business-hours.index')
            ->with('success','Updated Successfully');
    }

    public function destroy($id)
    {
        BusinessHour::findOrFail($id)->delete();

        return redirect()
            ->back()
            ->with('success','Deleted Successfully');
    }
}