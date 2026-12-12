<?php

namespace App\Http\Controllers;

use App\Models\Frame;

class LandingController extends Controller
{
    public function index()
    {
        $popularFrames = Frame::with('slots')
            ->where('is_active', true)
            ->take(3)
            ->get();

        $totalFrames = Frame::where('is_active', true)->count();

        return view('welcome', compact('popularFrames', 'totalFrames'));
    }
}