<nav class="sidebar">
    <div class="sidebar-logo">
        <img src="{{ asset('images/logo.png') }}" alt="Logo">
        <span class="sidenav-text">Admin Panel</span>
    </div>
    <ul class="nav flex-column mt-3 w-100">
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                <i class="fas fa-tachometer-alt"></i>
                <span class="sidenav-text">Dashboard</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">
                <i class="fas fa-users"></i>
                <span class="sidenav-text">Users</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.medications.*') ? 'active' : '' }}" href="{{ route('admin.medications.index') }}">
                <i class="fas fa-pills"></i>
                <span class="sidenav-text">Medications</span>
            </a>
        </li>
        <!-- <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.record.*') ? 'active' : '' }}" href="{{ route('admin.record.index') }}">
                <i class="fas fa-file-alt"></i>
                <span class="sidenav-text">Records</span>
            </a>
        </li> -->
        <!-- <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.record.pending') ? 'active' : '' }}" href="{{ route('admin.record.pending') }}">
                <i class="fas fa-clock"></i>
                <span class="sidenav-text">Pending</span>
            </a>
        </li> -->
    </ul>
</nav> 
