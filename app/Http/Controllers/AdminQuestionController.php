<?php


namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;

class AdminQuestionController extends Controller
{
    // Display unanswered questions
    public function index()
    {
        // Fetch all questions where admin_msg is NULL (unanswered questions)
        $messages = Message::whereNull('admin_msg')->get();

        return view('admin.messages.index', compact('messages'));
    }

    // Save admin's reply
    public function reply(Request $request, $userid)
    {
        $request->validate([
            'admin_msg' => 'required|string|max:255',
        ]);

        // Update the message with the admin's reply
        $message = Message::where('userid', $userid)->first();

        if ($message) {
            $message->update([
                'admin_msg' => $request->admin_msg,
                'admin_id' => auth()->id(), // Assuming the admin is authenticated
            ]);
        }

        return redirect()->route('admin.messages.index')->with('success', 'Reply sent successfully!');
    }
}