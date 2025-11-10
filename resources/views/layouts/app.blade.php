<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>TaskNest</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.rtl.min.css" integrity="sha384-Xbg45MqvDIk1e563NLpGEulpX6AvL404DP+/iCgW9eFa2BqztiwTexswJo2jLMue" crossorigin="anonymous">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            height: 100vh;
            font-family: 'Poppins', sans-serif;
        }

        #header {
            width: 100%;
            background-color: #2c3e50;
            color: white;
            height: 60px;
            padding: 0 20px;
            display: flex;
            justify-content:space-between;
            align-items: center;
            font-size: 1.4rem;
            font-weight: 600;
            border-bottom: 2px solid #1c2833;
        }

        input.border.rounded.px-3.py-2.w-1\/3 {
            margin-top: 26px;
            margin-right: 2px;
        }

        button.btn.btn-secondary {
            margin-top: 27px;
            margin-right:20px;
        }

        .layout-container {
            display: flex;
            flex: 1;
            height: calc(100vh - 60px);
        }

        .sidebar {
            width: 18%;
            background-color: #2c3e50;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 15px 0;
            border-right: 2px solid #1c2833;
        }

        .sidebar-nav {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .sidebar-nav a {
            color: white;
            padding: 12px 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            font-weight: 500;
            font-size: 1rem;
            transition: background 0.3s, padding-left 0.2s;
            border-radius: 4px;
        }

        .sidebar-nav a:hover,
        .sidebar-nav a.active {
            background-color: #34495e;
            padding-left: 25px;
        }

        .logout-btn {
            background-color: #e63946;
            border: none;
            color: white;
            padding: 12px 20px;
            margin: 15px 20px;
            border-radius: 4px;
            width: calc(100% - 40px);
            cursor: pointer;
            font-size: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .logout-btn:hover {
            background-color: #d62828;
        }

          main {
            flex: 1;
            padding: 20px;
            background-color: #f9f9f9;
            overflow-y: auto;
        }

        .button-88 {
            font-size: 14px;
            padding: 0.4em 1em;
            color: white;
            background: linear-gradient(0deg, rgba(20,167,62,1) 0%, rgba(102,247,113,1) 100%);
            border: none;
            box-shadow: 0 0.5em 1.2em -0.5em #14a73e98;
            border-radius: 20em;
            cursor: pointer;
            text-decoration: none;
        }

        .button-88:hover {
            box-shadow: 0 0.4em 1.2em -0.5em #14a73e98;
        }

        button.px-3.py-1.text-sm.text-white.rounded.bg-gray-500 {
            position: relative;
            top: 28px;
        }
        #myCategory{
            position: relative;
            top: 80px;
            color:black;
        }
        #myStatus{
            display: inline-block;
            position: relative;
            top: 20px;
            left: -3px;
        }
        h3.text-xl.font-semibold {
            margin-bottom: 10px;
        }
        #myPriority{
                position: relative;
                top: 85px;
        }
        table.table.table-striped {
            margin: 28px;
            width: 95%;
        }
        .filterForm{
            width: 418px;
            height: 91px;
            display: inline-block;
            position: relative;
            top: -22px;
            left: 628px;
            padding: 7px 14px 0px 13px;
            margin-bottom: 2px;
        }
        select#date_filter {
            width: 137px;
        }
        select#priority {
            width: 114px;
        }
        .date,.priority{
            text-align:center;
        }
        li.bg-yellow-400.text-black.p-2.rounded.shadow-sm {
        background-color: #ff45006b;
        }
        .text-red-500{
            color:red;
        }
        .text-green-500{
            color:green;
        }
        .flex.flex-wrap.gap-6.mb-5 {
            gap: 22rem;
        }
        .p-6.w-full.md\:w-full.mx-auto {
            padding: 1rem 4rem 4rem 4rem;
        }
        @keyframes fadeInUp {
            0% {
                opacity: 0;
                transform: translateY(20px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in-up {
        animation: fadeInUp 0.6s ease-out;
        }

        .fixed.top-4.right-4.z-50.flex.items-center.gap-3.bg-green-600.text-white.px-6.py-3.rounded-xl.shadow-lg.transition.transform.ease-in-out.duration-500 {
            position: absolute;
            top: 65px;
        }

        .h-64 {
            height: 20rem;
        }
    </style>
</head>
<body class="font-sans antialiased">

    <header id="header">
        <h2>TaskNest</h2>

        <form method="GET" action="{{ route('tasks.index') }}" class="mb-4 flex gap-2">
            <input type="text" name="search" placeholder="Search tasks..." value="{{ request('search') }}"
            class="border rounded px-3 py-2 w-1/3" style="color:black"/>

            <button type="submit" class="btn btn-secondary">
                Search
            </button>
        </form>
    </header>

    <div class="layout-container">
        <div class="sidebar">
            <ul class="sidebar-nav">
                @if(auth()->user()->role === 'business')
                <li><a href="{{ route('business.analytics') }}"><img src="{{ asset('storage/' . 'attachments/overview.png') }}" style="width:28px;height:25px;margin-left:-5px;">OverView</a></li>
                @endif
                <li><a href="{{ route('dashboard') }}"><i class="fas fa-home"></i> Dashboard</a></li>
                <li><a href="{{ route('calendar') }}"><i class="fas fa-calendar-alt"></i> Calendar</a></li>
                <li><a href="{{ route('recurring.tasks') }}"><i class=" fas fa-sync-alt"></i>Recurring Tasks</a></li>
                <li><a href="{{ route('profile.edit') }}"><i class="fas fa-user"></i> Profile</a></li>
                <li>
                    <a href="{{ route('team.members') }}" style="color:white; font-size:17px;">
                        <img src="{{ asset('storage/' . 'attachments/team.png') }}" style="width:20px; height:20px; margin-left:-5px;">
                        Team
                    </a>
                </li>
                <li>
                    <a href="{{ route('vendors.index') }}" style="color:white; font-size:17px;">
                        <img src="{{ asset('storage/' . 'attachments/vendor.png') }}" style="width:20px; height:20px; margin-left:-5px;">
                        Local Vendors
                    </a>
                </li>
                <li>
                    <a href="{{ route('chat.index') }}" style="color:white; font-size:17px;">
                        <img src="{{ asset('storage/' . 'attachments/live-chat.png') }}" style="width:20px; height:20px; margin-left:-5px;">
                        Chat Support
                    </a>
                </li>
                @if(auth()->user()->role === 'business')
                <li><a href="{{ route('payments.form') }}" style="color:white;font-size:17px;"><img src="{{ asset('storage/' . 'attachments/upgrade.png') }}" style="width:28px;height:25px;margin-left:-5px;">Upgrade to Business</a></li>
                @endif
               <li>
                    <a href="{{ route('google.calendar.connect') }}" style="color:white; font-size:17px;">
                        <img src="{{ asset('storage/' . 'attachments/sync.png') }}" style="width:20px; height:20px; margin-left:-5px;">
                        Sync with Google Calendar
                    </a>
                </li>
            </ul>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</button>
            </form>
        </div>

        <main>
            {{ $slot }}
        </main>
    </div>

    <script src="//unpkg.com/alpinejs" defer></script>
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            function checkReminders() {
                fetch("{{ route('reminders.check') }}")
                    .then(res => res.json())
                    .then(reminders => {
                        if (reminders.length > 0) {
                            reminders.forEach(reminder => {
                                const popup = document.createElement('div');
                                popup.className = 'fixed bottom-6 right-6 bg-indigo-600 text-white px-6 py-4 rounded-lg shadow-lg animate-bounce';
                                popup.innerHTML = `
                                    <strong>⏰ Reminder!</strong><br>${reminder.message}
                                `;
                                document.body.appendChild(popup);

                                setTimeout(() => popup.remove(), 60000);

                                fetch(`/api/reminders/${reminder.id}/mark-sent`, { method: 'POST', headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'} });
                            });
                        }
                    })
                    .catch(console.error);
            }

            setInterval(checkReminders, 20000);
        });
    </script>
</body>
</html>
