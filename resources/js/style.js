const dashboard = document.getElementById('dashboard');
const medForm = document.getElementById('medForm');
const nextDose = document.getElementById('nextDose');
const countdown = document.getElementById('countdown');
const pointsEl = document.getElementById('points');
const themeToggle = document.getElementById('themeToggle');

let medications = [];
let points = 0;

// Theme toggle
themeToggle.addEventListener('click', () => {
    document.body.classList.toggle('dark');
    themeToggle.textContent = document.body.classList.contains('dark') ? '☀️' : '🌙';
});

// Show/hide form
function showForm() {
    medForm.style.display = medForm.style.display === 'block' ? 'none' : 'block';
}

// Add medication
function addMedication(event) {
    event.preventDefault();
    
    const med = {
        name: document.getElementById('medName').value,
        dosage: document.getElementById('dosage').value,
        time: document.getElementById('time').value,
        notes: document.getElementById('notes').value,
        taken: false
    };

    medications.push(med);
    renderMedications();
    medForm.reset();
    medForm.style.display = 'none';
    updateNextDose();
}

// Render medication cards
function renderMedications() {
    dashboard.innerHTML = '';
    medications.forEach((med, index) => {
        const card = document.createElement('div');
        card.className = 'med-card ' + getTimeClass(med.time);
        card.innerHTML = `
            <h2>${med.name}</h2>
            <p>Dosage: ${med.dosage}</p>
            <p>Time: ${med.time}</p>
            <p>${med.notes}</p>
            <button onclick="toggleTaken(${index})" class="add-med">${med.taken ? 'Taken ✅' : 'Mark Taken'}</button>
            <button onclick="deleteMedication(${index})" class="add-med">Delete ❌</button>
        `;
        dashboard.appendChild(card);
    });
}

// Delete medication
function deleteMedication(index) {
    medications.splice(index, 1);
    renderMedications();
    updateNextDose();
}

// Toggle taken status and add points
function toggleTaken(index) {
    medications[index].taken = !medications[index].taken;
    if (medications[index].taken) points += 10;
    else points -= 10;
    pointsEl.textContent = points;
    renderMedications();
}

// Determine card color by time
function getTimeClass(time) {
    const hour = Number(time.split(':')[0]);
    if (hour >= 6 && hour < 12) return 'morning';
    if (hour >= 12 && hour < 17) return 'afternoon';
    if (hour >= 17 && hour < 21) return 'evening';
    return 'night';
}

// Next dose countdown & notification
function updateNextDose() {
    if (medications.length === 0) {
        countdown.textContent = 'No medications scheduled';
        return;
    }

    const now = new Date();
    let nextMed = null;
    let minDiff = Infinity;

    medications.forEach(med => {
        const [hours, minutes] = med.time.split(':').map(Number);
        let medTime = new Date();
        medTime.setHours(hours, minutes, 0, 0);
        if (medTime < now) medTime.setDate(medTime.getDate() + 1);
        const diff = medTime - now;
        if (diff < minDiff && !med.taken) {
            minDiff = diff;
            nextMed = med;
        }
    });

    if (!nextMed) {
        countdown.textContent = 'All doses taken!';
        return;
    }

    const diffSeconds = Math.floor(minDiff / 1000);
    const hrs = String(Math.floor(diffSeconds / 3600)).padStart(2,'0');
    const mins = String(Math.floor((diffSeconds % 3600) / 60)).padStart(2,'0');
    const secs = String(diffSeconds % 60).padStart(2,'0');
    countdown.textContent = `${hrs}:${mins}:${secs}`;

    // Notification
    if (minDiff < 60000) { // less than 1 min
        if (Notification.permission === 'granted') {
            new Notification(`Time to take ${nextMed.name} (${nextMed.dosage})`);
        }
    }
}

setInterval(updateNextDose, 1000);

// Request notification permission
if ('Notification' in window && Notification.permission !== 'granted') {
    Notification.requestPermission();
}
