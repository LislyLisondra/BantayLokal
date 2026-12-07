@php
    $r = $resource ?? null;
    $editing = (bool) $r;
@endphp

@extends('layouts.app')

@section('title', $editing ? 'Edit Resource' : 'Add Resource')
@section('page_title', $editing ? 'Edit Resource' : 'Add Resource')

@section('header_actions')
    <a href="{{ route('resources.index') }}" class="btn btn-bl btn-bl-blue"><i class="bi bi-arrow-left" aria-hidden="true"></i> Back</a>
@endsection

@section('content')
    <form class="panel" method="POST" action="{{ $editing ? route('resources.update', $r) : route('resources.store') }}" style="max-width: 860px">
        @csrf
        @if ($editing) @method('PUT') @endif

        <div class="row g-3">
            <div class="col-12">
                <label class="form-label" for="name">Item name</label>
                <input id="name" name="name" type="text" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $r->name ?? '') }}" maxlength="255" required>
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-8">
                <label class="form-label" for="location">Storage location</label>
                <input id="location" name="location" type="text" class="form-control @error('location') is-invalid @enderror" value="{{ old('location', $r->location ?? '') }}" maxlength="255" required>
                @error('location') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4">
                <label class="form-label" for="category">Category</label>
                <select id="category" name="category" class="form-select @error('category') is-invalid @enderror" required>
                    <option value="">Select category</option>
                    @foreach ($categories as $c)
                        <option value="{{ $c }}" @selected(old('category', $r->category ?? '') === $c)>{{ $c }}</option>
                    @endforeach
                </select>
                @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-3">
                <label class="form-label" for="total">Total</label>
                <input id="total" name="total" type="number" min="0" class="form-control @error('total') is-invalid @enderror" value="{{ old('total', $r->total ?? '') }}" required>
                @error('total') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-3">
                <label class="form-label" for="available">Available</label>
                <input id="available" name="available" type="number" min="0" class="form-control @error('available') is-invalid @enderror" value="{{ old('available', $r->available ?? '') }}" required>
                @error('available') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-3">
                <label class="form-label" for="unit">Unit</label>
                <input id="unit" name="unit" type="text" class="form-control @error('unit') is-invalid @enderror" value="{{ old('unit', $r->unit ?? '') }}" placeholder="boxes, kits, units…" maxlength="30" required>
                @error('unit') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-3">
                <label class="form-label" for="date_added">Date added</label>
                <input id="date_added" name="date_added" type="date" class="form-control @error('date_added') is-invalid @enderror" value="{{ old('date_added', $editing ? $r->date_added->format('Y-m-d') : now()->format('Y-m-d')) }}" required>
                @error('date_added') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="d-flex gap-2 justify-content-end mt-4">
            <a href="{{ route('resources.index') }}" class="btn btn-bl btn-bl-outline">Cancel</a>
            <button type="submit" class="btn btn-bl btn-bl-green">{{ $editing ? 'Save changes' : 'Add resource' }}</button>
        </div>
    </form>
@endsection
