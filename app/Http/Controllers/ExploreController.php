<?php

namespace App\Http\Controllers;

use App\Models\Vacancy;
use Illuminate\Http\Request;

class ExploreController extends Controller
{
    

    public function index() {
        return view('explore.index', [
            'vacancies' => Vacancy::orderBy('id', 'desc')->paginate(15),
        ]);
    }
}
