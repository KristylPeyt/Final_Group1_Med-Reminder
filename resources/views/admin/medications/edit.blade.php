@extends('layouts.app')

@section('title', 'Edit Medication')

@section('css')
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="{{ asset('css/admin-dash.css') }}" rel="stylesheet">
@endsection

@section('content')
<div class="d-flex">

    <!-- Sidebar -->
    @include('admin.partials.sidebar')

    <!-- Main Content -->
    <div class="flex-grow-1" style="margin-left: var(--sidebar-collapsed); transition: margin-left 0.3s ease;">
        <nav class="navbar navbar-expand-lg navbar-light border-bottom shadow-sm fixed-top">
            <div class="container-fluid">
                <span class="navbar-brand">Edit Medication</span>
            </div>
        </nav>

        <div class="container-fluid mt-5 pt-4">
            <div class="card shadow-sm p-4">
                <form action="{{ route('admin.medications.update', $medication->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="user_id" class="form-label">Assign to User</label>
                        <select name="user_id" id="user_id" class="form-select" required>
                            <option value="">Select a user</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ $medication->user_id == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                            @endforeach
                        </select>
                        @error('user_id') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="name" class="form-label">Medication Name</label>
                        <input type="text" name="name" id="name" class="form-control" value="{{ $medication->name }}" required>
                        @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="dose" class="form-label">Dose</label>
                        <input type="text" name="dose" id="dose" class="form-control" value="{{ $medication->dose }}" required>
                        @error('dose') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="frequency" class="form-label">Frequency</label>
                        <input type="text" name="frequency" id="frequency" class="form-control" value="{{ old('frequency', $medication->frequency) }}" required>
                        @error('frequency') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                      

                    @foreach(explode(',', $medication->time) as $time)
    <input type="time" name="time[]" class="form-control mb-2" 
           value="{{ \Carbon\Carbon::parse(trim($time))->format('H:i') }}" required>
@endforeach
                   

<div class="mb-3">
    <label for="start_date" class="form-label">Start Date</label>
    <input type="date" name="start_date" id="start_date" class="form-control" 
           value="{{ old('start_date', \Carbon\Carbon::parse($medication->start_date)->format('Y-m-d')) }}" required>
    @error('start_date') <small class="text-danger">{{ $message }}</small> @enderror
</div>

<div class="mb-3">
    <label for="end_date" class="form-label">End Date</label>
    <input type="date" name="end_date" id="end_date" class="form-control" 
           value="{{ old('end_date', \Carbon\Carbon::parse($medication->end_date)->format('Y-m-d')) }}" required>
    @error('end_date') <small class="text-danger">{{ $message }}</small> @enderror
</div>

<div class="mb-3 form-check">
    <input type="checkbox" name="taken" id="taken" class="form-check-input" value="1" 
           {{ old('taken', $medication->taken) ? 'checked' : '' }}>
    <label for="taken" class="form-check-label">Taken</label>
</div>

                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update Medication</button>
                    <a href="{{ route('admin.medications.index') }}" class="btn btn-secondary ms-2">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const sidebar = document.querySelector('.sidebar');
    const mainContent = document.querySelector('.flex-grow-1');
    sidebar.addEventListener('mouseenter', () => mainContent.style.marginLeft = 'var(--sidebar-expanded)');
    sidebar.addEventListener('mouseleave', () => mainContent.style.marginLeft = 'var(--sidebar-collapsed)');
</script>
@endsection
