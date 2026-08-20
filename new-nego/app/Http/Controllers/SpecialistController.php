<?php

namespace App\Http\Controllers;

use App\Support\MockData;

class SpecialistController extends Controller
{
    public function index()
    {
        return view('specialists.index', [
            'specialists' => MockData::specialists(),
        ]);
    }
}
