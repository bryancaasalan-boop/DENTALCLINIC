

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

                    const count = events.filter(e => e.date === day).length;
                    const button = document.createElement('button');

                    button.type = 'button';
                    button.className = 'day' + (
                        day === selected ? ' chosen' : ''
                    );
                    button.textContent = d;

                    if (count > 0) {
                        const small = document.createElement('small');
                        small.textContent = count + ' appointment(s)';
                        button.appendChild(small);
                    }

                    button.addEventListener('click', () => chooseDay(day));
                    calendar.appendChild(button);
                }

                document.getElementById('selectedLabel').textContent =
                    'Appointments on ' + selected;

                const items = events.filter(e => e.date === selected);

                document.getElementById('dayEvents').textContent =
                    items.length
                        ? items.map(e => e.text).join(' | ')
                        : 'No appointments for this date.';
            }

            renderCal();
        