<?php

namespace App\Http\Controllers;

class WelcomeController extends Controller
{
    public function index()
    {
        return view('welcome'); // Ini akan memanggil file resources/views/welcome.blade.php
    }
}