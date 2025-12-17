@extends('layouts.app')

@section('title', 'Create Record')

@section('content')
<div class="container pt-5 mt-4">
    <h1>Create New Record</h1>

    <!-- Display validation errors -->
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.record.store') }}" method="POST">
        @csrf <!-- CSRF token -->

        <div class="mb-3">
            <label for="name" class="form-label">Record Name</label>
            <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" required>
        </div>

        <div class="mb-3">
            <label for="details" class="form-label">Details</label>
            <textarea name="details" id="details" class="form-control" rows="4" required>{{ old('details') }}</textarea>
        </div>

        <div class="mb-3">
            <label for="medication_id" class="form-label">Medication</label>
            <select name="medication_id" id="medication_id" class="form-control" required>
                <option value="">Select Medication</option>
                @foreach($medications as $med)
                    <option value="{{ $med->id }}" {{ old('medication_id') == $med->id ? 'selected' : '' }}>
                        {{ $med->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-success">Create Record</button>
        <a href="{{ route('admin.record.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
