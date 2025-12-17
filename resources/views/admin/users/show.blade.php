@extends('layouts.app')

@section('title', 'View User')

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
    @include('admin.partials.sidebar')

    <!-- Main Content -->
    <div class="flex-grow-1" style="margin-left: var(--sidebar-collapsed); transition: margin-left 0.3s ease;">
        
        <!-- Top Navbar -->
        <nav class="navbar navbar-expand-lg navbar-light border-bottom shadow-sm fixed-top">
            <div class="container-fluid">
                <span class="navbar-brand">View User</span>
                <div class="d-flex gap-2 ms-auto">
                    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                </div>
            </div>
        </nav>

        <!-- User Details -->
        <div class="container-fluid mt-5 pt-4">
            <h1 class="mb-4">User Details</h1>

            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title mb-3">{{ $user->name }}</h5>

                    <p><strong>Email:</strong> {{ $user->email }}</p>
                    <p><strong>Role:</strong> {{ ucfirst($user->role) }}</p>
                    <p><strong>Status:</strong> 
                        @if($user->is_active)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-danger">Inactive</span>
                        @endif
                    </p>
                    <p><strong>Created At:</strong> {{ $user->created_at->format('M d, Y h:i A') }}</p>
                    <p><strong>Updated At:</strong> {{ $user->updated_at->format('M d, Y h:i A') }}</p>
                </div>

                <div class="card-footer d-flex gap-2">
                    <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-primary">
                        <i class="fas fa-edit"></i> Edit
                    </a>

                    <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this user?');">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const sidebar = document.querySelector('.sidebar');
        const mainContent = document.querySelector('.flex-grow-1');

        sidebar.addEventListener('mouseenter', () => {
            mainContent.style.marginLeft = 'var(--sidebar-expanded)';
        });

        sidebar.addEventListener('mouseleave', () => {
            mainContent.style.marginLeft = 'var(--sidebar-collapsed)';
        });
    </script>
@endsection
