<?php

namespace App\Http\Controllers;

use App\Models\Advisory;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdvisoryController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'type'    => ['required', Rule::in(Advisory::TYPES)],
            'title'   => ['required', 'string', 'max:120'],
            'message' => ['required', 'string', 'max:500'],
            'level'   => ['required', Rule::in(array_keys(Advisory::LEVELS))],
            'ends_at' => ['nullable', 'date', 'after:now'],
        ]);

        Advisory::create($data + ['starts_at' => now()]);

        return redirect()->route('dashboard')->with('success', 'Advisory posted.');
    }

    public function destroy(Advisory $advisory)
    {
        $advisory->delete();

        return redirect()->route('dashboard')->with('success', 'Advisory removed.');
    }
}
