@extends('layouts.app')

@section('title', 'Edit User')

@section('content')
<div class="d-flex">

    <!-- ================= Sidebar ================= -->
   @include('admin.partials.sidebar')


    <!-- ================= Main Content ================= -->
    <div class="flex-grow-1" style="margin-left: var(--sidebar-collapsed); transition: margin-left 0.3s ease;">

        <!-- Top Navbar -->
        <nav class="navbar navbar-expand-lg navbar-light border-bottom shadow-sm fixed-top">
            <div class="container-fluid">
                <span class="navbar-brand">Edit User</span>
            </div>
        </nav>

        <!-- Form Content -->
        <div class="container-fluid mt-5 pt-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h4 class="card-title mb-4">Edit User Information</h4>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('admin.users.update', $user) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Password <small class="text-muted">(Leave blank to keep current)</small></label>
                            <input type="password" class="form-control" id="password" name="password">
                        </div>

                        <div class="mb-3">
                            <label for="role" class="form-label">Role</label>
                            <select class="form-select" id="role" name="role" required>
                                <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                                <option value="user" {{ old('role', $user->role) == 'user' ? 'selected' : '' }}>User</option>
                            </select>
                        </div>

                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1" {{ $user->is_active ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">Active</label>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update User
                        </button>
                        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

@section('scripts')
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
