<?php

namespace App\Http\Controllers\landing;

use App\Http\Controllers\Controller;
use App\Models\Blog;

class ProductController extends Controller
{
    public function warning_tapes() {
        return view('frontend.warning-tapes');
    }

    public function warning_mats() {
        return view('frontend.warning-mats');
    }

    public function caution_tapes() {
        return view('frontend.caution-tapes');
    }

    public function barricade_tapes() {
        return view('frontend.barricade-tapes');
    }

    public function reliance_jio() {
        return view('frontend.reliance-jio-warning-tape');
    }

    public function underground_mesh() {
        return view('frontend.underground-warning-mesh');
    }

    public function marker_tile() {
        return view('frontend.marker-cable-protection-tile');
    }

    public function underground_tape() {
        return view('frontend.underground-warning-tape');
    }

    public function underground_caution() {
        return view('frontend.underground-caution-tape');
    }

    public function cable_tiles() {
        return view('frontend.cable-protection-cover-tiles');
    }

    public function applications() {
        return view('frontend.applications');
    }

    public function blogs() {
        $blogs = Blog::where('vendor_id',1)->orderBy('created_at','desc')->get();
        return view('frontend.blogs', compact('blogs'));
    }

    public function quote() {
        return view('frontend.get-a-quote');
    }
}

