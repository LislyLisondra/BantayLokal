@php
    $riskOptions = [
        'High'     => ['High Risk', 'Riverbank flood zone or steep slope landslide'],
        'Moderate' => ['Moderate Risk', 'Low-lying area with occasional flooding during heavy rain or typhoons'],
        'Low'      => ['Low Risk', 'Elevated, stable ground with no recorded flooding or landslide history'],
    ];
        $members = old('_form') === 'register-household' ? old('members', [[]]) : [[]];
@endphp

<div class="modal fade" id="registerHouseholdModal" tabindex="-1" aria-labelledby="registerHouseholdLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <form class="modal-content" method="POST" action="{{ route('directory.households.store') }}">
            @csrf
                        <input type="hidden" name="_form" value="register-household">
            <div class="modal-header bl-modal-header">
                <h2 class="modal-title" id="registerHouseholdLabel">Record New Barangay Household</h2>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                                @if ($errors->any() && old('_form') === 'register-household')
                    <div class="alert alert-danger" role="alert">Please fix the highlighted fields and try again.</div>
                @endif

                <h3 class="form-section-title">1. Household Information</h3>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label" for="household_no">Household No.</label>
                        <input id="household_no" name="household_no" type="text" class="form-control @error('household_no') is-invalid @enderror" value="{{ old('household_no', $nextNo) }}" maxlength="30" required>
                        @error('household_no') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="family_name">Family / Household Name</label>
                        <input id="family_name" name="family_name" type="text" class="form-control @error('family_name') is-invalid @enderror" value="{{ old('family_name') }}" maxlength="120" required>
                        @error('family_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="contact_number">Primary Contact Number</label>
                        <input id="contact_number" name="contact_number" type="tel" class="form-control @error('contact_number') is-invalid @enderror" value="{{ old('contact_number') }}" maxlength="30" required>
                        @error('contact_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <h3 class="form-section-title">2. Risk Level Indicator &amp; Hazard Classification</h3>
                <div class="row g-3" role="radiogroup" aria-label="Risk level">
                    @foreach ($riskOptions as $value => [$label, $desc])
                        <div class="col-md-4">
                            <input type="radio" class="btn-check" name="risk_level" id="risk-{{ $value }}" value="{{ $value }}" @checked(old('risk_level') === $value) required>
                            <label class="risk-option risk-option-{{ strtolower($value) }}" for="risk-{{ $value }}">
                                <span class="risk-option-title">{{ $label }}</span>
                                <span class="risk-option-desc">{{ $desc }}</span>
                            </label>
                        </div>
                    @endforeach
                </div>
                @error('risk_level') <div class="text-danger small mt-2">{{ $message }}</div> @enderror

                <h3 class="form-section-title">3. Full Address &amp; Purok Location</h3>
                <div class="row g-3">
                    <div class="col-md-5">
                        <label class="form-label" for="purok">Purok / Sitio</label>
                        <input id="purok" name="purok" type="text" list="purok-list" class="form-control @error('purok') is-invalid @enderror" value="{{ old('purok') }}" placeholder="e.g. Purok 4" maxlength="60" required>
                        <datalist id="purok-list">
                            @foreach (range(1, 7) as $n) <option value="Purok {{ $n }}"> @endforeach
                        </datalist>
                        @error('purok') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-7">
                        <label class="form-label" for="street_address">Full Street Address</label>
                        <input id="street_address" name="street_address" type="text" class="form-control @error('street_address') is-invalid @enderror" value="{{ old('street_address') }}" maxlength="255" required>
                        @error('street_address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-end form-section-title">
                    <h3 class="fs-6 fw-bold m-0">4. Family Members Roster <span class="text-muted fw-normal">(Name &amp; Age Required)</span></h3>
                    <button type="button" id="add-member" class="btn btn-link btn-sm p-0 fw-semibold text-decoration-none">
                        <i class="bi bi-plus-circle" aria-hidden="true"></i> Family Member
                    </button>
                </div>
                @error('members') <div class="text-danger small mb-2">{{ $message }}</div> @enderror

                <div id="roster" class="roster-scroll" tabindex="0" aria-label="Family members list">
                    @foreach ($members as $i => $m)
                        @include('directory._member_row', ['i' => $i, 'm' => $m])
                    @endforeach
                </div>

                <datalist id="vulnerability-list">
                    @foreach (['None', 'Pregnant', 'Senior citizen', 'Child', 'Infant', 'Mobility impairment', 'PWD', 'Chronic illness'] as $v)
                        <option value="{{ $v }}">
                    @endforeach
                </datalist>

                <template id="member-template">
                    @include('directory._member_row', ['i' => '__INDEX__', 'm' => []])
                </template>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-bl btn-bl-danger-soft" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-bl btn-bl-green">Register Household</button>
            </div>
        </form>
    </div>
</div>
