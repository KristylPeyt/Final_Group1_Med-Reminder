document.addEventListener('DOMContentLoaded', () => {
    const $ = id => document.getElementById(id);

    // ------------------------- Elements -------------------------
    const elements = {
        darkModeToggle: $('darkModeToggle'),
        openEditModal: $('openEditModal'),
        editModal: $('editModal'),
        closeEditModal: $('closeEditModal'),
        saveProfile: $('saveProfile'),
        displayName: $('displayName'),
        displayEmail: $('displayEmail'),
        avatarImg: $('avatarImg'),
        uploadPic: $('uploadPic'),
        changePicBtn: $('changePicBtn'),
        deletePicBtn: $('deletePicBtn'),
        activityList: $('activityList'),
        logoutBtn: $('logoutBtn'),
        deleteAccountBtn: $('deleteAccountBtn'),
        confirmDelete: $('confirmDelete'),
        hydrationGoal: $('hydrationGoal'),
        updateNameBtn: $('updateNameBtn'),
        modals: {
            medicalModal: $('medicalModal'),
            passwordModal: $('passwordModal'),
            deleteModal: $('deleteModal'),
        }
    };

    // ------------------------- Storage Helpers -------------------------
    const storage = {
        profile: () => JSON.parse(localStorage.getItem('profile') || '{}'),
        saveProfile: data => localStorage.setItem('profile', JSON.stringify(data)),
        activity: () => JSON.parse(localStorage.getItem('activity') || '[]'),
        saveActivity: arr => localStorage.setItem('activity', JSON.stringify(arr)),
        addActivity: msg => {
            const arr = storage.activity();
            arr.unshift(`${msg} - ${new Date().toLocaleString()}`);
            storage.saveActivity(arr);
            renderActivity(arr);
        }
    };

    // ------------------------- Render Functions -------------------------
    const renderActivity = arr => {
        elements.activityList.innerHTML = arr.length
            ? arr.map(item => `<li>${item}</li>`).join('')
            : '<li>No recent activity.</li>';
    };

    const populateUI = data => {
    // Name & email
    elements.displayName.textContent = data.full_name || 'Your Name';
    elements.displayEmail.textContent = data.email || 'your-email@example.com';

    // Other profile fields
    ['birthday','contact','address','weight','height','allergies','conditions'].forEach(id => {
        const el = $(id);
        if (el) el.textContent = data[id] || 'Not set';
    });

    // ✅ AGE (calculated, not stored)
    const ageEl = $('age');
    if (ageEl) {
        const age = calculateAge(data.birthday);
        ageEl.textContent = age !== null ? age : 'Not set';
    }

    // Hydration
    elements.hydrationGoal.textContent =
        data.hydration_goal ? data.hydration_goal + ' cups/day' : 'Not set';

    // Avatar
    if (data.avatar_url) elements.avatarImg.src = data.avatar_url;

    renderActivity(storage.activity());
};


    const calculateAge = birthday => {
        if(!birthday) return null;
        const birth = new Date(birthday), today = new Date();
        let age = today.getFullYear() - birth.getFullYear();
        const m = today.getMonth() - birth.getMonth();
        if(m < 0 || (m === 0 && today.getDate() < birth.getDate())) age--;
        return age;
    };

    const openModal = modal => modal && (modal.style.display = 'flex');
    const closeModal = modal => modal && (modal.style.display = 'none');

    // ------------------------- Initialize Profile -------------------------
    const loadProfile = () => {
        populateUI(storage.profile());
        // Load hydration goal from localStorage if available
        const savedGoal = localStorage.getItem('hydrationGoal');
        if(savedGoal) elements.hydrationGoal.textContent = savedGoal + ' cups/day';
    };

    // ------------------------- Dark Mode -------------------------
    if(elements.darkModeToggle) {
        const mode = localStorage.getItem('darkMode') === 'on';
        elements.darkModeToggle.checked = mode;
        if(mode) document.body.classList.add('dark');

        elements.darkModeToggle.addEventListener('change', () => {
            const on = elements.darkModeToggle.checked;
            document.body.classList.toggle('dark', on);
            localStorage.setItem('darkMode', on ? 'on' : 'off');
            storage.addActivity('Toggled dark mode');
        });
    }

    // ------------------------- Profile Picture -------------------------
    if(elements.changePicBtn && elements.uploadPic) {
        elements.changePicBtn.addEventListener('click', () => elements.uploadPic.click());
    }

    if(elements.uploadPic) elements.uploadPic.addEventListener('change', function() {
        const file = this.files[0];
        if(!file) return;
        const reader = new FileReader();
        reader.onload = e => {
            elements.avatarImg.src = e.target.result;
            const profile = storage.profile();
            profile.avatar_url = e.target.result;
            storage.saveProfile(profile);
            storage.addActivity('Updated profile picture');
        };
        reader.readAsDataURL(file);
    });

    if(elements.deletePicBtn) elements.deletePicBtn.addEventListener('click', () => {
        if(confirm("Remove your profile picture?")) {
            elements.avatarImg.src = "/images/default-avatar.png";
            const profile = storage.profile();
            profile.avatar_url = '';
            storage.saveProfile(profile);
            storage.addActivity('Deleted profile picture');
        }
    });

    // ------------------------- Edit Profile -------------------------
    const editProfile = () => {
        const profile = storage.profile();
        ['FullName','Email','Birthday','Contact','Address'].forEach(id => {
            const input = $('input' + id);
            if(input) input.value = profile[id.toLowerCase()] || '';
        });
        openModal(elements.editModal);
    };

    if(elements.openEditModal) elements.openEditModal.addEventListener('click', editProfile);
    if(elements.closeEditModal) elements.closeEditModal.addEventListener('click', () => closeModal(elements.editModal));
    if(elements.saveProfile) elements.saveProfile.addEventListener('click', () => {
    const profile = storage.profile();

    profile.full_name = $('inputFullName').value;
    profile.email     = $('inputEmail').value;
    profile.birthday  = $('inputBirthday').value;
    profile.contact   = $('inputContact').value;
    profile.address   = $('inputAddress').value;

    storage.saveProfile(profile);
    populateUI(profile);
    storage.addActivity('Updated profile');
    closeModal(elements.editModal);
});

const nameInput = document.getElementById('inputFullName');

if (nameInput) {
    nameInput.addEventListener('input', () => {
        const fullName = nameInput.value.trim();

        // Update name immediately
        elements.displayName.textContent = fullName || 'Your Name';

        // Optionally update email instantly
        elements.displayEmail.textContent = fullName
            ? fullName.toLowerCase().replace(/\s+/g, '') + '@gmail.com'
            : 'your-email@example.com';
    });
}

    // ------------------------- Password -------------------------
    const changePassword = () => openModal(elements.modals.passwordModal);
    const savePassword = () => {
        storage.addActivity('Password changed');
        closeModal(elements.modals.passwordModal);
        alert('Password changed successfully!');
    };
    if($('changePasswordBtn')) $('changePasswordBtn').addEventListener('click', changePassword);
    if($('savePassword')) $('savePassword').addEventListener('click', savePassword);
    if($('closePasswordModal')) $('closePasswordModal').addEventListener('click', () => closeModal(elements.modals.passwordModal));

    // ------------------------- Delete Account -------------------------
    if(elements.deleteAccountBtn) elements.deleteAccountBtn.addEventListener('click', () => openModal(elements.modals.deleteModal));
    if(elements.confirmDelete) elements.confirmDelete.addEventListener('click', () => {
        localStorage.clear();
        storage.addActivity('Account deleted');
        alert('Account deleted! Redirecting to login.');
        window.location.href = '/login';
    });
    if($('closeDeleteModal')) $('closeDeleteModal').addEventListener('click', () => closeModal(elements.modals.deleteModal));

    // ------------------------- Logout -------------------------
    if(elements.logoutBtn) elements.logoutBtn.addEventListener('click', () => {
        alert('Logging out...');
        window.location.href = '/login';
    });

    // ------------------------- Close modals on outside click -------------------------
    window.addEventListener('click', e => {
        Object.values(elements.modals).forEach(m => { if(e.target === m) closeModal(m); });
    });

    // ------------------------- Sidebar Hover -------------------------
    document.querySelectorAll('.sidebar .sidebar-content a').forEach(link => {
        link.addEventListener('mouseenter', () => {
            document.querySelectorAll('.sidebar .sidebar-content a').forEach(l => l.classList.remove('hovered'));
            link.classList.add('hovered');
        });
        link.addEventListener('mouseleave', () => link.classList.remove('hovered'));
    });

    // ------------------------- Initialize -------------------------
    loadProfile();
});
