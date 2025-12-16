<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AboutController extends Controller
{
    function index(){

        $nama = "Naufal";
        return view('halo.about', compact('nama'));
    }
}
