<x-app-layout>
    <div class="p-4 max-w-4xl mx-auto">
        <link rel="stylesheet" href="{{ asset('css/calendar.css') }}">

        <div class="flex justify-between items-center mb-4">
            <button id="prevMonth" class="btn">⬅ Prev</button>
            <h3 id="monthYear" class="text-lg font-semibold"></h3>
            <button id="nextMonth" class="btn">Next ➡</button>
        </div>

        <div class="text-center mb-4">
            <button id="todayBtn" class="btn btn-primary">View Today</button>
            @if(Auth::user()->role==='business')
            <button class="btn btn-danger"><a href="{{ route('appointments.week') }}">View Weekly</a></button>
            @endif
        </div>

        <div class="day-headers">
            <div>Sun</div>
            <div>Mon</div>
            <div>Tue</div>
            <div>Wed</div>
            <div>Thu</div>
            <div>Fri</div>
            <div>Sat</div>
        </div>

        <div class="calendar-grid" id="calendarGrid"></div>

        <div class="mt-6 bg-white rounded shadow p-4 tasklist">
            <h3 class="text-lg font-semibold mb-2">
                Task for <span id="selectedDate">—</span>
            </h3>
            <b><ul id="taskList" class="list-disc list-inside text-gray-700" style="color:rgba(185, 39, 39, 1)"></ul></b>
        </div>
    </div>

    <script>
        window.initialTasks = @json($tasks);
        window.todayDate = "{{ $today }}";
        window.userType = "{{ auth()->user()->role }}";

        const tasklist=document.querySelector(".tasklist");
        if(window.userType==="business"){
            tasklist.style.display='none';
        }

    </script>
    <script src="{{ asset('js/calendar.js') }}"></script>
</x-app-layout>
