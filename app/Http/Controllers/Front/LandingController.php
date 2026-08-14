<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;

class LandingController extends Controller
{
    public function index()
    {
        return view('landing.index');
    }
}
