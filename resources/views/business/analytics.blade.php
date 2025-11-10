<x-app-layout>
    <div class="p-6 w-full md:w-full mx-auto">

        <h1 class="text-xl font-bold text-gray-800 mb-5 text-center">📊 Appointment Analytics</h1>

        <div class="flex flex-wrap justify-between gap-6 mb-5">
            <div class="bg-blue-100 p-3 rounded-lg shadow w-full sm:w-1/2 md:w-1/3">
                <h3 class="text-sm text-gray-600">Appointments This Week</h3>
                <p class="text-2xl font-semibold text-blue-700 mt-2">{{ $appointmentsThisWeek }}</p>
            </div>

            <div class="bg-green-100 p-3 rounded-lg shadow w-full sm:w-1/2 md:w-1/3">
                <h3 class="text-sm text-gray-600">Appointments This Month</h3>
                <p class="text-2xl font-semibold text-green-700 mt-2">{{ $appointmentsThisMonth }}</p>
            </div>
        </div>

        <div class="flex flex-wrap gap-6 mb-5">
            <div class="bg-white border border-gray-200 rounded-lg p-3 shadow w-full sm:w-1/2 md:w-1/3">
                <h2 class="text-base font-semibold text-gray-800 mb-3">📅 Weekly Appointments</h2>
                <canvas id="weeklyChart" class="w-full h-36"></canvas>
            </div>

            <div class="bg-white border border-gray-200 rounded-lg p-3 shadow w-full sm:w-1/2 md:w-1/3">
                <h2 class="text-base font-semibold text-gray-800 mb-3">📈 Monthly Status Breakdown</h2>
                <canvas id="statusChart" class="w-full h-36"></canvas>
            </div>
        </div>

        @isset($memberStats)
            @if(!empty($memberStats))
                <div class="bg-white border border-gray-200 rounded-lg p-3 shadow">
                    <h2 class="text-base font-semibold text-gray-800 mb-3">👥 Team Member Performance (This Month)</h2>

                    <div class="overflow-x-auto">
                        <table class="min-w-full border-collapse border border-gray-300 text-sm">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="border border-gray-300 px-3 py-2 text-left">Member</th>
                                    <th class="border border-gray-300 px-3 py-2 text-left text-green-600">Completed</th>
                                    <th class="border border-gray-300 px-3 py-2 text-left text-yellow-600">Pending</th>
                                    <th class="border border-gray-300 px-3 py-2 text-left text-red-600">Cancelled</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($memberStats as $member)
                                    <tr class="hover:bg-gray-50 transition">
                                        <td class="border border-gray-300 px-3 py-2 font-medium">{{ $member['name'] }}</td>
                                        <td class="border border-gray-300 px-3 py-2 text-green-700">{{ $member['completed'] }}</td>
                                        <td class="border border-gray-300 px-3 py-2 text-yellow-700">{{ $member['pending'] }}</td>
                                        <td class="border border-gray-300 px-3 py-2 text-red-700">{{ $member['cancelled'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        @endisset

    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        const weekCtx = document.getElementById('weeklyChart').getContext('2d');
        new Chart(weekCtx, {
            type: 'bar',
            data: {
                labels: @json($days),
                datasets: [{
                    label: 'Appointments',
                    data: @json($weekCounts),
                    backgroundColor: '#3b82f6'
                }]
            },
            options: { scales: { y: { beginAtZero: true } } }
        });

        const statusCtx = document.getElementById('statusChart').getContext('2d');
        new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: @json($statuses),
                datasets: [{
                    data: @json($statusCounts),
                    backgroundColor: ['#22c55e', '#ef4444', '#facc15']
                }]
            },
            options: { plugins: { legend: { position: 'bottom' } } }
        });
    </script>
</x-app-layout>
