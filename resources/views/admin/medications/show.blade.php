@extends('admin.layout')

@section('title', 'View Medication')

@section('css')
    <link href="{{ asset('css/admin-dash.css') }}" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
@endsection

@section('content')
<div class="d-flex">

    <!-- Sidebar -->
    @include('admin.partials.sidebar')

    <!-- Main Content -->
    <div class="flex-grow-1" style="margin-left: var(--sidebar-collapsed); transition: margin-left 0.3s ease;">
        <nav class="navbar navbar-expand-lg navbar-light border-bottom shadow-sm fixed-top">
            <div class="container-fluid">
                <span class="navbar-brand">View Medication</span>
            </div>
        </nav>

        <div class="container-fluid mt-5 pt-4">
            <div class="card shadow-sm p-4">
                <h2 class="mb-4">{{ $medication->name }}</h2>

                <div class="mb-3">
                    <strong>User:</strong> {{ $medication->user->name ?? 'N/A' }}
                </div>
                <div class="mb-3">
                    <strong>Dose:</strong> {{ $medication->dose }}
                </div>
                <div class="mb-3">
                    <strong>Frequency:</strong> {{ $medication->frequency }}
                </div>
                <div class="mb-3">
                    <strong>Start Date:</strong> {{ \Carbon\Carbon::parse($medication->start_date)->format('M d, Y') }}
                </div>
                <div class="mb-3">
                    <strong>End Date:</strong> {{ \Carbon\Carbon::parse($medication->end_date)->format('M d, Y') }}
                </div>
                <div class="mb-3">
                    <strong>Status:</strong>
                    @if($medication->taken)
                        <span class="px-2 py-1 rounded text-xs bg-green-100 text-green-700">Taken</span>
                    @else
                        <span class="px-2 py-1 rounded text-xs bg-red-100 text-red-700">Not Taken</span>
                    @endif
                </div>

                <a href="{{ route('admin.medications.index') }}" class="btn btn-secondary mt-3"><i class="fas fa-arrow-left"></i> Back</a>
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
