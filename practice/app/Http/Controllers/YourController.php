<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class YourController extends Controller
{
    public function func_1()
    {
        // You can return text
        // return "Hello from func_1 inside YourController!";

        // Or return a view (for example, a Blade file named 'test.blade.php')
        return view('home', [
            'title' => 'Welcome to func_1',
            'message' => 'This page is rendered by YourController.'
        ]);
    }
}
