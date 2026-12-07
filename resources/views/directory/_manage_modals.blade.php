@php
    $editFailed = $errors->any() && old('_form') === 'edit-household';
    $editRisks  = [
        'High'     => ['High Risk', 'Riverbank flood zone or steep slope landslide'],
        'Moderate' => ['Moderate Risk', 'Low-lying area with occasional flooding during heavy rain or typhoons'],
        'Low'      => ['Low Risk', 'Elevated, stable ground with no recorded flooding or landslide history'],
    ];

    
    $editOld = null;
    if ($editFailed) {
        $editOld = [
            'fields'  => collect(old())->except(['_token', '_method', 'members'])->all(),
            'members' => array_values(old('members', [])),
        ];
    }
@endphp

{{-- ============ Edit household ============ --}}
<div class="modal fade" id="editHouseholdModal" tabindex="-1" aria-labelledby="editHouseholdLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <form class="modal-content" method="POST" id="editHouseholdForm" action="" data-base="{{ url('/households') }}">
            @csrf
            @method('PUT')
            <input type="hidden" name="_form" value="edit-household">
            <input type="hidden" name="_household_id" id="edit_household_id" value="{{ old('_household_id') }}">

            <div class="modal-header bl-modal-header">
                <h2 class="modal-title" id="editHouseholdLabel">Edit Barangay Household</h2>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <div id="editLoadError" class="alert alert-danger d-none" role="alert"></div>
                @if ($editFailed)
                    <div class="alert alert-danger" role="alert">
                        <ul class="mb-0 ps-3">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                    </div>
                @endif

                <h3 class="form-section-title">1. Household Information</h3>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label" for="edit_household_no">Household No.</label>
                        <input id="edit_household_no" name="household_no" type="text" class="form-control" maxlength="30" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="edit_family_name">Family / Household Name</label>
                        <input id="edit_family_name" name="family_name" type="text" class="form-control" maxlength="120" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="edit_contact_number">Primary Contact Number</label>
                        <input id="edit_contact_number" name="contact_number" type="tel" class="form-control" maxlength="30" required>
                    </div>
                </div>

                <h3 class="form-section-title">2. Risk Level Indicator &amp; Hazard Classification</h3>
                <div class="row g-3" role="radiogroup" aria-label="Risk level">
                    @foreach ($editRisks as $value => [$label, $desc])
                        <div class="col-md-4">
                            <input type="radio" class="btn-check" name="risk_level" id="edit-risk-{{ $value }}" value="{{ $value }}" required>
                            <label class="risk-option risk-option-{{ strtolower($value) }}" for="edit-risk-{{ $value }}">
                                <span class="risk-option-title">{{ $label }}</span>
                                <span class="risk-option-desc">{{ $desc }}</span>
                            </label>
                        </div>
                    @endforeach
                </div>

                <h3 class="form-section-title">3. Full Address &amp; Purok Location</h3>
                <div class="row g-3">
                    <div class="col-md-5">
                        <label class="form-label" for="edit_purok">Purok / Sitio</label>
                        <input id="edit_purok" name="purok" type="text" list="purok-list" class="form-control" maxlength="60" required>
                    </div>
                    <div class="col-md-7">
                        <label class="form-label" for="edit_street_address">Full Street Address</label>
                        <input id="edit_street_address" name="street_address" type="text" class="form-control" maxlength="255" required>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-end form-section-title">
                    <h3 class="fs-6 fw-bold m-0">4. Family Members Roster <span class="text-muted fw-normal">(Name &amp; Age Required)</span></h3>
                    <button type="button" id="editAddMember" class="btn btn-link btn-sm p-0 fw-semibold text-decoration-none">
                        <i class="bi bi-plus-circle" aria-hidden="true"></i> Family Member
                    </button>
                </div>
                <div id="editRoster" class="roster-scroll" tabindex="0" aria-label="Family members list"></div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-bl btn-bl-outline" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-bl btn-bl-blue" id="editSave" disabled>Save changes</button>
            </div>
        </form>
    </div>
</div>

{{-- ============ Delete household ============ --}}
<div class="modal fade" id="deleteHouseholdModal" tabindex="-1" aria-labelledby="deleteHouseholdLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" method="POST" id="deleteHouseholdForm" action="">
            @csrf
            @method('DELETE')
            <div class="modal-header bl-modal-header">
                <h2 class="modal-title" id="deleteHouseholdLabel">Delete Household</h2>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="mb-2">Delete the <strong id="delHhName"></strong> household?</p>
                <p class="text-muted small mb-0">This permanently removes the household and its <span id="delHhMembers">0</span> registered member(s). Resident accounts linked to those members will lose their record link. This cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-bl btn-bl-outline" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-bl btn-bl-danger">Delete household</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script id="edit-old" type="application/json">@json($editOld)</script>
<script>
    (function () {
        const modalEl  = document.getElementById('editHouseholdModal');
        const form     = document.getElementById('editHouseholdForm');
        const roster   = document.getElementById('editRoster');
        const tpl      = document.getElementById('member-template');
        const saveBtn  = document.getElementById('editSave');
        const loadErr  = document.getElementById('editLoadError');
        const idField  = document.getElementById('edit_household_id');
        const modal    = new bootstrap.Modal(modalEl);
        let nextIndex  = 0;

        function setField(row, field, value) {
            const el = row.querySelector('[name$="[' + field + ']"]');
            if (el) { el.value = (value === null || value === undefined) ? '' : value; }
        }

        function addRow(m) {
            const i = nextIndex++;
           
            const html = tpl.innerHTML.split('member-__INDEX__').join('edit-member-' + i).split('__INDEX__').join(String(i));
            roster.insertAdjacentHTML('beforeend', html);
            const row = roster.lastElementChild;
            if (m) {
                ['id', 'full_name', 'age', 'gender', 'occupation', 'special_vulnerability'].forEach(function (f) { setField(row, f, m[f]); });
            }
            return row;
        }

        function populate(d) {
            ['household_no', 'family_name', 'contact_number', 'purok', 'street_address'].forEach(function (k) {
                form.elements[k].value = d[k] || '';
            });
            if (d.risk_level) { form.elements['risk_level'].value = d.risk_level; }

            roster.replaceChildren();
            nextIndex = 0;
            (d.members && d.members.length ? d.members : [{}]).forEach(addRow);
            saveBtn.disabled = false;
        }

        function openFor(id) {
            idField.value = id;
            form.action = form.dataset.base + '/' + id;
        }

        
        document.addEventListener('click', async function (e) {
            const btn = e.target.closest('[data-edit-url]');
            if (!btn) { return; }

            loadErr.classList.add('d-none');
            saveBtn.disabled = true;
            roster.replaceChildren();
            openFor(btn.dataset.householdId);
            modal.show();

            try {
                const res = await fetch(btn.dataset.editUrl, { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } });
                if (!res.ok) { throw new Error('failed'); }
                populate(await res.json());
            } catch (err) {
                loadErr.textContent = 'Could not load this household. Please close this window and try again.';
                loadErr.classList.remove('d-none');
            }
        });

        
        document.getElementById('editAddMember').addEventListener('click', function () {
            const row = addRow(null);
            roster.scrollTop = roster.scrollHeight;
            row.querySelector('input:not([type=hidden])').focus();
        });

        roster.addEventListener('click', function (e) {
            const btn = e.target.closest('.btn-remove-member');
            if (!btn) { return; }
            if (roster.querySelectorAll('.member-row').length > 1) {
                btn.closest('.member-row').remove();
            }
        });

        
        document.getElementById('deleteHouseholdModal').addEventListener('show.bs.modal', function (e) {
            const b = e.relatedTarget;
            document.getElementById('deleteHouseholdForm').action = b.dataset.deleteUrl;
            document.getElementById('delHhName').textContent = b.dataset.name;
            document.getElementById('delHhMembers').textContent = b.dataset.members;
        });

       
        const old = JSON.parse(document.getElementById('edit-old').textContent);
        if (old) {
            openFor(idField.value);
            populate(Object.assign({}, old.fields, { members: old.members }));
            modal.show();
        }
    })();
</script>
@endpush