@extends('layouts.app')

@section('title', 'Register Accounts')
@section('page_title', 'Resident Accounts')

@php
    $createFailed = $errors->any() && old('_form') === 'create';
    $editFailed   = $errors->any() && old('_form') === 'edit-account';

    // Data for the type-to-search box (only adults who don't have an account yet).
    $residentOptions = $eligible->map(function ($r) {
        return [
            'id'      => $r->id,
            'name'    => $r->full_name,
            'age'     => $r->age,
            'family'  => $r->household->family_name,
            'purok'   => $r->household->purok,
            'address' => $r->household->household_no . ', ' . $r->household->purok . ', ' . $r->household->street_address,
            'contact' => $r->household->contact_number,
        ];
    })->values();
@endphp

@section('header_actions')
    <button type="button" class="btn btn-bl btn-bl-blue" data-bs-toggle="modal" data-bs-target="#createAccountModal">
        <i class="bi bi-person-plus" aria-hidden="true"></i> Register Account
    </button>
@endsection

@section('content')
    <div class="row g-3">
        <div class="col-md-4"><div class="stat-card"><span class="stat-value">{{ $stats['total'] }}</span><span class="stat-label">Total accounts</span></div></div>
        <div class="col-md-4"><div class="stat-card stat-peach"><span class="stat-value">{{ $stats['residents'] }}</span><span class="stat-label">Resident accounts</span></div></div>
        <div class="col-md-4"><div class="stat-card"><span class="stat-value">{{ $stats['eligible'] }}</span><span class="stat-label">Registered adults without an account</span></div></div>
    </div>

    <section class="panel mt-4" aria-labelledby="accounts-title">
        <h2 class="section-title mb-3" id="accounts-title">All Accounts</h2>

        <form method="GET" action="{{ route('accounts.index') }}" class="toolbar" role="search">
            <label for="search" class="visually-hidden">Search accounts</label>
            <input id="search" type="search" name="search" class="form-control search" placeholder="Search by name or email" value="{{ $search }}">
            <button type="submit" class="btn btn-bl btn-bl-blue">Search</button>
            @if ($search !== '') <a href="{{ route('accounts.index') }}" class="btn btn-bl btn-bl-outline">Clear</a> @endif
        </form>

        <div class="table-wrap">
            <div class="table-responsive">
                <table class="table bl-table">
                    <thead>
                        <tr>
                            <th scope="col">Name</th><th scope="col">Email</th><th scope="col">Role</th>
                            <th scope="col">Household</th><th scope="col">Created</th><th scope="col">Created by</th>
                            <th scope="col"><span class="visually-hidden">Actions</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($accounts as $u)
                            @php $h = $u->resident?->household; @endphp
                            <tr>
                                <td class="cell-strong">{{ $u->name }}</td>
                                <td>{{ $u->email }}</td>
                                <td><span class="role-badge {{ $u->role === 'admin' ? 'role-badge-admin' : '' }}">{{ ucfirst($u->role) }}</span></td>
                                <td>{{ $h ? $h->family_name . ' · ' . $h->purok : '—' }}</td>
                                <td>{{ $u->created_at->format('M j, Y') }}</td>
                                <td>{{ $u->creator?->name ?? 'System' }}</td>
                                <td class="cell-actions">
                                    @if ($u->role === 'resident')
                                        <button type="button" class="btn btn-bl btn-bl-outline btn-sm" data-bs-toggle="modal" data-bs-target="#editAccountModal"
                                                data-id="{{ $u->id }}" data-name="{{ $u->name }}" data-email="{{ $u->email }}"
                                                aria-label="Edit account of {{ $u->name }}"><i class="bi bi-pencil" aria-hidden="true"></i> Edit</button>
                                        <button type="button" class="btn btn-bl btn-bl-danger-soft btn-sm" data-bs-toggle="modal" data-bs-target="#deleteAccountModal"
                                                data-action="{{ route('accounts.destroy', $u) }}" data-name="{{ $u->name }}"
                                                aria-label="Delete account of {{ $u->name }}"><i class="bi bi-trash" aria-hidden="true"></i> Delete</button>
                                    @else
                                        <span class="text-muted small">—</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="empty-row">No accounts found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if ($accounts->hasPages())
            <nav class="mt-3 d-flex justify-content-between align-items-center flex-wrap gap-2" aria-label="Pagination">
                <small class="text-muted">Showing {{ $accounts->firstItem() }}–{{ $accounts->lastItem() }} of {{ $accounts->total() }}</small>
                {{ $accounts->links('pagination::bootstrap-5') }}
            </nav>
        @endif
    </section>

    {{-- ============ Create account ============ --}}
    <div class="modal fade" id="createAccountModal" tabindex="-1" aria-labelledby="createAccountLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <form class="modal-content" method="POST" action="{{ route('accounts.store') }}" autocomplete="off">
                @csrf
                <input type="hidden" name="_form" value="create">
                <div class="modal-header bl-modal-header">
                    <h2 class="modal-title" id="createAccountLabel">Register Resident Account</h2>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    @if ($createFailed)
                        <div class="alert alert-danger" role="alert">
                            <ul class="mb-0 ps-3">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                        </div>
                    @endif

                    <div class="note-box mb-3" role="note">
                        <i class="bi bi-info-circle" aria-hidden="true"></i>
                        Accounts can only be created for residents already recorded in the barangay registry (age 18 and above). Register the household first if the person is not listed.
                    </div>

                    @if ($eligible->isEmpty())
                        <div class="alert alert-warning mb-0">Every registered adult resident already has an account.</div>
                    @else
                        <div class="mb-3">
                            <label class="form-label" for="resident_search">Registered resident</label>
                            <div class="ac-wrap">
                                <input id="resident_search" type="text" class="form-control" placeholder="Start typing a name…"
                                       role="combobox" aria-autocomplete="list" aria-expanded="false" aria-controls="resident_list" autocomplete="off">
                                <ul id="resident_list" class="ac-list" role="listbox" aria-label="Matching registered residents" hidden></ul>
                            </div>
                            <input type="hidden" id="resident_id" name="resident_id" value="{{ $createFailed ? old('resident_id') : '' }}">
                            <div id="acStatus" class="visually-hidden" role="status" aria-live="polite"></div>
                        </div>

                        <div id="residentPreview" class="hh-box mb-3 d-none">
                            <div><strong>Registered record found:</strong> <span id="pvName"></span></div>
                            <div><strong>Address:</strong> <span id="pvAddress"></span></div>
                            <div><strong>Household contact:</strong> <span id="pvContact"></span></div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label" for="email">Email address (used to log in)</label>
                                <input id="email" name="email" type="email" class="form-control" value="{{ $createFailed ? old('email') : '' }}" maxlength="190" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="password">Password <span class="register-hint-dark">(8+ characters)</span></label>
                                <div class="input-group">
                                    <input id="password" name="password" type="password" class="form-control" minlength="8" maxlength="100" autocomplete="new-password" required>
                                    <button type="button" class="btn btn-bl btn-bl-outline" id="togglePassword" aria-pressed="false" aria-label="Show password"><i class="bi bi-eye" aria-hidden="true"></i></button>
                                </div>
                                <div class="form-text">The resident can change it later under My Account.</div>
                            </div>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="verified" id="verified" value="1" @checked($createFailed && old('verified')) required>
                            <label class="form-check-label" for="verified">I verified this person in person as a registered resident of this barangay.</label>
                        </div>
                    @endif
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-bl btn-bl-danger-soft" data-bs-dismiss="modal">Cancel</button>
                    @if ($eligible->isNotEmpty())
                        <button type="submit" class="btn btn-bl btn-bl-green">Create account</button>
                    @endif
                </div>
            </form>
        </div>
    </div>

    {{-- ============ Edit account ============ --}}
    <div class="modal fade" id="editAccountModal" tabindex="-1" aria-labelledby="editAccountLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form class="modal-content" method="POST" id="editAccountForm" action="" data-base="{{ url('/accounts') }}" autocomplete="off">
                @csrf
                @method('PUT')
                <input type="hidden" name="_form" value="edit-account">
                <input type="hidden" name="_account_id" id="edit_account_id" value="{{ old('_account_id') }}">

                <div class="modal-header bl-modal-header">
                    <h2 class="modal-title" id="editAccountLabel">Edit Account</h2>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    @if ($editFailed)
                        <div class="alert alert-danger" role="alert">
                            <ul class="mb-0 ps-3">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                        </div>
                    @endif

                    <p class="mb-3">Account for <strong id="editName">{{ $editFailed ? optional(\App\Models\User::find(old('_account_id')))->name : '' }}</strong>. The name comes from the barangay registry and can't be changed here.</p>

                    <div class="mb-3">
                        <label class="form-label" for="edit_email">Email address</label>
                        <input id="edit_email" name="email" type="email" class="form-control" value="{{ $editFailed ? old('email') : '' }}" maxlength="190" required>
                    </div>

                    <div>
                        <label class="form-label" for="edit_password">New password <span class="register-hint-dark">(leave blank to keep the current one)</span></label>
                        <div class="input-group">
                            <input id="edit_password" name="password" type="password" class="form-control" minlength="8" maxlength="100" autocomplete="new-password">
                            <button type="button" class="btn btn-bl btn-bl-outline" id="toggleEditPassword" aria-pressed="false" aria-label="Show password"><i class="bi bi-eye" aria-hidden="true"></i></button>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-bl btn-bl-outline" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-bl btn-bl-blue">Save changes</button>
                </div>
            </form>
        </div>
    </div>

    {{-- ============ Delete account ============ --}}
    <div class="modal fade" id="deleteAccountModal" tabindex="-1" aria-labelledby="deleteAccountLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form class="modal-content" method="POST" id="deleteAccountForm" action="">
                @csrf
                @method('DELETE')
                <div class="modal-header bl-modal-header">
                    <h2 class="modal-title" id="deleteAccountLabel">Delete Account</h2>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-2">Delete the account of <strong id="delAccName"></strong>?</p>
                    <p class="text-muted small mb-0">They will no longer be able to log in. Their registry record and household stay unchanged, and you can create a new account for them later.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-bl btn-bl-outline" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-bl btn-bl-danger">Delete account</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script id="resident-data" type="application/json">@json($residentOptions)</script>
<script>
    // ---------- show / hide password helper ----------
    function wirePasswordToggle(inputId, buttonId) {
        const pw = document.getElementById(inputId);
        const toggle = document.getElementById(buttonId);
        if (!pw || !toggle) { return; }
        toggle.addEventListener('click', function () {
            const show = pw.type === 'password';
            pw.type = show ? 'text' : 'password';
            toggle.setAttribute('aria-pressed', show ? 'true' : 'false');
            toggle.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
            toggle.firstElementChild.className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
        });
    }
    wirePasswordToggle('password', 'togglePassword');
    wirePasswordToggle('edit_password', 'toggleEditPassword');

    // ---------- edit + delete account ----------
    (function () {
        const editEl = document.getElementById('editAccountModal');
        const editForm = document.getElementById('editAccountForm');

        editEl.addEventListener('show.bs.modal', function (e) {
            const b = e.relatedTarget;
            if (b) {
                document.getElementById('edit_account_id').value = b.dataset.id;
                document.getElementById('edit_email').value = b.dataset.email;
                document.getElementById('editName').textContent = b.dataset.name;
                document.getElementById('edit_password').value = '';
            }
            editForm.action = editForm.dataset.base + '/' + document.getElementById('edit_account_id').value;
        });

        document.getElementById('deleteAccountModal').addEventListener('show.bs.modal', function (e) {
            const b = e.relatedTarget;
            document.getElementById('deleteAccountForm').action = b.dataset.action;
            document.getElementById('delAccName').textContent = b.dataset.name;
        });
    })();

    // ---------- create account: type-to-search resident ----------
    (function () {
        const input = document.getElementById('resident_search');
        if (!input) { return; }

        const hidden  = document.getElementById('resident_id');
        const list    = document.getElementById('resident_list');
        const preview = document.getElementById('residentPreview');
        const status  = document.getElementById('acStatus');
        const data    = JSON.parse(document.getElementById('resident-data').textContent);

        let shown = [];
        let active = -1;

        function setPreview(item) {
            if (!item) { preview.classList.add('d-none'); return; }
            document.getElementById('pvName').textContent = item.name;
            document.getElementById('pvAddress').textContent = item.address;
            document.getElementById('pvContact').textContent = item.contact;
            preview.classList.remove('d-none');
        }

        function close() {
            list.hidden = true;
            input.setAttribute('aria-expanded', 'false');
            input.removeAttribute('aria-activedescendant');
            active = -1;
        }

        function highlight(i) {
            const items = list.querySelectorAll('.ac-item');
            items.forEach(function (li, idx) { li.setAttribute('aria-selected', idx === i ? 'true' : 'false'); });
            active = i;
            if (i >= 0 && items[i]) {
                input.setAttribute('aria-activedescendant', items[i].id);
                items[i].scrollIntoView({ block: 'nearest' });
            } else {
                input.removeAttribute('aria-activedescendant');
            }
        }

        function choose(item) {
            hidden.value = item.id;
            input.value = item.name;
            input.setCustomValidity('');
            setPreview(item);
            close();
        }

        function render(query) {
            const q = query.trim().toLowerCase();
            list.replaceChildren();
            if (q === '') { close(); return; }

            shown = data.filter(function (r) {
                return (r.name + ' ' + r.family + ' ' + r.purok).toLowerCase().indexOf(q) !== -1;
            }).slice(0, 8);

            if (shown.length === 0) {
                const li = document.createElement('li');
                li.className = 'ac-empty';
                li.textContent = 'No registered adult resident matches "' + query.trim() + '".';
                list.appendChild(li);
                status.textContent = 'No matching residents';
            } else {
                shown.forEach(function (r, i) {
                    const li = document.createElement('li');
                    li.className = 'ac-item';
                    li.id = 'resident-opt-' + i;
                    li.setAttribute('role', 'option');
                    li.setAttribute('aria-selected', 'false');

                    const name = document.createElement('span');
                    name.className = 'ac-name';
                    name.textContent = r.name;
                    const meta = document.createElement('small');
                    meta.textContent = r.age + ' yrs · ' + r.family + ' household, ' + r.purok;

                    li.append(name, meta);
                    li.addEventListener('mousedown', function (e) { e.preventDefault(); choose(r); });
                    list.appendChild(li);
                });
                status.textContent = shown.length + (shown.length === 1 ? ' match' : ' matches') + ' found';
            }

            list.hidden = false;
            input.setAttribute('aria-expanded', 'true');
            active = -1;
        }

        input.addEventListener('input', function () {
            hidden.value = '';
            setPreview(null);
            input.setCustomValidity('');
            render(input.value);
        });

        input.addEventListener('keydown', function (e) {
            if (list.hidden || shown.length === 0) { return; }
            if (e.key === 'ArrowDown') { e.preventDefault(); highlight((active + 1) % shown.length); }
            else if (e.key === 'ArrowUp') { e.preventDefault(); highlight((active - 1 + shown.length) % shown.length); }
            else if (e.key === 'Enter' && active >= 0) { e.preventDefault(); choose(shown[active]); }
            else if (e.key === 'Escape') { close(); }
        });

        input.addEventListener('blur', close);

        input.form.addEventListener('submit', function (e) {
            if (!hidden.value) {
                e.preventDefault();
                input.setCustomValidity('Choose a registered resident from the list.');
                input.reportValidity();
            }
        });

        const previous = hidden.value;
        if (previous) {
            const item = data.find(function (r) { return String(r.id) === String(previous); });
            if (item) { input.value = item.name; setPreview(item); }
        }
    })();
</script>
@if ($createFailed)
    <script>new bootstrap.Modal(document.getElementById('createAccountModal')).show();</script>
@endif
@if ($editFailed)
    <script>
        (function () {
            const f = document.getElementById('editAccountForm');
            f.action = f.dataset.base + '/' + document.getElementById('edit_account_id').value;
            new bootstrap.Modal(document.getElementById('editAccountModal')).show();
        })();
    </script>
@endif
@endpush