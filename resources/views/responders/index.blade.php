@extends('layouts.app')

@section('title', 'First Responders')
@section('page_title', 'Barangay Response Units & Field Teams Roster')

@section('content')
    @foreach ($responders as $r)
        <article class="responder-card">
            <div class="avatar" @style(['background: ' . $r->color]) aria-hidden="true">{{ $r->initials }}</div>
            <div class="responder-info">
                <h2 class="responder-name">{{ $r->name }}</h2>
                <p class="responder-area">Assigned: {{ $r->assigned_area }}</p>
                <p class="responder-equipment">{{ $r->equipment }}</p>
            </div>

            <div class="responder-contact">{{ $r->vhf_channel }} / {{ $r->phone }}</div>

            <div class="responder-actions">
                <span class="availability {{ $r->available ? 'is-available' : 'is-unavailable' }}">{{ $r->available ? 'Available' : 'Unavailable' }}</span>
                <button type="button" class="btn btn-bl btn-call" @disabled(! $r->available)
                        data-bs-toggle="modal" data-bs-target="#callModal"
                        data-name="{{ $r->name }}" data-initials="{{ $r->initials }}" data-color="{{ $r->color }}"
                        data-phone="{{ $r->phone }}" data-tel="{{ $r->tel_uri }}">
                    <i class="bi bi-telephone-fill" aria-hidden="true"></i> Call
                </button>
            </div>
        </article>
    @endforeach

    <div class="modal fade call-modal" id="callModal" tabindex="-1" aria-labelledby="callStatus" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content">
                <p class="call-status" id="callStatus" role="status">Ready to call</p>
                <div class="avatar avatar-lg mx-auto" id="callAvatar" aria-hidden="true"></div>
                <h2 class="fs-5 fw-bold mt-3 mb-1" id="callName"></h2>
                <p class="mb-0" id="callPhone"></p>

                <div class="call-actions">
                    <a href="#" id="callAccept" class="call-circle accept" aria-label="Place call"><i class="bi bi-telephone-fill" aria-hidden="true"></i></a>
                    <button type="button" class="call-circle end" data-bs-dismiss="modal" aria-label="Cancel call"><i class="bi bi-telephone-x-fill" aria-hidden="true"></i></button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        const modal = document.getElementById('callModal');
        const status = document.getElementById('callStatus');
        const accept = document.getElementById('callAccept');

        modal.addEventListener('show.bs.modal', function (e) {
            const b = e.relatedTarget;
            const avatar = document.getElementById('callAvatar');
            avatar.textContent = b.dataset.initials;
            avatar.style.background = b.dataset.color;
            document.getElementById('callName').textContent = b.dataset.name;
            document.getElementById('callPhone').textContent = b.dataset.phone;
            accept.href = b.dataset.tel;      // tel:+639... hands the call to the phone's dialer
            status.textContent = 'Ready to call';
        });

        accept.addEventListener('click', function () { status.textContent = 'Calling…'; });
    })();
</script>
@endpush