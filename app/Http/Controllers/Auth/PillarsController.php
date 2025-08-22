<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\WellbeingPillar;

class PillarsController extends Controller
{
    public function index()
    {
        return response()->json(['data' => WellbeingPillar::orderBy('name')->get(['id','name'])]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'pillar_ids' => ['required','array','size:3'],
            'pillar_ids.*' => ['integer','exists:wellbeing_pillars,id']
        ]);
        $request->user()->wellbeingPillars()->sync($data['pillar_ids']);
        $request->user()->update(['registration_complete' => true]);
        return response()->json(['message' => 'Saved & registration complete'], 200);
    }
}
