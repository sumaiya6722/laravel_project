<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdoptionController extends Controller
{
    public function showSuccessPage()
    {
        return view('adoption-success');
    }
}
