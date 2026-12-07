@extends('layouts.app')

@section('title', 'My Account')
@section('page_title', 'My Account')

@php
    $initials = strtoupper(collect(preg_split('/\s+/', trim($user->name)))->map(fn ($p) => mb_substr($p, 0, 1))->take(2)->implode(''));
    $household = $resident?->household;
@endphp

@section('content')
    <div class="row g-4">
        <div class="col-lg-4">
            <section class="panel text-center" aria-label="Account summary">
                <div class="avatar avatar-xl avatar-navy mx-auto" aria-hidden="true">{{ $initials }}</div>
                <h2 class="fs-4 mt-3 mb-1">{{ $user->name }}</h2>
                <p class="text-muted mb-2">{{ $user->email }}</p>
                <span class="role-badge"><i class="bi bi-person-check" aria-hidden="true"></i> Registered Resident</span>
                <p class="source-note mb-0">Account created {{ $user->created_at->format('F j, Y') }}</p>
            </section>
        </div>

        <div class="col-lg-8 d-flex flex-column gap-4">
            <div class="note-box" role="note">
                <i class="bi bi-info-circle" aria-hidden="true"></i>
                Your personal and household details were registered in person at the barangay hall. To correct any of them, please visit the barangay office.
            </div>

            @if ($resident)
                <section class="panel" aria-labelledby="personal-heading">
                    <h2 class="section-title mb-3" id="personal-heading">Personal Information</h2>
                    <dl class="info-grid">
                        <div><dt>Full name</dt><dd>{{ $resident->full_name }}</dd></div>
                        <div><dt>Age</dt><dd>{{ $resident->age }}</dd></div>
                        <div><dt>Gender</dt><dd>{{ $resident->gender ?? '—' }}</dd></div>
                        <div><dt>Occupation</dt><dd>{{ $resident->occupation ?? '—' }}</dd></div>
                        <div><dt>Special vulnerability</dt><dd>{{ $resident->special_vulnerability }}</dd></div>
                    </dl>
                </section>

                <section class="panel" aria-labelledby="household-heading">
                    <h2 class="section-title mb-3" id="household-heading">My Household</h2>
                    <dl class="info-grid">
                        <div><dt>Household</dt><dd>{{ $household->family_name }}</dd></div>
                        <div><dt>Household no.</dt><dd>{{ $household->household_no }}</dd></div>
                        <div><dt>Purok</dt><dd>{{ $household->purok }}</dd></div>
                        <div><dt>Street address</dt><dd>{{ $household->street_address }}</dd></div>
                        <div><dt>Primary contact</dt><dd>{{ $household->contact_number }}</dd></div>
                        <div><dt>Hazard risk level</dt><dd><span class="risk-pill risk-pill-{{ strtolower($household->risk_level) }}">{{ $household->risk_level }} risk</span></dd></div>
                    </dl>

                    <h3 class="fs-6 fw-bold mt-4 mb-2">Household members ({{ $household->residents->count() }})</h3>
                    <div class="table-wrap">
                        <div class="table-responsive">
                            <table class="table bl-table">
                                <thead><tr><th scope="col">Name</th><th scope="col">Age</th><th scope="col">Special Vulnerability</th></tr></thead>
                                <tbody>
                                    @foreach ($household->residents as $m)
                                        <tr>
                                            <td class="cell-strong">{{ $m->full_name }}</td>
                                            <td>{{ $m->age }}</td>
                                            <td>{{ $m->special_vulnerability }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>
            @else
                <div class="panel text-center text-muted">No resident record is linked to this account yet. Please visit the barangay office.</div>
            @endif

            <section class="panel" aria-labelledby="password-heading">
                <h2 class="section-title mb-3" id="password-heading">Change Password</h2>
                <form method="POST" action="{{ route('portal.profile.password') }}" class="row g-3" style="max-width: 560px">
                    @csrf
                    @method('PUT')

                    <div class="col-12">
                        <label class="form-label" for="current_password">Current password</label>
                        <input id="current_password" name="current_password" type="password" class="form-control @error('current_password') is-invalid @enderror" autocomplete="current-password" required>
                        @error('current_password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="password">New password</label>
                        <input id="password" name="password" type="password" class="form-control @error('password') is-invalid @enderror" autocomplete="new-password" minlength="8" required>
                        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="password_confirmation">Confirm new password</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" class="form-control" autocomplete="new-password" minlength="8" required>
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-bl btn-bl-blue">Update password</button>
                    </div>
                </form>
            </section>
        </div>
    </div>
@endsection