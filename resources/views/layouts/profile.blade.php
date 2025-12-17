
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Page</title>
    <link rel="stylesheet" href="/css/prof.css">
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@600;700&family=Open+Sans:wght@400;500&display=swap" rel="stylesheet">
    <meta name="csrf-token" content="WUzRECUIUu2y49Fles3Vp9eVZ1ePZMd37ti3j1WW">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/js/all.min.js"></script>

</head>
<body class="light">

    <!-- TOP NAV -->
    <header class="top-navbar">
        <div class="logo-container">
            <img src="http://med-reminder.test/images/logo.png" alt="Logo">
            <span class="logo-text">MediSync</span>
        </div>
        
    </header>

    <!-- SIDEBAR -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-logo">
            <img src="http://med-reminder.test/images/logo.png" alt="Logo">
             <span class="sidenav-text">MediSync</span>
        </div>
        <ul class="sidebar-menu">
            <li><a href="http://med-reminder.test/dashboard"><i class="fas fa-home"></i> <span class="label">Dashboard</span></a></li>
            <li><a href="http://med-reminder.test/schedule"><i class="fas fa-calendar"></i> <span class="label">Schedule</span></a></li>
            <li><a href="http://med-reminder.test/medications"><i class="fas fa-pills"></i> <span class="label">Medications</span></a></li>
            <li><a href="http://med-reminder.test/profile"><i class="fas fa-user"></i> <span class="label">Profile</span></a></li>
        </ul>
    </aside>

    <!-- MAIN PROFILE CONTENT -->
    <main class="main-content">

        <!-- PROFILE HEADER -->
        <section class="profile-header">
            <div class="avatar-container">
                <img id="avatarImg" src="http://med-reminder.test/images/default-avatar.png" class="avatar">

                <!-- BUTTONS BELOW THE PIC -->
                <div class="avatar-buttons">
                    <button id="changePicBtn" class="change-pic-btn">Change</button>
                    <button id="deletePicBtn" class="delete-pic-btn">Delete</button>
                </div>

                <input type="file" id="uploadPic" accept="image/*" hidden>
            </div>
        
            <div class="profile-info">
    <h2 id="displayName" class="profile-name">Your Name</h2>
    <p id="displayEmail" class="profile-email">your-email@example.com</p>
    <button id="openEditModal" class="edit-btn small">Edit Profile</button>
</div>

        </section>
        

        <div class="card-row">
        <!-- PERSONAL INFO -->
        <section class="profile-details card">
            <h2>Personal Information</h2>
            <!-- <p><strong>Full Name:</strong> <span id="displayName">Your Name</span></p> -->
            <p><strong>Birthday:</strong> <span id="birthday">Not set</span></p>
            <p><strong>Age:</strong> <span id="age"></span></p>
            <p><strong>Contact Number:</strong> <span id="contact">Not set</span></p>
            <p><strong>Address:</strong> <span id="address">Not set</span></p>
        </section>

        <!-- MEDICAL INFO -->
        <section class="medical card">
            <h2>Medical Information</h2>
            <p><strong>Weight:</strong> <span id="weight">Not set</span></p>
            <p><strong>Height:</strong> <span id="height">Not set</span></p>
            <p><strong>Allergies:</strong> <span id="allergies">None</span></p>
            <p><strong>Medical Conditions:</strong> <span id="conditions">None</span></p>
            <button id="openMedicalModal" class="edit-btn small">Edit Medical Info</button>
        </section>

        <!-- ADDITIONAL HEALTH FEATURES -->
        <section class="extra-features card">
            <h2>Additional Health Features</h2>

            <div class="feature-block">
                <h3>Emergency Contacts</h3>
                <ul id="emergencyList"></ul>
                <button id="addEmergencyBtn" class="edit-btn small">Add Contact</button>
            </div> 

            <div class="feature-block">
                <h3>BMI Calculator</h3>
                <p><strong>Your BMI:</strong> <span id="bmiValue">Not calculated</span></p>
                <button id="openBmiModal" class="edit-btn small">Calculate BMI</button>
            </div>

            <div class="feature-block">
                <h3>Health Summary</h3>
                <p><strong>Daily Hydration Goal:</strong> <span id="hydrationGoal">Not set</span></p>
                <button id="openHydrationModal" class="edit-btn small">Set Hydration Goal</button>
            </div>
        </section> 

        <!-- ACCOUNT SECURITY -->
        <section class="security card">
            <h2>Account Security</h2>
            <button class="security-btn edit-btn small" id="changePasswordBtn">Change Password</button>
            <button class="security-btn delete-btn small" id="deleteAccountBtn">Delete Account</button>
        </section>

        <!-- PREFERENCES 
        <section class="preferences card">
            <h2>Preferences</h2>
            <label><input type="checkbox" id="darkModeToggle"> Enable Dark Mode</label><br>
            <label><input type="checkbox" id="emailNotify"> Email Notifications</label><br>
            <label><input type="checkbox" id="smsNotify"> SMS Reminders</label><br>
            <label><input type="checkbox" id="healthNotify"> Health Tips Notifications</label>
        </section> -->

        <!-- RECENT ACTIVITY -->
        <section class="activity card">
            <h2>Recent Activity</h2>
            <ul id="activityList">
                <li>No recent activity.</li>
            </ul>
        </section> 
    </main>
</div>

    <!-- -------------------- MODALS -------------------- -->
    <!-- Edit Profile Modal -->
    <div class="modal" id="editModal">
        <div class="modal-content">
            <h3>Edit Profile Information</h3>
            <label>Name: <input type="text" id="inputFullName"></label>
            <label>Email: <input type="email" id="inputEmail"></label>
            <label>Birthday: <input type="date" id="inputBirthday"></label>
            <label>Contact Number: <input type="text" id="inputContact"></label>
            <label>Address: <input type="text" id="inputAddress"></label>
            <div class="modal-actions">
                <button class="save-btn" id="saveProfile">Save</button>
                <button class="close-btn" id="closeEditModal">Cancel</button>
            </div>
        </div>
    </div>

    <!-- Medical Modal -->
    <div class="modal" id="medicalModal">
        <div class="modal-content">
            <h3>Edit Medical Information</h3>
            <label>Weight (kg): <input type="number" id="inputWeight" placeholder="Weight"></label>
            <label>Height (cm): <input type="number" id="inputHeight" placeholder="Height"></label>
            <label>Allergies: <textarea id="inputAllergies" placeholder="Allergies"></textarea></label>
            <label>Medical Conditions: <textarea id="inputConditions" placeholder="Conditions"></textarea></label>
            <div class="modal-actions">
                <button class="save-btn" id="saveMedical">Save</button>
                <button class="close-btn" id="closeMedicalModal">Cancel</button>
            </div>
        </div>
    </div>

    <!-- Password Modal -->
    <div class="modal" id="passwordModal">
        <div class="modal-content">
            <h3>Change Password</h3>
            <label>Current Password: <input type="password" id="currentPass"></label>
            <label>New Password: <input type="password" id="newPass"></label>
            <label>Confirm New Password: <input type="password" id="confirmPass"></label>
            <div class="modal-actions">
                <button class="save-btn" id="savePassword">Update Password</button>
                <button class="close-btn" id="closePasswordModal">Cancel</button>
            </div>
        </div>
    </div>

    <!-- Delete Account Modal -->
    <div class="modal" id="deleteModal">
        <div class="modal-content">
            <h3>Delete Account</h3>
            <p>Are you sure you want to delete your account? This action cannot be undone.</p>
            <div class="modal-actions">
                <button class="delete-btn" id="confirmDelete">Delete</button>
                <button class="close-btn" id="closeDeleteModal">Cancel</button>
            </div>
        </div>
    </div> 

     <!-- Emergency Contact Modal -->
    <div id="emergencyModal" class="modal">
    <div class="modal-content">
        <h3>Add Emergency Contact</h3>
        <label>Name: <input type="text" id="emergencyName" placeholder="Name"></label>
        <label>Phone Number: <input type="text" id="emergencyPhone" placeholder="Phone Number"></label>
        <div class="modal-actions">
            <button id="emergencySave" class="save-btn small">Save</button>
            <button id="emergencyClose" class="close-btn edit-btn small">Cancel</button>
        </div>
    </div>
</div>

<!-- BMI Modal -->
<div id="bmiModal" class="modal">
  <div class="modal-content">
    <h2>Calculate BMI</h2>
    <label>Weight: <input type="number" id="bmiWeight" placeholder="Weight (kg)"></label>
    <label>Height: <input type="number" id="bmiHeight" placeholder="Height (cm)"></label>
    <button id="bmiSave" class="save-btn edit-btn small">Calculate</button>
    <button id="cancelBmiBtn" class="close-btn edit-btn small">Cancel</button>
  </div>
</div>

<!-- Hydration Goal Modal -->
<div id="hydrationModal" class="modal">
  <div class="modal-content">
    <h2>Set Hydration Goal</h2>
    <label>Cups per Day: <input type="text" id="hydrationInput" placeholder="Cups per day"></label>
    <button id="hydrationSave" class="save-btn edit-btn small">Set Goal</button>
    <button id="cancelHydrationBtn" class="close-btn edit-btn small">Cancel</button>
  </div>
</div>


    <script src="/js/profs.js"></script>
    <script src ="js/mods.js"></script>
</body>
</html>
