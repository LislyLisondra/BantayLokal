@extends('layouts.app')

@section('title', 'Resources')
@section('page_title', 'Relief Resources')

@section('header_actions')
    <a href="{{ route('resources.create') }}" class="btn btn-bl btn-bl-blue"><i class="bi bi-plus-lg" aria-hidden="true"></i> Add Resource</a>
@endsection

@section('content')
    <form method="GET" action="{{ route('resources.index') }}" class="toolbar" role="search">
        <label for="search" class="visually-hidden">Search resources</label>
        <input id="search" type="search" name="search" class="form-control search" placeholder="Search by item or location" value="{{ request('search') }}">
        <label for="category" class="visually-hidden">Category</label>
        <select id="category" name="category" class="form-select" style="max-width: 240px">
            <option value="">All categories</option>
            @foreach ($categories as $c)
                <option value="{{ $c }}" @selected(request('category') === $c)>{{ $c }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-bl btn-bl-blue">Filter</button>
        @if (request()->hasAny(['search', 'category']))
            <a href="{{ route('resources.index') }}" class="btn btn-bl btn-bl-outline">Clear</a>
        @endif
    </form>

    <div class="row g-4">
        @forelse ($resources as $r)
            @php $pct = $r->total > 0 ? round($r->available / $r->total * 100) : 0; @endphp
            <div class="col-md-6 col-xl-4">
                <article class="resource-card">
                    <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap">
                        <span class="badge-cat">{{ $r->category }}</span>
                        @if ($r->isLowStock()) <span class="badge-low">Low stock</span> @endif
                    </div>

                    <h2 class="resource-name">{{ $r->name }}</h2>
                    <p class="resource-location"><i class="bi bi-geo-alt" aria-hidden="true"></i> {{ $r->location }}</p>

                    <div class="progress" role="progressbar" aria-label="Available stock" aria-valuenow="{{ $pct }}" aria-valuemin="0" aria-valuemax="100">
                        <div class="progress-bar" style="width: {{ $pct }}%"></div>
                    </div>

                    <dl class="resource-meta">
                        <dt>Total</dt><dd>{{ number_format($r->total) }} {{ $r->unit }}</dd>
                        <dt>Available</dt><dd>{{ number_format($r->available) }} {{ $r->unit }}</dd>
                        <dt>Date added</dt><dd>{{ $r->date_added->format('m/d/y') }}</dd>
                    </dl>

                    <div class="resource-actions">
                        <a href="{{ route('resources.edit', $r) }}" class="btn btn-bl btn-bl-outline btn-sm">Edit</a>
                        <form method="POST" action="{{ route('resources.destroy', $r) }}" onsubmit="return confirm('Delete this resource?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-bl btn-bl-danger-soft btn-sm">Delete</button>
                        </form>
                    </div>
                </article>
            </div>
        @empty
            <div class="col-12"><div class="panel text-center text-muted">No resources found.</div></div>
        @endforelse
    </div>
@endsection
