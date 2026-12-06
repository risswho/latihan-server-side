<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class pageController extends Controller
{
    public function login()
    {
        return view('auth.login');
    }

    public function dashboard()
    {
        return view('dashboard');
    }

    public function register()
    {
        return view('auth.register');
    }

    public function create()
    {
        return view('course.create');
    }
    
    public function edit()
    {
        return view('course.edit');
    }
}
