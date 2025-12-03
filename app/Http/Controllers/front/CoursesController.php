<?php

namespace App\Http\Controllers\front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CoursesController extends Controller
{
    //
    public function courses()
    {
        return view('front.pages.courses');
    }
}
