@extends('layouts.app')

@section('title', 'Incidents Log')
@section('page_title', 'Digital Disaster Incident Reporting')

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <form method="GET" action="{{ route('incidents.index') }}" class="toolbar m-0 flex-grow-1" style="max-width: 560px" role="search">
            @if ($filter === 'pending') <input type="hidden" name="status" value="pending"> @endif
            <label for="search" class="visually-hidden">Search reports</label>
            <input id="search" type="search" name="search" class="form-control search" placeholder="Search report, location or reporter" value="{{ $search }}">
            <button type="submit" class="btn btn-bl btn-bl-blue">Search</button>
        </form>

        <div class="filter-group" role="group" aria-label="Filter reports">
            <a href="{{ route('incidents.index', array_filter(['search' => $search])) }}" class="filter-btn {{ $filter === 'all' ? 'is-active' : '' }}" @if($filter === 'all') aria-current="true" @endif>
                All <span class="count">{{ $counts['all'] }}</span>
            </a>
            <a href="{{ route('incidents.index', array_filter(['status' => 'pending', 'search' => $search])) }}" class="filter-btn {{ $filter === 'pending' ? 'is-active' : '' }}" @if($filter === 'pending') aria-current="true" @endif>
                Pending <span class="count" id="pending-count">{{ $counts['pending'] }}</span>
            </a>
        </div>
    </div>

    @forelse ($incidents as $i)
        @php
            $hasImage = $i->image_path && file_exists(public_path($i->image_path));
            $resolved = $i->isResolved();
        @endphp
        <article class="incident-card {{ $resolved ? 'is-resolved' : 'is-pending' }}" id="incident-{{ $i->id }}">
            <div class="incident-main">
                <div class="d-flex align-items-center gap-3 flex-wrap">
                    <h2 class="incident-title">{{ $i->title }}</h2>
                    @if ($hasImage)
                        <button type="button" class="btn-view-image" data-bs-toggle="modal" data-bs-target="#imageModal"
                                data-src="{{ asset($i->image_path) }}" data-title="{{ $i->title }}">View Image</button>
                    @endif
                </div>
                <p class="incident-location"><i class="bi bi-geo-alt" aria-hidden="true"></i> {{ $i->location }}</p>
                <p class="incident-meta">
                    <i class="bi bi-person" aria-hidden="true"></i>
                    Reported by {{ $i->reporter_name ?? 'Anonymous' }} · {{ $i->reported_at->diffForHumans(['short' => true]) }}
                </p>
            </div>

            @if ($resolved)
                <span class="status-pill status-resolved">Resolved</span>
            @else
                <button type="button" class="status-pill status-pending" data-bs-toggle="modal" data-bs-target="#confirmModal"
                        data-action="{{ route('incidents.resolve', $i) }}" data-title="{{ $i->title }}" data-card="incident-{{ $i->id }}"
                        aria-label="Mark as resolved: {{ $i->title }}">Pending</button>
            @endif
        </article>
    @empty
        <div class="panel text-center text-muted">No reports found.</div>
    @endforelse

    {{-- Image viewer --}}
    <div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header bl-modal-header">
                    <h2 class="modal-title fs-5" id="imageModalLabel">Incident photo</h2>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-0 bg-dark">
                    <img id="imageModalImg" src="" alt="" class="img-fluid d-block mx-auto" style="max-height: 70vh">
                </div>
            </div>
        </div>
    </div>

    {{-- Resolve confirmation --}}
    <div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form class="modal-content" id="confirmForm" method="POST" action="">
                @csrf
                <div class="modal-header bl-modal-header">
                    <h2 class="modal-title fs-5" id="confirmModalLabel">Confirm resolution</h2>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-2">Is this report really resolved?</p>
                    <p class="fw-semibold mb-2" id="confirmTitle"></p>
                    <p class="text-muted small mb-0">It will be marked <strong>Resolved</strong> and kept in the history log.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-bl btn-bl-outline" data-bs-dismiss="modal">Not yet</button>
                    <button type="submit" class="btn btn-bl btn-bl-green">Yes, it's resolved</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        // Image viewer
        const imageModal = document.getElementById('imageModal');
        const img = document.getElementById('imageModalImg');
        imageModal.addEventListener('show.bs.modal', function (e) {
            const b = e.relatedTarget;
            img.src = b.dataset.src;
            img.alt = 'Photo for report: ' + b.dataset.title;
            document.getElementById('imageModalLabel').textContent = b.dataset.title;
        });
        imageModal.addEventListener('hidden.bs.modal', function () { img.src = ''; });

        // Resolve confirmation
        const confirmEl = document.getElementById('confirmModal');
        const form = document.getElementById('confirmForm');
        let cardId = null;

        confirmEl.addEventListener('show.bs.modal', function (e) {
            const b = e.relatedTarget;
            form.action = b.dataset.action;
            cardId = b.dataset.card;
            document.getElementById('confirmTitle').textContent = b.dataset.title;
        });

        form.addEventListener('submit', async function (e) {
            e.preventDefault();
            const submit = form.querySelector('[type=submit]');
            submit.disabled = true;
            try {
                const res = await fetch(form.action, {
                    method: 'POST',
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                    body: new FormData(form)
                });
                if (!res.ok) { throw new Error('failed'); }

                const card = document.getElementById(cardId);
                const done = document.createElement('span');
                done.className = 'status-pill status-resolved';
                done.textContent = 'Resolved';
                card.querySelector('.status-pill').replaceWith(done);
                card.classList.replace('is-pending', 'is-resolved');

                const count = document.getElementById('pending-count');
                count.textContent = Math.max(0, parseInt(count.textContent, 10) - 1);

                bootstrap.Modal.getInstance(confirmEl).hide();
            } catch (err) {
                form.submit(); // fall back to a normal page submit
            } finally {
                submit.disabled = false;
            }
        });
    })();
</script>
@endpush