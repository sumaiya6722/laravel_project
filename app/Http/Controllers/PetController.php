<?php

namespace App\Http\Controllers;

use App\Models\Pet;
use Illuminate\Http\Request;

class PetController extends Controller
{
    // Method to show all pets
    public function index()
    {
        $pets = Pet::all(); // Fetch all pets
        return view('showpet.index', compact('pets'));
    }

    // Search method to filter pets
    public function search(Request $request)
    {
        // Get search parameters
        $breed = $request->input('breed');
        $age = $request->input('age');
        $gender = $request->input('gender');

        // Build query
        $query = Pet::query();

        if (!empty($breed)) {
            $query->where('breed', 'like', '%' . $breed . '%');
        }

        if (!empty($age)) {
            $query->where('age', $age);
        }

        if (!empty($gender)) {
            $query->where('gender', $gender);
        }

        // Get filtered results
        $pets = $query->get();

        // Return the view with filtered pets
        return view('pets.index', compact('pets'));
    }
}
