<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AboutFrontendController extends Controller
{
    // index
    public function index()
    {
        return view('page.frontend.about.index');
    }
}
