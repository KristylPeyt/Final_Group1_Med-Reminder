@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="d-flex">

    <!-- Sidebar -->
    @include('admin.partials.sidebar')

    <!-- Main Content -->
    <div class="flex-grow-1" style="margin-left: var(--sidebar-collapsed); transition: margin-left 0.3s ease;">

        <!-- Navbar -->
        <nav class="navbar navbar-expand-lg navbar-light border-bottom shadow-sm fixed-top">
            <div class="container-fluid">
                <span class="navbar-brand">Admin Dashboard</span>
                <div class="d-flex gap-2 ms-auto">
                    <a href="{{ route('dashboard') }}" class="btn btn-outline-success">
                        <i class="fas fa-home me-1"></i> User Dashboard
                    </a>
                    <a href="{{ route('profile.index') }}" class="btn btn-outline-primary">
                        <i class="fas fa-user-circle"></i>
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger">
                            <i class="fas fa-sign-out-alt"></i>
                        </button>
                    </form>
                </div>
            </div>
        </nav>

        <!-- Dashboard Stats -->
        <div class="container-fluid mt-5 pt-4">
            <h1 class="mb-4">Dashboard Overview</h1>
            <div class="row g-4">
                <div class="col-md-3">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">Total Users</h5>
                            <p class="card-text fs-4">{{ $totalUsers ?? 0 }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">Total Medications</h5>
                            <p class="card-text fs-4">{{ $totalMedications ?? 0 }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">Total Records</h5>
                            <p class="card-text fs-4">{{ $totalRecords ?? 0 }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">Pending Medications</h5>
                            <p class="card-text fs-4">{{ $pendingMedications ?? 0 }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Latest Medications Table -->
        <div class="container-fluid mt-5">
            <h2>Latest Medications</h2>
            <div class="table-responsive">
                <table class="table table-bordered" id="adminMedicationsTable">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Name</th>
                            <th>Dosage</th>
                            <th>Frequency</th>
                            <th>Time</th>
                            <th>Note</th>
                            <th>Scheduled</th>
                        </tr>
                    </thead>
                    <tbody id="adminMedicationsBody">
                        @foreach($medications as $med)
                        <tr>
                            <td>{{ $med->user?->name ?? 'N/A' }}</td>
                            <td>{{ $med->name }}</td>
                            <td>{{ $med->dosage }}</td>
                            <td>{{ $med->frequency ?? '' }}</td>
                            <td>{{ $med->time }}</td>
                            <td>{{ $med->notes ?? '' }}</td>
                            <td>{{ \Carbon\Carbon::parse($med->schedule)->format('Y-m-d') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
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

    sidebar.addEventListener('mouseenter', () => {
        mainContent.style.marginLeft = 'var(--sidebar-expanded)';
    });

    sidebar.addEventListener('mouseleave', () => {
        mainContent.style.marginLeft = 'var(--sidebar-collapsed)';
    });
</script>

<!-- Pusher + Laravel Echo for real-time medications -->
<script src="https://js.pusher.com/7.2/pusher.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/laravel-echo@1.14.0/dist/echo.iife.js"></script>

<script>
    window.Pusher = Pusher;
    window.Echo = new Echo({
        broadcaster: 'pusher',
        key: '{{ env("PUSHER_APP_KEY") }}',
        cluster: '{{ env("PUSHER_APP_CLUSTER") }}',
        forceTLS: true
    });

    Echo.channel('admin-medications')
        .listen('.medication.created', (e) => {
            const med = e.medication;
            const tbody = document.getElementById('adminMedicationsBody');

            const row = document.createElement('tr');
            row.innerHTML = `
                <td>${med.user.name}</td>
                <td>${med.name}</td>
                <td>${med.dosage}</td>
                <td>${med.frequency || ''}</td>
                <td>${med.time}</td>
                <td>${med.notes || ''}</td>
                <td>${med.schedule}</td>
            `;
            tbody.prepend(row);
        });
</script>
@endsection
