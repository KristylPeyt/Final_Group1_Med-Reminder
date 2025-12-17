@extends('layouts')

@section('title', 'Medications')

@section('css')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<link href="{{ asset('css/admin-dash.css') }}" rel="stylesheet">
@endsection

@section('content')
<div class="d-flex">

    <!-- ================= Sidebar ================= -->
    @include('admin.partials.sidebar')

    <!-- ================= Main Content ================= -->
    <div class="main-content">

        <!-- Page Header -->
        <div class="page-header">
            <h1>Medications</h1>
            <a href="{{ route('admin.medications.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add Medication
            </a>
        </div>

        <!-- Page Content -->
        <div class="container-fluid mt-3">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th>User</th>
                                    <th>Medication</th>
                                    <th>Dosage</th>
                                    <th>Frequency</th>
                                    <th>Start Date</th>
                                    <th>End Date</th>
                                    <th>Status</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($medications as $med)
                                    <tr>
                                        <td>{{ $med->user->name ?? 'N/A' }}</td>
                                        <td>{{ $med->name }}</td>
                                        <td>{{ $med->dose }}</td>
                                        <td>{{ $med->frequency }}</td>
                                        <td>{{ \Carbon\Carbon::parse($med->start_date)->format('M d, Y') }}</td>
                                        <td>{{ \Carbon\Carbon::parse($med->end_date)->format('M d, Y') }}</td>
                                        <td>
                                            @if($med->taken)
                                                <span class="badge bg-success">Taken</span>
                                            @else
                                                <span class="badge bg-danger">Not Taken</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <a href="{{ route('admin.medications.edit', $med->id) }}" class="btn btn-sm btn-warning mb-1">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('admin.medications.destroy', $med->id) }}" method="POST" class="d-inline"
                                                onsubmit="return confirm('Are you sure you want to delete this medication?');">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-danger mb-1"><i class="fas fa-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center text-muted">No medication records found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-center mt-3">
                        {{ $medications->links() }}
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
    const mainContent = document.querySelector('.main-content');

    sidebar.addEventListener('mouseenter', () => {
        mainContent.style.marginLeft = 'var(--sidebar-expanded)';
    });

    sidebar.addEventListener('mouseleave', () => {
        mainContent.style.marginLeft = 'var(--sidebar-collapsed)';
    });
</script>
@endsection
