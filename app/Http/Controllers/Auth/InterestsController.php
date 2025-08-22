<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\WellnessInterest;

class InterestsController extends Controller
{
    public function index()
    {
        return response()->json(['data' => WellnessInterest::orderBy('name')->get(['id','name'])]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'interest_ids' => ['required','array'],
            'interest_ids.*' => ['integer','exists:wellness_interests,id']
        ]);
        $request->user()->wellnessInterests()->sync($data['interest_ids']);
        return response()->json(['message' => 'Saved'], 200);
    }
}
