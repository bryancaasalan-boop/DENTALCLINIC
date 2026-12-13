
            let month = new Date();
            let selected = [
                month.getFullYear(),
                String(month.getMonth() + 1).padStart(2, '0'),
                String(month.getDate()).padStart(2, '0')
            ].join('-');

            function shiftMonth(n) {
                month.setDate(1);
                month.setMonth(month.getMonth() + n);
                renderCal();
            }

            function chooseDay(day) {
                selected = day;
                renderCal();
            }

            function renderCal() {
                const year = month.getFullYear();
                const monthIndex = month.getMonth();

                document.getElementById('monthLabel').textContent =
                    month.toLocaleString('en', {
                        month: 'long',
                        year: 'numeric'
                    });

                const calendar = document.getElementById('calendar');
                calendar.replaceChildren();

                ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat']
                    .forEach(name => {
                        const label = document.createElement('b');
                        label.textContent = name;
                        calendar.appendChild(label);
                    });

                const first = new Date(year, monthIndex, 1).getDay();
                const last = new Date(year, monthIndex + 1, 0).getDate();

                for (let i = 0; i < first; i++) {
                    calendar.appendChild(document.createElement('div'));
                }

                for (let d = 1; d <= last; d++) {
                    const day = [
                        year,
                        String(monthIndex + 1).padStart(2, '0'),
                        String(d).padStart(2, '0')
                    ].join('-');

                    
                    const count = events.filter(e =>
                        e.date === day &&
                        ['Pending', 'Confirmed', 'Rescheduled'].includes(e.status)
                    ).length;

                    const button = document.createElement('button');

                    button.type = 'button';
                    button.className = 'day' + (
                        day === selected ? ' chosen' : ''
                    );
                    button.textContent = d;

                    if (count > 0) {
                        const dot = document.createElement('span');
                        dot.className = 'calendar-appointment-dot';
                        button.appendChild(dot);
                    }


                    

button.addEventListener('click', () => {
    chooseDay(day);
    openCalendarAppointment(day);
});

calendar.appendChild(button);
}

document.getElementById('selectedLabel').textContent =
    'Appointments on ' + selected;

const items = events.filter(e => e.date === selected);

document.getElementById('dayEvents').textContent =
    items.length
        ? items.map(e =>
            e.patient + ' — ' + e.start + ' (' + e.status + ')'
          ).join(' | ')
        : 'No appointments for this date.';
}


            
function openCalendarAppointment(date) {
    const appointments = events.filter(e => e.date === date);
    const modal = document.getElementById('calendarAppointmentModal');
    const title = document.getElementById('calendarModalTitle');
    const content = document.getElementById('calendarModalContent');

    title.textContent = 'Appointments on ' + date;
    content.replaceChildren();

    if (appointments.length === 0) {
        const empty = document.createElement('p');
        empty.textContent = 'No appointments for this date.';
        content.appendChild(empty);
    }

    appointments.forEach(a => {
        const card = document.createElement('div');
        card.className = 'calendar-appointment-card';

        const name = document.createElement('h3');
        name.textContent = a.patient;

        const service = document.createElement('p');
        service.textContent = 'Service: ' + a.service;

        const time = document.createElement('p');
        time.textContent = 'Time: ' + a.start + ' - ' + a.end;

        const status = document.createElement('p');
        status.textContent = 'Status: ' + a.status;

        const notes = document.createElement('p');
        notes.textContent = 'Notes: ' + (a.notes || 'None');

        card.append(name, service, time, status, notes);
        content.appendChild(card);
    });

    modal.hidden = false;
}

function closeCalendarAppointment() {
    document.getElementById('calendarAppointmentModal').hidden = true;
}

            renderCal();

        