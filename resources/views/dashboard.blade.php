@extends('layouts.app')

@section('title', 'Overview')
@section('page_title', 'Overview')

@section('content')
    <section class="welcome-banner" aria-label="Welcome">
        <h2>Welcome, {{ auth()->user()->name }}</h2>
    </section>

    <div class="row g-3 mt-1">
        <div class="col-md-4">
            <div class="stat-card stat-peach">
                <i class="bi bi-people stat-icon" aria-hidden="true"></i>
                <span class="stat-value">{{ number_format($residents) }}</span>
                <span class="stat-label">Registered Residents</span>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <i class="bi bi-house-door stat-icon" aria-hidden="true"></i>
                <span class="stat-value">{{ number_format($households) }}</span>
                <span class="stat-label">Households</span>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <i class="bi bi-exclamation-diamond stat-icon" aria-hidden="true"></i>
                <span class="stat-value">{{ number_format($incidents) }}</span>
                <span class="stat-label">Reported Incidents Today</span>
            </div>
        </div>
    </div>

    <section class="mt-4" aria-labelledby="advisory-heading">
        <div class="section-head">
            <h2 class="section-title" id="advisory-heading">Weather &amp; Hazard Advisories</h2>
           
        </div>

        @forelse ($alerts as $a)
            @php
                $icons = ['info' => 'bi-info-circle', 'warning' => 'bi-exclamation-triangle', 'danger' => 'bi-exclamation-octagon'];
            @endphp
            <div class="advisory advisory-{{ $a['level'] }}" role="alert">
                <i class="bi {{ $icons[$a['level']] ?? 'bi-info-circle' }} advisory-icon" aria-hidden="true"></i>
                <div class="flex-grow-1">
                    <div class="advisory-type">{{ $a['type'] }}</div>
                    <div class="advisory-title">{{ $a['title'] }}</div>
                    <p class="advisory-text">{{ $a['message'] }}</p>
                </div>
                @if ($a['window'])
                    <div class="advisory-meta">{{ $a['window'] }}</div>
                @endif
                @if ($a['id'])
                    <form method="POST" action="{{ route('advisories.destroy', $a['id']) }}" onsubmit="return confirm('Remove this advisory?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-close" aria-label="Remove advisory: {{ $a['title'] }}"></button>
                    </form>
                @endif
            </div>
        @empty
            <div class="panel text-center text-muted">No active advisories.</div>
        @endforelse
    </section>

    <section class="mt-4" aria-label="Weather">
        @if ($weather)
            <div class="row g-4">
                <div class="col-xl-5">
                    <div class="weather-card">
                        <div class="d-flex justify-content-between align-items-baseline gap-2 flex-wrap">
                            <h3>Today in {{ $weather['location'] }}</h3>
                            <span class="weather-date">{{ $weather['date_label'] }}</span>
                        </div>

                        <div class="d-flex justify-content-between align-items-center gap-3 mt-3">
                            <div>
                                <div class="weather-temp">{{ $weather['temp'] }}°<small>C</small></div>
                                <div class="fs-5 fw-semibold mt-2">{{ $weather['condition'] }}</div>
                                <div class="weather-sub">Feels like {{ $weather['feels_like'] }}° · High {{ $weather['high'] }}° / Low {{ $weather['low'] }}°</div>
                            </div>
                            <div class="weather-icon-disc" aria-hidden="true"><i class="bi {{ $weather['icon'] }}"></i></div>
                        </div>

                        <div class="weather-facts">
                            <div>
                                <div class="weather-fact-label"><i class="bi bi-wind" aria-hidden="true"></i> Wind</div>
                                <div class="weather-fact-value">{{ $weather['wind'] }}</div>
                            </div>
                            <div>
                                <div class="weather-fact-label"><i class="bi bi-droplet" aria-hidden="true"></i> Humidity</div>
                                <div class="weather-fact-value">{{ $weather['humidity'] }}%</div>
                            </div>
                            <div>
                                <div class="weather-fact-label"><i class="bi bi-umbrella" aria-hidden="true"></i> Rain chance</div>
                                <div class="weather-fact-value">{{ $weather['rain_chance'] }}%</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-7">
                    <div class="weather-card">
                        <h3>Hourly outlook</h3>
                        <div class="hour-strip">
                            @foreach ($weather['hours'] as $h)
                                <div class="hour-cell {{ $h['alert'] ? 'is-alert' : '' }}">
                                    <div>{{ $h['label'] }}</div>
                                    <i class="bi {{ $h['icon'] }}" aria-hidden="true"></i>
                                    <div class="hour-temp">{{ $h['temp'] }}°</div>
                                    <div class="hour-rain">{{ $h['rain'] }}% rain</div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            <p class="source-note">Live weather from Open-Meteo · last updated {{ $weather['updated'] }}</p>
        @else
            <div class="panel text-center text-muted">Live weather is temporarily unavailable. It will refresh automatically.</div>
        @endif
    </section>

    {{-- Post advisory modal --}}
    <div class="modal fade" id="advisoryModal" tabindex="-1" aria-labelledby="advisoryModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form class="modal-content" method="POST" action="{{ route('advisories.store') }}">
                @csrf
                <div class="modal-header bl-modal-header">
                    <h2 class="modal-title" id="advisoryModalLabel">Post Advisory</h2>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    @if ($errors->any())
                        <div class="alert alert-danger py-2">
                            <ul class="mb-0 ps-3">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                        </div>
                    @endif
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <label class="form-label" for="adv-type">Type</label>
                            <select id="adv-type" name="type" class="form-select" required>
                                @foreach (\App\Models\Advisory::TYPES as $t)
                                    <option value="{{ $t }}" @selected(old('type') === $t)>{{ $t }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label" for="adv-level">Severity</label>
                            <select id="adv-level" name="level" class="form-select" required>
                                @foreach (\App\Models\Advisory::LEVELS as $value => $label)
                                    <option value="{{ $value }}" @selected(old('level', 'warning') === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="adv-title">Title</label>
                            <input id="adv-title" name="title" type="text" class="form-control" maxlength="120" value="{{ old('title') }}" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="adv-message">Message</label>
                            <textarea id="adv-message" name="message" rows="3" class="form-control" maxlength="500" required>{{ old('message') }}</textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="adv-ends">Valid until <span class="text-muted fw-normal">(optional)</span></label>
                            <input id="adv-ends" name="ends_at" type="datetime-local" class="form-control" value="{{ old('ends_at') }}">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-bl btn-bl-outline" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-bl btn-bl-blue">Post advisory</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    @if ($errors->any())
        <script>new bootstrap.Modal(document.getElementById('advisoryModal')).show();</script>
    @endif
@endpush
