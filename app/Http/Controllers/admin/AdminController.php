<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin;  // Add the Admin model to query the 'admin_info' table
use App\Models\Register;
use App\Models\application1;
class AdminController extends Controller
{
    // Show the login form
    public function showLoginForm()
    {
        return view('admin.login');
    }

    // Handle the login logic
    public function login(Request $request)
    {
        // Validate the input fields
        $request->validate([
            'username' => 'required|string',  // Validate username as a string
            'password' => 'required|string',  // Validate password as a string
        ]);

        // Check if the admin exists in the 'admin_info' table
        $admin = Admin::where('username', $request->username)->first();

        if ($admin && $admin->password === $request->password) {
            // If the admin exists and the password matches, authenticate the user
            Auth::loginUsingId($admin->id); // Log the user in

            // Redirect to the intended route (e.g., admin pets dashboard)
            return redirect()->intended('/admin/pets');
        }

        // If authentication fails, return back with an error message
        return back()->withErrors(['username' => 'Invalid credentials']);
    }






    // List all users (admin dashboard)
    public function listUsers()
    {
        $users = Register::all(); // Get all users from the 'registers' table
        return view('admin.users.index1', compact('users')); // Changed to index1
    }

    // Show a single user's details
    public function showUser($id)
    {
        $user = Register::find($id); // Find the user by ID

        if (!$user) {
            return redirect()->route('admin.users.index1')->with('error', 'User not found'); // Changed to index1
        }

        return view('admin.users.show1', compact('user')); // Changed to show1
    }

    // Delete a user
    public function deleteUser($id)
    {
        $user = Register::find($id);

        if (!$user) {
            return redirect()->route('admin.users.index1')->with('error', 'User not found'); // Changed to index1
        }

        $user->delete(); // Delete the user from the database
        return redirect()->route('admin.users.index1')->with('success', 'User deleted successfully'); // Changed to index1
    }

    





    public function showApplications()
    {
    $applications = application1::all();
    return view('admin.applications', compact('applications'));
    }

// AdminController.php

    public function updateStatus(Request $request, $userid)
    {
        // Find the application by userid
        $application = application1::where('userid', $userid)->firstOrFail();

        // Update the status
        $application->status = $request->status;
        $application->save();

        // Set the notification session data for user page
        session()->flash('notificationType', 'error'); // or 'success', or 'info'
        session()->flash('notificationMessage', 'The status has been updated successfully!');

        // Return back to admin page (or wherever you want the admin to stay)
        return redirect()->route('admin.applications');
    }




    public function showNotifications()
    {
        return view('admin.notifications');
    }



}
