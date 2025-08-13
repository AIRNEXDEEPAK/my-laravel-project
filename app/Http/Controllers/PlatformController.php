<?php

namespace App\Http\Controllers;

use App\Models\Platform;
use Illuminate\Http\Request;

class PlatformController extends Controller
{
    public function index()
    {
        $platforms = Platform::orderBy('id', 'desc')->get();
        return view('platforms', compact('platforms'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:255|unique:platforms,code',
        ]);

        Platform::create([
            'name' => $request->name,
            'code' => strtolower($request->code),
        ]);

        return redirect()->route('platforms.index')->with('success', 'Platform added successfully.');
    }
  
}
