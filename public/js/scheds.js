document.addEventListener('DOMContentLoaded', function() {
    const calendarEl = document.getElementById('calendar');
    const scheduleCards = document.getElementById('scheduleCards');
    const todayCards = document.getElementById('todayCards');
    const missedCards = document.getElementById('missedCards'); 
    const modal = document.getElementById('scheduleModal');
    const cancelBtn = document.getElementById('cancelBtn');
    const scheduleForm = document.getElementById('scheduleForm');
    const addScheduleBtn = document.getElementById('addScheduleBtn');
    const searchBar = document.getElementById('searchBar');
    const filterDate = document.getElementById('filterDate');

    let schedules = JSON.parse(localStorage.getItem('schedules') || '[]');

    const calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        selectable: true,
        eventClick: function(info) {
            openModal(info.event.extendedProps);
        }
    });
    calendar.render();

    addScheduleBtn.addEventListener('click', () => openModal());
    cancelBtn.addEventListener('click', () => modal.classList.remove('show'));
    window.addEventListener('click', e => { if(e.target === modal) modal.classList.remove('show'); });

    scheduleForm.addEventListener('submit', function(e){
        e.preventDefault();
        const id = document.getElementById('scheduleId').value;
        const patient = document.getElementById('patientName').value;
        const date = document.getElementById('scheduleDate').value;
        const time = document.getElementById('scheduleTime').value;
        const notes = document.getElementById('scheduleNotes').value;
        const recurrence = document.getElementById('scheduleRecurrence').value;

        const scheduleData = {id:id||Date.now(), patient, date, time, notes, recurrence, status:'upcoming'};
        if(id) schedules = schedules.map(s => s.id == id ? scheduleData : s);
        else schedules.push(scheduleData);

        localStorage.setItem('schedules', JSON.stringify(schedules));
        modal.classList.remove('show');
        renderSchedules();
        renderCalendar(); 

    });

    function renderSchedules() {
        scheduleCards.innerHTML = '';
        todayCards.innerHTML = '';
        missedCards.innerHTML = '';

        const today = new Date();
        today.setHours(0,0,0,0);
        const now = new Date();

        const searchVal = searchBar.value.toLowerCase();
        const filterVal = filterDate.value;

        schedules.forEach(s => {
            const scheduleDateTime = new Date(`${s.date}T${s.time}`);

            if(scheduleDateTime < now && s.status !== 'taken'){
                s.status = 'missed';
            }

            if(searchVal && !s.patient.toLowerCase().includes(searchVal)) return;
            if(filterVal && s.date !== filterVal) return;

            const mainCard = createCard(s);
            scheduleCards.appendChild(mainCard);

            const scheduleDay = new Date(s.date);
            scheduleDay.setHours(0,0,0,0);

            // Today's card
            if(scheduleDay.getTime() === today.getTime() && s.status !== 'missed' && s.status !== 'taken'){
                const todayCard = createCard(s);
                todayCards.appendChild(todayCard);
            }

            // Missed card
            if(s.status === 'missed'){
                const missedCard = createCard(s);
                missedCards.appendChild(missedCard);
            }
        });

        localStorage.setItem('schedules', JSON.stringify(schedules));
    }

    function createCard(s){
        const card = document.createElement('div');
        card.className = 'schedule-card';

        const today = new Date();
        today.setHours(0,0,0,0);
        const scheduleDay = new Date(s.date);
        scheduleDay.setHours(0,0,0,0);

        // Status classes
        if(s.status === 'taken') card.classList.add('taken');
        else if(s.status === 'missed') card.classList.add('missed');
        else if(scheduleDay.getTime() === today.getTime()) card.classList.add('today');

        card.innerHTML = `
            <h3>${s.patient}</h3>
            <p>${s.date} at ${s.time}</p>
            <p>${s.notes}</p>
            <button class="btn-taken">Mark as Taken</button>
            <button class="btn-edit">Edit</button>
            <button class="btn-delete">Delete</button>
        `;

        // Mark as Taken
        const takenBtn = card.querySelector('.btn-taken');
        takenBtn.addEventListener('click', () => {
            s.status = 'taken';
            card.classList.remove('today', 'missed');
            card.classList.add('taken');
            localStorage.setItem('schedules', JSON.stringify(schedules));
            renderCalendar();
        });


        // Edit
        card.querySelector('.btn-edit').addEventListener('click', () => openModal(s));

        // Delete
        card.querySelector('.btn-delete').addEventListener('click', () => {
            schedules = schedules.filter(x => x.id != s.id);
            localStorage.setItem('schedules', JSON.stringify(schedules));
            renderSchedules();
            renderCalendar();
        });

        return card;
    }

    function renderCalendar(){
        calendar.removeAllEvents();
        schedules.forEach(s => {
            const dates = getRecurringDates(s);
            dates.forEach(d => {
                calendar.addEvent({title:s.patient, start:d, extendedProps:s});
            });
        });
    }

    function getRecurringDates(s){
        const dates = [];
        const start = new Date(s.date);
        if(s.recurrence === 'none') return [s.date];
        for(let i=0; i<30; i++){
            const d = new Date(start);
            if(s.recurrence === 'daily') d.setDate(d.getDate()+i);
            if(s.recurrence === 'weekly') d.setDate(d.getDate()+i*7);
            if(s.recurrence === 'monthly') d.setMonth(d.getMonth()+i);
            dates.push(d.toISOString().split('T')[0]);
        }
        return dates;
    }

    function openModal(schedule={}){
        modal.classList.add('show');
        document.getElementById('modalTitle').textContent = schedule.id ? 'Edit Schedule' : 'Add Schedule';
        document.getElementById('scheduleId').value = schedule.id || '';
        document.getElementById('patientName').value = schedule.patient || '';
        document.getElementById('scheduleDate').value = schedule.date || '';
        document.getElementById('scheduleTime').value = schedule.time || '';
        document.getElementById('scheduleNotes').value = schedule.notes || '';
        document.getElementById('scheduleRecurrence').value = schedule.recurrence || 'none';
    }

    searchBar.addEventListener('input', renderSchedules);
    filterDate.addEventListener('change', renderSchedules);

    renderSchedules();
    renderCalendar();
});
