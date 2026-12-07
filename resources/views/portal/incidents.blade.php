@extends('layouts.app')

@section('title', 'Incidents Log')
@section('page_title', 'Digital Disaster Incident Reporting')

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div class="hotline-banner">
            <i class="bi bi-telephone-fill" aria-hidden="true"></i>
            <span>Hotline:</span>
            @foreach (config('bantaylokal.hotlines', []) as $n)
                <a href="tel:+63{{ substr(preg_replace('/\D+/', '', $n), 1) }}">{{ $n }}</a>@if (! $loop->last)<span>/</span>@endif
            @endforeach
        </div>

        <button type="button" class="btn btn-bl btn-bl-blue" data-bs-toggle="modal" data-bs-target="#reportModal">
            <i class="bi bi-plus-lg" aria-hidden="true"></i> Submit Incident Report
        </button>
    </div>

    @forelse ($incidents as $i)
        @php
            $hasImage = $i->image_path && file_exists(public_path($i->image_path));
            $parts = preg_split('/\s+/', trim((string) $i->reporter_name));
            $reporter = count($parts) > 1 ? mb_substr($parts[0], 0, 1) . '. ' . end($parts) : ($i->reporter_name ?: 'Anonymous');
        @endphp
        <article class="incident-card is-pending">
            <div class="incident-main">
                <div class="d-flex align-items-center gap-3 flex-wrap">
                    <h2 class="incident-title">{{ $i->title }}</h2>
                    @if ($hasImage)
                        <button type="button" class="btn-view-image" data-bs-toggle="modal" data-bs-target="#imageModal"
                                data-src="{{ asset($i->image_path) }}" data-title="{{ $i->title }}">View Image</button>
                    @endif
                </div>
                <p class="incident-location"><i class="bi bi-geo-alt" aria-hidden="true"></i> {{ $i->location }}</p>
                <p class="incident-meta"><i class="bi bi-person" aria-hidden="true"></i> Reported by {{ $reporter }} · {{ $i->reported_at->diffForHumans(['short' => true]) }}</p>
            </div>
        </article>
    @empty
        <div class="panel text-center text-muted">No active reports right now.</div>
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

    {{-- Submit report --}}
    <div class="modal fade" id="reportModal" tabindex="-1" aria-labelledby="reportModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <form class="modal-content" method="POST" action="{{ route('portal.incidents.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-header bl-modal-header">
                    <h2 class="modal-title" id="reportModalLabel">Submit Digital Disaster Incident Report</h2>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    @if ($errors->any())
                        <div class="alert alert-danger" role="alert">Please fix the highlighted fields and try again.</div>
                    @endif

                    <div class="d-flex justify-content-end align-items-center gap-3 flex-wrap mb-3">
                        <span id="photoName" class="text-muted small"></span>
                        <input type="file" id="photo" name="photo" class="visually-hidden" accept="image/jpeg,image/png,image/webp">
                        <label for="photo" class="btn btn-bl btn-bl-orange m-0">+ Image</label>
                    </div>
                    @error('photo') <div class="text-danger small mb-2">{{ $message }}</div> @enderror
                    <img id="photoPreview" class="photo-preview mb-3" alt="Preview of the selected photo">

                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label" for="title">Incident Title / Brief Summary</label>
                            <input id="title" name="title" type="text" class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}" maxlength="150" required>
                            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="location">Exact Location (Include the brgy and purok)</label>
                            <input id="location" name="location" type="text" class="form-control @error('location') is-invalid @enderror" value="{{ old('location') }}" maxlength="200" required>
                            @error('location') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="reporter_name">Reported By</label>
                            <input id="reporter_name" name="reporter_name" type="text" class="form-control @error('reporter_name') is-invalid @enderror" value="{{ old('reporter_name', auth()->user()->name) }}" maxlength="120" required>
                            @error('reporter_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="contact_phone">Contact Phone</label>
                            <input id="contact_phone" name="contact_phone" type="tel" class="form-control @error('contact_phone') is-invalid @enderror" value="{{ old('contact_phone', $resident?->household?->contact_number) }}" maxlength="30" required>
                            @error('contact_phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-bl btn-bl-danger-soft" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-bl btn-bl-green">Submit Incident</button>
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

        // Photo picker preview
        const input = document.getElementById('photo');
        const preview = document.getElementById('photoPreview');
        const nameEl = document.getElementById('photoName');
        input.addEventListener('change', function () {
            const f = input.files[0];
            if (!f) { preview.classList.remove('is-visible'); nameEl.textContent = ''; return; }
            if (f.size > 5 * 1024 * 1024) {
                alert('Please choose a photo that is 5 MB or smaller.');
                input.value = '';
                preview.classList.remove('is-visible');
                nameEl.textContent = '';
                return;
            }
            nameEl.textContent = f.name;
            preview.src = URL.createObjectURL(f);
            preview.classList.add('is-visible');
        });
    })();
</script>
@if ($errors->any())
    <script>new bootstrap.Modal(document.getElementById('reportModal')).show();</script>
@endif
@endpush