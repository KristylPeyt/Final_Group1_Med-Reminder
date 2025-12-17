@extends('layouts.app')

@section('title', 'All Records')

@section('content')
<div class="d-flex">

    <!-- Sidebar -->
    @include('admin.partials.sidebar')

    <!-- Main Content -->
    <div id="main-content" class="flex-grow-1" style="margin-left: var(--sidebar-collapsed); transition: margin-left 0.3s ease;">

        <!-- Top Navbar -->
        <nav class="navbar navbar-expand-lg navbar-light border-bottom shadow-sm fixed-top">
            <div class="container-fluid">
                <span class="navbar-brand">Record Admin</span>
                <div class="d-flex gap-2 ms-auto">
                    <a href="{{ route('admin.record.pending') }}" class="btn btn-warning">Pending Records</a>
                </div>
            </div>
        </nav>

        <!-- Page Content -->
        <div class="container pt-5 mt-4">
            <h1 class="mb-4">All Records</h1>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>User</th>
                                    <th>Medication</th>
                                    <th>Added By</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($records as $record)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $record->user?->name ?? 'No User' }}</td>
                                        <td>{{ $record->medication?->name ?? $record->name }}</td>
                                        <td>{{ $record->medication?->user?->name ?? 'Admin' }}</td>
                                        <td>
                                            <span class="badge {{ $record->taken ? 'bg-success' : 'bg-warning' }}">
                                                {{ $record->taken ? 'Taken' : 'Pending' }}
                                            </span>
                                        </td>
                                        <td>{{ $record->created_at->format('M d, Y') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">No records found</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="mt-3">
                        {{ $records->links() }}
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

@section('scripts')
<script>
    const sidebar = document.querySelector('.sidebar');
    const mainContent = document.getElementById('main-content');

    if (sidebar) {
        sidebar.addEventListener('mouseenter', () => {
            mainContent.style.marginLeft = 'var(--sidebar-expanded)';
        });
        sidebar.addEventListener('mouseleave', () => {
            mainContent.style.marginLeft = 'var(--sidebar-collapsed)';
        });
    }
</script>
@endsection
