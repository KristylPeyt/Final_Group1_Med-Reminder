document.addEventListener('DOMContentLoaded', () => {
    const $ = id => document.getElementById(id);

    // ----------------- Emergency Contacts -----------------
    const emergencyModal = $('emergencyModal');
    const addEmergencyBtn = $('addEmergencyBtn');
    const cancelEmergencyBtn = $('emergencyClose') || $('cancelEmergencyBtn');
    const emergencySave = $('emergencySave');
    const emergencyList = $('emergencyList');
    const emergencyName = $('emergencyName');
    const emergencyPhone = $('emergencyPhone');

    addEmergencyBtn.addEventListener('click', () => emergencyModal.style.display = 'flex');
    cancelEmergencyBtn.addEventListener('click', () => {
        emergencyModal.style.display = 'none';
        emergencyName.value = '';
        emergencyPhone.value = '';
    });

    emergencySave.addEventListener('click', () => {
        const name = emergencyName.value.trim();
        const phone = emergencyPhone.value.trim();
        if(!name || !phone) return alert('Fill all fields');

        const contacts = JSON.parse(localStorage.getItem('emergencyContacts') || '[]');
        contacts.push({name, phone});
        localStorage.setItem('emergencyContacts', JSON.stringify(contacts));

        const li = document.createElement('li');
        li.textContent = `${name} — ${phone}`;
        emergencyList.appendChild(li);

        emergencyName.value = '';
        emergencyPhone.value = '';
        emergencyModal.style.display = 'none';
    });

    const savedContacts = JSON.parse(localStorage.getItem('emergencyContacts') || '[]');
    savedContacts.forEach(c => {
        const li = document.createElement('li');
        li.textContent = `${c.name} — ${c.phone}`;
        emergencyList.appendChild(li);
    });

    // ----------------- BMI -----------------
    const bmiModal = $('bmiModal');
    const openBmiBtn = $('openBmiModal');
    const bmiWeight = $('bmiWeight');
    const bmiHeight = $('bmiHeight');
    const bmiSave = $('bmiSave');
    const cancelBmiBtn = $('cancelBmiBtn');
    const bmiValue = $('bmiValue');

    // Load saved BMI, weight, height
    const savedBmi = localStorage.getItem('bmi');
    const savedWeight = localStorage.getItem('bmiWeight');
    const savedHeight = localStorage.getItem('bmiHeight');

    if (savedBmi) bmiValue.textContent = savedBmi;
    if (savedWeight) bmiWeight.value = savedWeight;
    if (savedHeight) bmiHeight.value = savedHeight;

    openBmiBtn.addEventListener('click', () => {
        bmiModal.style.display = 'flex';
        if (savedWeight) bmiWeight.value = savedWeight;
        if (savedHeight) bmiHeight.value = savedHeight;
    });

    cancelBmiBtn.addEventListener('click', () => {
        bmiModal.style.display = 'none';
        bmiWeight.value = '';
        bmiHeight.value = '';
    });

    bmiSave.addEventListener('click', () => {
        const weight = parseFloat(bmiWeight.value);
        const height = parseFloat(bmiHeight.value);

        if (!weight || !height) return alert('Fill both weight and height');

        const bmi = (weight / ((height / 100) ** 2)).toFixed(1);

        bmiValue.textContent = bmi;

        // Store data
        localStorage.setItem('bmi', bmi);
        localStorage.setItem('bmiWeight', weight);
        localStorage.setItem('bmiHeight', height);

        bmiModal.style.display = 'none';
    });


    // ----------------- Hydration -----------------
    const hydrationModal = $('hydrationModal');
    const openHydrationBtn = $('openHydrationModal');
    const cancelHydrationBtn = $('cancelHydrationBtn') || $('cancelHydrationModal');
    const hydrationInput = $('hydrationInput');
    const hydrationSave = $('hydrationSave');
    const hydrationGoal = $('hydrationGoal');

    const savedHydration = localStorage.getItem('hydrationGoal');
    if(savedHydration) hydrationGoal.textContent = savedHydration + ' cups/day';

    openHydrationBtn.addEventListener('click', () => hydrationModal.style.display = 'flex');
    cancelHydrationBtn.addEventListener('click', () => {
        hydrationModal.style.display = 'none';
        hydrationInput.value = '';
    });
    hydrationSave.addEventListener('click', () => {
        const val = parseInt(hydrationInput.value);
        if(!val || val <= 0) return alert('Enter a valid number');
        hydrationGoal.textContent = val + ' cups/day';
        localStorage.setItem('hydrationGoal', val);
        hydrationInput.value = '';
        hydrationModal.style.display = 'none';
    });

   // ------------------------- Medical Info Modal -------------------------
      // Modal and buttons
    const medicalModal = $('medicalModal');
    const openMedicalBtn = $('openMedicalModal');
    const saveMedicalBtn = $('saveMedical');
    const closeMedicalBtn = $('closeMedicalModal');

    // Open modal and pre-fill inputs
    openMedicalBtn.addEventListener('click', () => {
        const profile = JSON.parse(localStorage.getItem('profile') || '{}');
        ['Weight','Height','Allergies','Conditions'].forEach(id => {
            const input = $('input' + id);
            if(input) input.value = profile[id.toLowerCase()] || '';
        });
        medicalModal.style.display = 'flex';
    });

    // Close modal
    closeMedicalBtn.addEventListener('click', () => medicalModal.style.display = 'none');

    // Save medical info
    saveMedicalBtn.addEventListener('click', () => {
        const profile = JSON.parse(localStorage.getItem('profile') || '{}');
        ['Weight','Height','Allergies','Conditions'].forEach(id => {
            const input = $('input' + id);
            if(input) profile[id.toLowerCase()] = input.value;
        });
        localStorage.setItem('profile', JSON.stringify(profile));

        // Update UI
        ['weight','height','allergies','conditions'].forEach(id => {
            const el = $(id);
            if(el) el.textContent = profile[id] || (id === 'allergies' || id === 'conditions' ? 'None' : 'Not set');
        });

        medicalModal.style.display = 'none';
        console.log('Medical info saved!');
    });

    // Close modal on outside click
    window.addEventListener('click', e => {
        if(e.target === medicalModal) medicalModal.style.display = 'none';
    });

    // ----------------- Close modals on outside click -----------------
    window.addEventListener('click', e => {
        if(e.target === bmiModal) { bmiModal.style.display='none'; bmiWeight.value=''; bmiHeight.value=''; }
        if(e.target === hydrationModal) { hydrationModal.style.display='none'; hydrationInput.value=''; }
        if(e.target === emergencyModal) { emergencyModal.style.display='none'; emergencyName.value=''; emergencyPhone.value=''; }
    });
});
