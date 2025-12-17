@extends('layouts.app')

@section('title', 'Admin Medications')

@section('content')
<div class="d-flex">

    <!-- Sidebar -->
    @include('admin.partials.sidebar')

    <!-- Main Content -->
    <div class="flex-grow-1" style="margin-left: var(--sidebar-collapsed); transition: margin-left 0.3s ease;">

        <!-- Navbar -->
        <nav class="navbar navbar-expand-lg navbar-light border-bottom shadow-sm fixed-top">
            <div class="container-fluid">
                <span class="navbar-brand">Medications</span>
            </div>
        </nav>

        <!-- Page Content -->
        <div class="container-fluid mt-5 pt-4">
            <h1 class="mb-4">All Medications</h1>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>User</th>
                            <th>Name</th>
                            <th>Dose</th>
                            <th>Frequency</th>
                            <th>Time</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Notes</th>
                            <th>Taken</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($medications as $med)
                            <tr id="med-{{ $med->id }}">
                                <td>{{ $med->id }}</td>
                                <td>{{ $med->user?->name ?? 'No User' }}</td>
                                <td>{{ $med->name }}</td>
                                <td>{{ $med->dose }}</td>
                                <td>{{ $med->frequency }}</td>
                                <td>{{ $med->time }}</td>
                                <td>{{ \Carbon\Carbon::parse($med->start_date)->format('Y-m-d') }}</td>
                                <td>{{ \Carbon\Carbon::parse($med->end_date)->format('Y-m-d') }}</td>
                                <td>{{ $med->notes ?? '-' }}</td>
                                <td>{{ $med->taken ? 'Yes' : 'No' }}</td>
                                <td>
                                    <!-- Edit Button -->
                                    <a href="{{ route('admin.medications.edit', $med->id) }}" class="btn btn-primary btn-sm mb-1">Edit</a>

                                    <!-- Delete Button -->
                                    <form action="{{ route('admin.medications.destroy', $med->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Are you sure you want to delete this medication?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <!-- Pagination -->
                <div class="mt-3">
                    {{ $medications->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Sidebar hover effect
    const sidebar = document.querySelector('.sidebar');
    const mainContent = document.querySelector('.flex-grow-1');

    if(sidebar) {
        sidebar.addEventListener('mouseenter', () => {
            mainContent.style.marginLeft = 'var(--sidebar-expanded)';
        });

        sidebar.addEventListener('mouseleave', () => {
            mainContent.style.marginLeft = 'var(--sidebar-collapsed)';
        });
    }
</script>
@endsection
