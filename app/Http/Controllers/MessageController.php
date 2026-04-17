<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;
#use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    // Store a new message
   // Store a new message
   public function store(Request $request)
   {
       // Validate the request
       $request->validate([
           'username' => 'required|string|max:255',
           'user_msg' => 'required|string',
       ]);

       // Create a new message record
       $message = new Message();
       $message->username = $request->username;
       $message->user_msg = $request->user_msg;
       $message->save();
       // Redirect to a success page or back to the form with a success message
       return redirect()->route('messages.success')->with('success', 'Your message has been sent successfully!');
       // Check if the message was saved successfully
    //    if ($message) {
    //        return redirect()->back()->with('success', 'Message sent successfully!');
    //    } else {
    //        return redirect()->back()->with('error', 'Failed to send the message.');
    //    }
   }


     // Fetch user's questions and replies
     public function index()
     {
         // Fetch all messages (questions and replies)
         $messages = Message::all();
         // Validate the username input
         // Validate the username input

         // Check if messages exist
         if ($messages->isEmpty()) {
             return response()->json(['message' => 'No messages found.'], 404);
         }

         // Return the view with all messages
         return view('messages.index', compact('messages'));
     }
     public function create()
{
    return view('messages.create'); // Ensure you have a Blade file at resources/views/messages/create.blade.php
}




    }
