const calendarGrid    = document.getElementById('calendarGrid');
const monthYearEl     = document.getElementById('monthYear');
const taskListEl      = document.getElementById('taskList');
const selectedDateEl  = document.getElementById('selectedDate');
const prevBtn         = document.getElementById('prevMonth');
const nextBtn         = document.getElementById('nextMonth');
const todayBtn        = document.getElementById('todayBtn');

let tasks     = window.initialTasks || [];
let today     = new Date(window.todayDate);
let viewMonth = today.getMonth();
let viewYear  = today.getFullYear();

function renderCalendar(month, year) {
    if (!calendarGrid) return;
    calendarGrid.innerHTML = '';

    const firstWeekday = new Date(year, month, 1).getDay(); 
    const daysInMonth  = new Date(year, month + 1, 0).getDate();
    const monthNames   = ['January','February','March','April','May','June','July','August','September','October','November','December'];

    monthYearEl.textContent = `${monthNames[month]} ${year}`;

    for (let i = 0; i < firstWeekday; i++) {
        const empty = document.createElement('div');
        empty.classList.add('empty-cell');
        calendarGrid.appendChild(empty);
    }

    for (let day = 1; day <= daysInMonth; day++) {
        const dateString = `${year}-${String(month + 1).padStart(2,'0')}-${String(day).padStart(2,'0')}`;
        const cellDate   = new Date(dateString);

        const cell = document.createElement('div');
        cell.classList.add('calendar-day');
        cell.textContent = day;

        if (cellDate < today) {
            cell.classList.add('past-day');
        } else {
            if (tasks.some(t => t.date === dateString)) {
                cell.classList.add('has-task');
            }
            cell.addEventListener('click', () => showTasks(dateString));
        }

        if (cellDate.toDateString() === today.toDateString()) {
            cell.classList.add('today');
        }

        calendarGrid.appendChild(cell);
    }

    const usedCells = firstWeekday + daysInMonth;
    for (let i = usedCells; i < 42; i++) {
        const empty = document.createElement('div');
        empty.classList.add('empty-cell');
        calendarGrid.appendChild(empty);
    }
}

function showTasks(dateString) {
    if (!taskListEl || !selectedDateEl) return;

    // If user is business, redirect to day view page
      if (window.userType === 'business') {
        window.location.href = `/appointments/day/${dateString}`;
        return;
    }

    // Else, continue showing tasks inline (for individual users)
    selectedDateEl.textContent = dateString;
    taskListEl.innerHTML = '';

    const dayTasks = tasks.filter(t => t.date === dateString);
    if (dayTasks.length === 0) {
        const label = window.userType == 'business' ? 'appointments' : 'tasks';
        taskListEl.innerHTML = `<li>No ${label} for this date.</li>`;
        return;
    }
    
    dayTasks.forEach(t => {
        const li = document.createElement('li');
        li.textContent = `${t.title} (${t.category}) at ${t.time}`;
        taskListEl.appendChild(li);
    });
}

if (prevBtn) {
    prevBtn.addEventListener('click', () => {
        viewMonth--;
        if (viewMonth < 0) {
            viewMonth = 11;
            viewYear--;
        }
        renderCalendar(viewMonth, viewYear);
    });
}

if (nextBtn) {
    nextBtn.addEventListener('click', () => {
        viewMonth++;
        if (viewMonth > 11) {
            viewMonth = 0;
            viewYear++;
        }
        renderCalendar(viewMonth, viewYear);
    });
}

if (todayBtn) {
    todayBtn.addEventListener('click', () => {
        viewMonth = today.getMonth();
        viewYear  = today.getFullYear();
        renderCalendar(viewMonth, viewYear);
        showTasks(today.toISOString().split('T')[0]);
    });
}

renderCalendar(viewMonth, viewYear);
