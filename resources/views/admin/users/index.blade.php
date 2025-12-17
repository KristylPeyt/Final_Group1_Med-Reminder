@extends('layouts.app')

@section('title', 'Manage Users')

@section('content')
<div class="d-flex">

    <!-- ================= Sidebar ================= -->
   @include('admin.partials.sidebar')

    <!-- ================= Main Content ================= -->
    <div class="flex-grow-1" style="margin-left: var(--sidebar-collapsed); transition: margin-left 0.3s ease;">

        <!-- Top Navbar -->
        <nav class="navbar navbar-expand-lg navbar-light border-bottom shadow-sm fixed-top">
            <div class="container-fluid">
                <span class="navbar-brand">Manage Users</span>
            </div>
        </nav>

        <!-- Users Table -->
        <div class="container-fluid mt-5 pt-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h1 class="mb-0">Users</h1>
                <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Add User
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                        <tr>
                            <td>{{ $user->id }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ ucfirst($user->role) }}</td>
                            <td>
                                @if($user->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </td>
                            <td class="d-flex gap-2">
                                <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this user?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center">No users found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-3">
                {{ $users->links() }}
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
