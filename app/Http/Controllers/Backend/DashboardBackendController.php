<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardBackendController extends Controller
{
    //index
    public function index() {
        return view('page.Backend.Dashboard.index');
    }    
}