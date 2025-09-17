<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Show the welcome page.
     */
    public function welcome()
    {
        return view('welcome');
    }

    /**
     * Show the application dashboard.
     */
    public function index()
    {
        return view('home');
    }
}