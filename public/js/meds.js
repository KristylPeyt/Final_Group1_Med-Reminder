let medications = JSON.parse(localStorage.getItem('medications')) || [];

function renderTable(filter='') {
    const tbody = document.getElementById('medicationsBody');
    tbody.innerHTML = '';
    medications
        .filter(med => Object.values(med).some(val => String(val).toLowerCase().includes(filter.toLowerCase())))
        .forEach((med, index) => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td>${med.name}</td>
            <td>${med.dosage}</td>
            <td>${med.frequency}</td>
            <td>${med.time}</td>
            <td>${med.startDate}</td>
            <td>${med.endDate}</td>
            <td>${med.note || ''}</td>
            <td>${med.remaining || ''}</td>
            <td><button onclick="deleteMedication(${index})" class="btn-cancel">Delete</button></td>
        `;
        tbody.appendChild(tr);
       //<td>${med.refill || ''}</td>
    });
}

function saveMedications() {
    localStorage.setItem('medications', JSON.stringify(medications));
}

function deleteMedication(index) {
    medications.splice(index, 1);
    saveMedications();
    renderTable(document.getElementById('searchInput').value);
}

// Modal logic
const addBtn = document.getElementById('addMedicationBtn');
const modal = document.getElementById('medicationModal');
// const closeBtn = document.querySelector('.close-btn');
const cancelBtn = document.getElementById('closeModalBtn');
const saveBtn = document.getElementById('saveMedBtn');

addBtn.addEventListener('click', () => modal.classList.add('show'));
// closeBtn.addEventListener('click', () => modal.classList.remove('show'));
cancelBtn.addEventListener('click', () => modal.classList.remove('show'));
window.addEventListener('click', e => { if (e.target === modal) modal.classList.remove('show'); });

saveBtn.addEventListener('click', () => {
    const name = document.getElementById('medName').value;
    const dosage = document.getElementById('medDosage').value;
    const frequency = document.getElementById('medFrequency').value;
    const time = document.getElementById('medTime').value;
    const startDate = document.getElementById('medStartDate').value;
    const endDate = document.getElementById('medEndDate').value;
    const note = document.getElementById('medNote').value;
    const remaining = document.getElementById('medRemaining').value;
    // const refill = document.getElementById('medRefill').value;

    if (!name || !dosage) return alert('Please fill in at least name and dosage');

    medications.push({ name, dosage, frequency, time, startDate, endDate, note, remaining });
    saveMedications();
    renderTable(document.getElementById('searchInput').value);
    modal.classList.remove('show');
    document.querySelectorAll('#medicationModal input').forEach(input => input.value = '');
});

// Search functionality
document.getElementById('searchInput').addEventListener('input', e => {
    renderTable(e.target.value);
});

renderTable();

