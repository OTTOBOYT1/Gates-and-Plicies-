@extends('layouts.app')

@section('content')
    <h1 class="h3 mb-3">Add Car</h1>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('cars.store') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Reg Number</label>
                    <input name="reg_number" value="{{ old('reg_number') }}" class="form-control @error('reg_number') is-invalid @enderror">
                    @error('reg_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Brand</label>
                    <input name="brand" value="{{ old('brand') }}" class="form-control @error('brand') is-invalid @enderror">
                    @error('brand') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Model</label>
                    <input name="model" value="{{ old('model') }}" class="form-control @error('model') is-invalid @enderror">
                    @error('model') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Owner</label>
                    <select name="owner_id" class="form-select @error('owner_id') is-invalid @enderror">
                        <option value="">-- Select owner --</option>
                        @foreach($owners as $owner)
                            <option value="{{ $owner->id }}" @selected(old('owner_id') == $owner->id)>
                                {{ $owner->surname }} {{ $owner->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('owner_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <button class="btn btn-primary" type="submit">Save</button>
                <a href="{{ route('cars.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </form>
        </div>
    </div>
@endsection
