<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>MediSync | Schedule</title>

    <!-- Styles -->
    <link rel="stylesheet" href="css/schedule.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@600;700&family=Open+Sans:wght@400;500&display=swap" rel="stylesheet">

    <!-- FullCalendar -->
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/main.min.css" rel="stylesheet">
</head>
<body>

<!-- Sidebar -->
<aside class="sidebar" id="sidebar">
    <div class="sidebar-logo">
        <img src="images/logo.png" alt="Logo">
        <span class="sidenav-text">MediSync</span>
    </div>
    <ul class="sidebar-menu">
        <li><a href="http://med-reminder.test/dashboard"><i class="fas fa-home"></i> <span class="label">Dashboard</span></a></li>
        <li><a href="http://med-reminder.test/schedule"><i class="fas fa-calendar"></i> <span class="label">Schedule</span></a></li>
        <li><a href="http://med-reminder.test/medications"><i class="fas fa-pills"></i> <span class="label">Medications</span></a></li>
        <li><a href="http://med-reminder.test/profile"><i class="fas fa-user"></i> <span class="label">Profile</span></a></li>
    </ul>
</aside>

<!-- Top Navbar -->
<header class="top-navbar">
    <div class="logo-container">
        <img src="images/logo.png" alt="Logo">
        <span class="logo-text">MediSync</span>
    </div>
</header>

<!-- Main Content -->
<div class="main-content">
    <div class="dashboard-wrapper">

     <h1>Schedule</h1>
        <!-- Page Header -->
        <div class="page-header">
    <div class="search-wrapper">
        <div class="spacer"></div>
        <input type="text" id="searchBar" placeholder="Search by patient name...">
        <input type="date" id="filterDate">
    </div>
    <button id="addScheduleBtn" class="btn-primary">+ Add Schedule</button>
</div>


        <!-- Calendar -->
        <div id="calendar-wrapper">
            <div id="calendar"></div>
        </div>

        <!-- Today's Schedules -->
        <div class="today-schedule">
            <h2>Today's Schedules</h2>
            <div id="todayCards" class="schedule-cards"></div>
        </div>

        <!-- Missed Schedules -->
        <div class="missed-schedule">
            <h2>Missed Schedules</h2>
            <div id="missedCards" class="schedule-cards"></div>
        </div>

        <!-- All Schedules -->
        <h2>ALL SCHEDULES</h2>
        <div id="scheduleCards" class="schedule-cards"></div>

    </div>
</div>

<!-- Schedule Modal -->
<div id="scheduleModal" class="modal">
  <div class="modal-content">
    <h2 id="modalTitle">+ Add Schedule</h2>
   <form id="scheduleForm">
    <input type="hidden" id="scheduleId">

    <label>Patient Name:</label>
    <input type="text" id="patientName" required>

    <label>Date:</label>
    <input type="date" id="scheduleDate" required>

    <label>Time:</label>
    <input type="time" id="scheduleTime" required>

    <label>Notes:</label>
    <input type="text" id="scheduleNotes">

    <label>Recurrence:</label>
    <select id="scheduleRecurrence">
        <option value="none">None</option>
        <option value="daily">Daily</option>
        <option value="weekly">Weekly</option>
        <option value="monthly">Monthly</option>
    </select>

    <div class="modal-actions">
        <button type="submit" class="btn-primary">Save</button>
        <button type="button" id="cancelBtn" class="btn-delete">Cancel</button>
    </div>
</form>
  </div>
</div>


<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>
<script src="js/scheds.js"></script>

</body>
</html>