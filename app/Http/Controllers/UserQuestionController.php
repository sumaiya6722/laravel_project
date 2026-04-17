<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserQuestionController extends Controller
{
    /**
     * Display the question form.
     */
    public function create()
    {
        return view('user-question');
    }

    /**
     * Store the user's question in the database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|max:50',
            'question' => 'required',
        ]);

        // Insert into the coms_with_admin table
        DB::table('coms_with_admin')->insert([
            'username' => $request->input('username'),
            'question' => $request->input('question'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Your question has been submitted successfully!');
    }
}
