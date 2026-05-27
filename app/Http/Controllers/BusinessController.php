<?php

namespace App\Http\Controllers;

use App\Domains\Business\Models\Business;
use Illuminate\Http\Request;

class BusinessController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255'
        ]);

        $business = Business::create($validated);

        return response()->json($business, 201);
    }
}