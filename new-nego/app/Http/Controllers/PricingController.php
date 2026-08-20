<?php

namespace App\Http\Controllers;

use App\Support\MockData;

class PricingController extends Controller
{
    public function index()
    {
        return view('pricing.index', [
            'plans' => MockData::plans(),
        ]);
    }
}
