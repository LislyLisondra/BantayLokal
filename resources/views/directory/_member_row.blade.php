@php $m = $m ?? []; @endphp
<div class="member-row">
    <input type="hidden" name="members[{{ $i }}][id]" value="{{ $m['id'] ?? '' }}">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <span class="member-number">Family member</span>
        <button type="button" class="btn-close btn-remove-member" aria-label="Remove this family member"></button>
    </div>
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label" for="member-{{ $i }}-name">Full Name</label>
            <input id="member-{{ $i }}-name" type="text" name="members[{{ $i }}][full_name]" class="form-control @error("members.$i.full_name") is-invalid @enderror" value="{{ $m['full_name'] ?? '' }}" maxlength="120" required>
            @error("members.$i.full_name") <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-6 col-md-2">
            <label class="form-label" for="member-{{ $i }}-age">Age</label>
            <input id="member-{{ $i }}-age" type="number" min="0" max="120" name="members[{{ $i }}][age]" class="form-control @error("members.$i.age") is-invalid @enderror" value="{{ $m['age'] ?? '' }}" required>
            @error("members.$i.age") <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-6 col-md-4">
            <label class="form-label" for="member-{{ $i }}-gender">Gender</label>
            <select id="member-{{ $i }}-gender" name="members[{{ $i }}][gender]" class="form-select">
                <option value="">Select</option>
                <option value="Female" @selected(($m['gender'] ?? '') === 'Female')>Female</option>
                <option value="Male" @selected(($m['gender'] ?? '') === 'Male')>Male</option>
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="member-{{ $i }}-occupation">Occupation</label>
            <input id="member-{{ $i }}-occupation" type="text" name="members[{{ $i }}][occupation]" class="form-control" value="{{ $m['occupation'] ?? '' }}" maxlength="120">
        </div>
        <div class="col-md-6">
            <label class="form-label" for="member-{{ $i }}-vuln">Special Vulnerability</label>
            <input id="member-{{ $i }}-vuln" type="text" list="vulnerability-list" name="members[{{ $i }}][special_vulnerability]" class="form-control" value="{{ $m['special_vulnerability'] ?? '' }}" placeholder="None" maxlength="120">
        </div>
    </div>
</div>