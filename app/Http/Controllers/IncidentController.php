<?php

namespace App\Http\Controllers;

use App\Models\Incident;
use Illuminate\Http\Request;

class IncidentController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->query('status') === 'pending' ? 'pending' : 'all';
        $search = trim((string) $request->query('search', ''));

        $incidents = Incident::query()
            ->when($filter === 'pending', fn ($q) => $q->where('status', 'Pending'))
            ->when($search !== '', fn ($q) => $q->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%")
                  ->orWhere('reporter_name', 'like', "%{$search}%");
            }))
            ->orderByDesc('reported_at')
            ->get();

        return view('incidents.index', [
            'incidents' => $incidents,
            'filter'    => $filter,
            'search'    => $search,
            'counts'    => [
                'all'     => Incident::count(),
                'pending' => Incident::where('status', 'Pending')->count(),
            ],
        ]);
    }

    public function resolve(Request $request, Incident $incident)
    {
        if (! $incident->isResolved()) {
            $incident->update(['status' => 'Resolved', 'resolved_at' => now()]);
        }

        if ($request->expectsJson()) {
            return response()->json(['status' => $incident->status]);
        }

        return back()->with('success', 'Incident marked as resolved.');
    }
}