@extends('layouts.app')

@section('title', 'Edit Record')

@section('content')
<div class="container pt-5 mt-4">
    <h1>Edit Record</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.record.update', $record->id) }}" method="POST">
        @csrf <!-- ✅ CSRF protection -->
        @method('PUT') <!-- ✅ Method spoofing for PUT request -->

        <div class="mb-3">
            <label for="name" class="form-label">Record Name</label>
            <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $record->name) }}" required>
        </div>

        <div class="mb-3">
            <label for="details" class="form-label">Details</label>
            <textarea name="details" id="details" class="form-control" rows="4" required>{{ old('details', $record->details) }}</textarea>
        </div>

        <div class="form-check mb-3">
            <input type="checkbox" name="taken" id="taken" class="form-check-input" {{ $record->taken ? 'checked' : '' }}>
            <label for="taken" class="form-check-label">Taken</label>
        </div>

        <button type="submit" class="btn btn-primary">Update Record</button>
        <a href="{{ route('admin.record.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
