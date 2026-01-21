<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Home/Frontend Controller
     * Equivalent to Home.php in CodeIgniter
     */
    
    public function index()
    {
        return view('frontend.index');
    }
}
