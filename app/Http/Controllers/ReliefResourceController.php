<?php

namespace App\Http\Controllers;

use App\Models\ReliefResource;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ReliefResourceController extends Controller
{
    public function index(Request $request)
    {
        $resources = ReliefResource::query()
            ->when($request->filled('search'), fn ($q) => $q->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('location', 'like', '%' . $request->search . '%');
            }))
            ->when($request->filled('category'), fn ($q) => $q->where('category', $request->category))
            ->orderBy('category')->orderBy('name')
            ->get();

        return view('resources.index', [
            'resources'  => $resources,
            'categories' => ReliefResource::CATEGORIES,
        ]);
    }

    public function create()
    {
        return view('resources.form', ['categories' => ReliefResource::CATEGORIES]);
    }

    public function store(Request $request)
    {
        ReliefResource::create($this->validated($request));

        return redirect()->route('resources.index')->with('success', 'Resource added.');
    }

    public function edit(ReliefResource $resource)
    {
        return view('resources.form', [
            'resource'   => $resource,
            'categories' => ReliefResource::CATEGORIES,
        ]);
    }

    public function update(Request $request, ReliefResource $resource)
    {
        $resource->update($this->validated($request));

        return redirect()->route('resources.index')->with('success', 'Resource updated.');
    }

    public function destroy(ReliefResource $resource)
    {
        $resource->delete();

        return redirect()->route('resources.index')->with('success', 'Resource deleted.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name'       => ['required', 'string', 'max:255'],
            'location'   => ['required', 'string', 'max:255'],
            'category'   => ['required', Rule::in(ReliefResource::CATEGORIES)],
            'unit'       => ['required', 'string', 'max:30'],
            'total'      => ['required', 'integer', 'min:0'],
            'available'  => ['required', 'integer', 'min:0', 'lte:total'],
            'date_added' => ['required', 'date'],
        ]);
    }
}
