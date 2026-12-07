@extends('layouts.app')

@section('title', 'Residents & Households')
@section('page_title', 'Residents & Households Directory')

@section('header_actions')
    <button type="button" class="btn btn-bl btn-bl-blue" data-bs-toggle="modal" data-bs-target="#registerHouseholdModal">
        <i class="bi bi-plus-lg" aria-hidden="true"></i> Register
    </button>
@endsection

@php
    $isCitizens = $view === 'citizens';
    $panelTitle = $isCitizens ? 'Registered Citizens' : ($risk === 'High' ? 'High-Risk Households' : 'Household Register');
@endphp

@section('content')
    <div class="row g-3">
        <div class="col-md-4">
            <a href="{{ route('directory.index', ['view' => 'citizens']) }}" class="stat-card stat-peach {{ $isCitizens ? 'is-active' : '' }}" @if($isCitizens) aria-current="true" @endif>
                <span class="stat-value">{{ number_format($stats['residents']) }}</span>
                <span class="stat-label">Registered Residents</span>
            </a>
        </div>
        <div class="col-md-4">
            <a href="{{ route('directory.index') }}" class="stat-card {{ (! $isCitizens && ! $risk) ? 'is-active' : '' }}" @if(! $isCitizens && ! $risk) aria-current="true" @endif>
                <span class="stat-value">{{ number_format($stats['households']) }}</span>
                <span class="stat-label">Households</span>
            </a>
        </div>
        <div class="col-md-4">
            <a href="{{ route('directory.index', ['view' => 'households', 'risk' => 'High']) }}" class="stat-card stat-high {{ (! $isCitizens && $risk === 'High') ? 'is-active' : '' }}" @if(! $isCitizens && $risk === 'High') aria-current="true" @endif>
                <span class="stat-value">{{ number_format($stats['high_risk']) }}</span>
                <span class="stat-label">High-risk Households</span>
            </a>
        </div>
    </div>

    <section class="panel mt-4" aria-labelledby="panel-title">
        <h2 class="section-title mb-3" id="panel-title">{{ $panelTitle }}</h2>

        <form method="GET" action="{{ route('directory.index') }}" class="toolbar" role="search">
            <input type="hidden" name="view" value="{{ $view }}">
            @if ($risk) <input type="hidden" name="risk" value="{{ $risk }}"> @endif
            <label for="search" class="visually-hidden">Search</label>
            <input id="search" type="search" name="search" class="form-control search" placeholder="{{ $isCitizens ? 'Search by name, household or purok' : 'Search by household, purok or contact' }}" value="{{ $search }}">
            <button type="submit" class="btn btn-bl btn-bl-blue">Search</button>
            @if ($search !== '')
                <a href="{{ route('directory.index', array_filter(['view' => $view, 'risk' => $risk])) }}" class="btn btn-bl btn-bl-outline">Clear</a>
            @endif
        </form>

        <div class="table-wrap">
            <div class="table-responsive">
                @if ($isCitizens)
                    <table class="table bl-table">
                        <thead>
                            <tr><th scope="col">Name</th><th scope="col">Age</th><th scope="col">Address</th><th scope="col">Household</th><th scope="col">Gender</th><th scope="col">Special Vulnerability</th></tr>
                        </thead>
                        <tbody>
                            @forelse ($rows as $r)
                                <tr>
                                    <td class="cell-strong">{{ $r->full_name }}</td>
                                    <td>{{ $r->age }}</td>
                                    <td>{{ $r->household->purok }}</td>
                                    <td>{{ $r->household->family_name }}</td>
                                    <td>{{ $r->gender ?? '—' }}</td>
                                    <td>{{ $r->special_vulnerability }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="empty-row">No residents found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                @else
                    <table class="table bl-table">
                        <thead>
                            <tr>
                                <th scope="col">Household</th><th scope="col">Address</th><th scope="col">Members</th>
                                <th scope="col">Risk Level</th><th scope="col">Primary Contact</th>
                                <th scope="col"><span class="visually-hidden">Actions</span></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($rows as $h)
                                <tr class="row-clickable" data-household-url="{{ route('households.show', $h) }}" title="Click to view this household's record">
                                    <td class="cell-strong"><button type="button" class="link-button">{{ $h->family_name }}</button></td>
                                    <td>{{ $h->purok }}</td>
                                    <td>{{ $h->residents_count }} {{ \Illuminate\Support\Str::plural('resident', $h->residents_count) }}</td>
                                    <td><span class="risk-text risk-text-{{ strtolower($h->risk_level) }}">{{ $h->risk_level }}</span></td>
                                    <td>{{ $h->contact_number }}</td>
                                    <td class="cell-actions">
                                        <button type="button" class="btn btn-bl btn-bl-outline btn-sm row-action"
                                                data-edit-url="{{ route('households.edit', $h) }}" data-household-id="{{ $h->id }}"
                                                aria-label="Edit {{ $h->family_name }} household"><i class="bi bi-pencil" aria-hidden="true"></i> Edit</button>
                                        <button type="button" class="btn btn-bl btn-bl-danger-soft btn-sm row-action"
                                                data-bs-toggle="modal" data-bs-target="#deleteHouseholdModal"
                                                data-delete-url="{{ route('households.destroy', $h) }}" data-name="{{ $h->family_name }}" data-members="{{ $h->residents_count }}"
                                                aria-label="Delete {{ $h->family_name }} household"><i class="bi bi-trash" aria-hidden="true"></i> Delete</button>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="empty-row">No households found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                @endif
            </div>
        </div>

        @if ($rows->hasPages())
            <nav class="mt-3 d-flex justify-content-between align-items-center flex-wrap gap-2" aria-label="Pagination">
                <small class="text-muted">Showing {{ $rows->firstItem() }}–{{ $rows->lastItem() }} of {{ $rows->total() }}</small>
                {{ $rows->links('pagination::bootstrap-5') }}
            </nav>
        @endif
    </section>

    @include('directory._register_modal')
    @include('directory._manage_modals')
    @include('partials.household-modal')
@endsection

@push('scripts')
<script src="{{ asset('js/household-modal.js') }}"></script>
<script>
    (function () {
        const roster = document.getElementById('roster');
        const tpl = document.getElementById('member-template');
        let next = roster.querySelectorAll('.member-row').length;

        document.getElementById('add-member').addEventListener('click', function () {
            roster.insertAdjacentHTML('beforeend', tpl.innerHTML.split('__INDEX__').join(String(next++)));
            roster.scrollTop = roster.scrollHeight;
            const rows = roster.querySelectorAll('.member-row');
            rows[rows.length - 1].querySelector('input:not([type=hidden])').focus();
        });

        roster.addEventListener('click', function (e) {
            const btn = e.target.closest('.btn-remove-member');
            if (!btn) { return; }
            if (roster.querySelectorAll('.member-row').length > 1) {
                btn.closest('.member-row').remove();
            }
        });
    })();
</script>
@if ($errors->any() && old('_form') === 'register-household')
    <script>new bootstrap.Modal(document.getElementById('registerHouseholdModal')).show();</script>
@endif
@endpush