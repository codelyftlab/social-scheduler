<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class PostController extends Controller
{
    public function create()
    {
        return Inertia::render('Posts/Create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'content' => ['required', 'string', 'max:2200'], // Instagram's caption limit
            'media' => ['required', 'image', 'max:8192'], // 8MB max
            'scheduled_at' => ['required', 'date', 'after:now'],
        ]);

        $path = $request->file('media')->store('posts', 'public');

        $request->user()->posts()->create([
            'content' => $validated['content'],
            'media_path' => $path,
            'scheduled_at' => $validated['scheduled_at'],
        ]);

        return redirect()->route('dashboard')->with('success', 'Post scheduled!');
    }
}
