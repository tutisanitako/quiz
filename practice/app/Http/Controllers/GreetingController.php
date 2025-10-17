<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // for DB access

class GreetingController extends Controller
{
    // Show the greeting form
    public function showForm()
    {
        return view('greeting.form');
    }

    // Handle form submission
    public function saveGreeting(Request $request)
    {
        // Validation
        $request->validate([
            'name' => 'required|string|max:255',
            'color' => 'required|string|max:255',
            'activity' => 'required|string|max:1000',
        ]);

        // Save to database
        DB::table('greetings')->insert([
            'name' => $request->name,
            'color' => $request->color,
            'activity' => $request->activity,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        // Create a greeting message
        $greeting = "Hello {$request->name}! Your favorite color is {$request->color} and you love {$request->activity}.";

        // Show result
        return view('greeting.result', compact('greeting'));
    }
}
