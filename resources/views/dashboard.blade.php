<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <!-- Font Awesome -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
   <!-- Google Fonts: Inter for body, Montserrat for headings -->
   <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@600;700&family=Open+Sans:wght@400;500&display=swap" rel="stylesheet">

    <!-- FullCalendar -->
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/main.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/dashy.css') }}"> 
</head>
<body>
    
     <!-- Top Navbar -->
   <header class="top-navbar d-flex justify-content-between align-items-center px-3 py-2 shadow-sm">
    <div class="logo-container d-flex align-items-center gap-2">
        <img src="{{ asset('images/logo.png') }}" alt="Logo" height="40">
        <span class="logo-text">MediSync</span>
    </div>

   <div class="nav-right">
    @auth
        @if(auth()->user()->role === 'admin')
            <a href="{{ route('admin.dashboard') }}" class="admin-link">
                Admin Dashboard
            </a>
        @endif

        <a href="{{ route('logout') }}"
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
           class="logout-btn">
           Logout
        </a>

        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
            @csrf
        </form>
    @endauth
</div>
</header>
        
   
    <div class="main-content">
    <h1>Dashboard</h1>

    <!-- Page Cards -->
    <div class="pages-container">

        <a href="http://med-reminder.test/dashboard" class="page-card">
            <div class="icon-container"><i class="fas fa-home"></i></div>
            <span class="page-name">Dashboard</span>
        </a>

        <a href="http://med-reminder.test/schedule" class="page-card">
            <div class="icon-container"><i class="fas fa-calendar"></i></div>
            <span class="page-name">Schedule</span>
        </a>

        <a href="http://med-reminder.test/medications" class="page-card">
            <div class="icon-container"><i class="fas fa-pills"></i></div>
            <span class="page-name">Medications</span>
        </a>

        <a href="http://med-reminder.test/profile" class="page-card">
            <div class="icon-container"><i class="fas fa-user"></i></div>
            <span class="page-name">Profile</span>
        </a>
    </div>

    <!-- Stats Cards 
        <div class="stats-container">
    <a href="http://med-reminder.test/medications" class="stat-card">
        <h2>Today's Medications</h2>
        <p>{{ $todaysMedications }}</p>
    </a>

          <a href="http://med-reminder.test/medications" class="stat-card">
        <h2>Missed Medications</h2>
        <p>{{ $missedMedications }}</p>
    </a>
        
    <a href="http://med-reminder.test/medications" class="stat-card">
        <h2>Completed</h2>
        <p>{{ $completedMedications }}</p>
    </a>
</div> -->

   <!-- Calendar -->
        <div id="calendar-wrapper">
            <div id="calendar"></div>
        </div> 

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>
    <script src="{{ asset('js/dashy.js') }}"></script>
</body>
</html>
