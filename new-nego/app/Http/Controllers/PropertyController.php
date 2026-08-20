<?php

namespace App\Http\Controllers;

use App\Support\MockData;

class PropertyController extends Controller
{
    public function show()
    {
        return view('property.show', [
            'property' => MockData::property(),
        ]);
    }
}
