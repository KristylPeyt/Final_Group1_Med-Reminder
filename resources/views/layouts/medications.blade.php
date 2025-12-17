<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Medications Page</title>

<link rel="stylesheet" href="/css/medication.css">
<link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@600;700&family=Open+Sans:wght@400;500&display=swap" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/js/all.min.js" crossorigin="anonymous"></script>

<body>

<!-- Top Navbar -->
<header class="top-navbar">
    <div class="logo-container">
        <img src="images/logo.png" alt="Logo">
        <span class="logo-text">MediSync</span>
    </div>
</header>

<!-- Sidebar -->
<aside class="sidebar">
    <div class="sidebar-logo">
        <img src="images/logo.png" alt="Logo">
        <span class="sidenav-text">MediSync</span>
    </div>
    <ul>
       <li><a href="http://med-reminder.test/dashboard"><i class="fas fa-home"></i> <span class="label">Dashboard</span></a></li>
            <li><a href="http://med-reminder.test/schedule"><i class="fas fa-calendar"></i> <span class="label">Schedule</span></a></li>
            <li><a href="http://med-reminder.test/medications"><i class="fas fa-pills"></i> <span class="label">Medications</span></a></li>
            <!-- <li><a href="http://med-reminder.test/reminders"><i class="fas fa-bell"></i> <span class="label">Reminders</span></a></li> -->
            <li><a href="http://med-reminder.test/profile"><i class="fas fa-user"></i> <span class="label">Profile</span></a></li>
    </ul>
</aside>
    

<div class="page-container">
    <div class="main-content">
        <div class="header-search-wrapper">
            <h1>Medications</h1>
            <div class="search-bar">
                <input type="text" id="searchInput" placeholder="Search medications...">
            </div>
            <button id="addMedicationBtn" class="btn-primary">+ Add Medication</button>
        </div>

        <div class="table-wrapper">
            <table class="medications-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Dosage</th>
                        <th>Frequency</th>
                        <th>Time</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Note</th>
                        <th>Remaining</th>
                        <!-- <th>Refill Alert</th> -->
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="medicationsBody"></tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal" id="medicationModal">
    <div class="modal-content">
        <!-- <button class="close-btn">&times;</button> -->
        <input type="text" id="medName" placeholder="Medication Name">
        <input type="text" id="medDosage" placeholder="Dosage">
        <input type="text" id="medFrequency" placeholder="Frequency">
        <input type="time" id="medTime">
        <input type="date" id="medStartDate">
        <input type="date" id="medEndDate">
        <input type="text" id="medNote" placeholder="Note">
        <input type="number" id="medRemaining" placeholder="Remaining Pills">
       <!-- <input type="number" id="medRefill" placeholder="Refill Alert"> -->
        <div class="modal-actions">
            <button class="btn-primary" id="saveMedBtn">Save</button>
            <button class="btn-cancel" id="closeModalBtn">Cancel</button>
        </div>
    </div>
</div>

<script src="/js/meds.js"></script>
</body>
</html>