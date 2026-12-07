@extends('layouts.app')

@section('title', $zone->name)
@section('page_title', 'Barangay Map')

@section('header_actions')
    <a href="{{ route('map.index') }}" class="btn btn-bl btn-bl-blue"><i class="bi bi-arrow-left" aria-hidden="true"></i> Back</a>
@endsection

@php
    $risk  = strtolower($zone->risk_level);
    $title = ['high' => 'Critical High-Risk Hazard Area', 'moderate' => 'Moderate-Risk Hazard Area', 'low' => 'Low-Risk Area'][$risk];
    $icon  = $risk === 'low' ? 'bi-shield-check' : 'bi-exclamation-triangle-fill';
@endphp

@section('content')
    <section class="risk-indicator {{ $risk }}" aria-labelledby="zone-title">
        <div class="risk-indicator-label">Official Risk Assessment Indicator</div>
        <h2 class="risk-indicator-title" id="zone-title"><i class="bi {{ $icon }}" aria-hidden="true"></i> {{ $title }}</h2>
        <p><strong>{{ $zone->name }} · {{ $zone->purok }}.</strong> Hazard details: {{ $zone->hazard_details }}</p>
    </section>

    <div class="section-head mt-4">
        <h2 class="section-title">Households in this area ({{ $households->count() }})</h2>
    </div>

    <div class="row g-4">
        @forelse ($households as $h)
            <div class="col-md-6 col-xl-4">
                <article class="household-card">
                    <h3>{{ $h->family_name }} Household</h3>
                    <p><strong>Full Address:</strong> {{ $h->household_no }}, {{ $h->purok }}, {{ $h->street_address }}</p>
                    <p><strong>Members:</strong> {{ $h->residents_count }} {{ \Illuminate\Support\Str::plural('resident', $h->residents_count) }}</p>
                    <button type="button" class="btn btn-bl btn-bl-orange" data-household-url="{{ route('households.show', $h) }}">View Household</button>
                </article>
            </div>
        @empty
            <div class="col-12"><div class="panel text-center text-muted">No households are registered in this area yet.</div></div>
        @endforelse
    </div>

    @include('partials.household-modal')
@endsection

@push('scripts')
<script src="{{ asset('js/household-modal.js') }}"></script>
@endpush