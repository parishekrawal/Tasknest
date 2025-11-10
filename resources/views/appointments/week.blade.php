<x-app-layout>
    <div class="max-w-6xl mx-auto px-4 py-10">
        <div class="mt-6 mb-4" >
            <a href="{{ route('calendar') }}" style="background-color:#f8d7da; color:#721c24; padding:4px 10px; border-radius:5px;">← Back to Calendar</a>
        </div>
        <u><h1 class="text-3xl font-bold text-gray-800 mb-6 mt-2">Week View of Appointments</h1></u>

        <div class="grid grid-cols-7 gap-4">
            @php
                $today = \Carbon\Carbon::now('Asia/Kolkata');
                $current = $startOfWeek->copy();
                $days = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
            @endphp

            @for ($i = 0; $i < 7; $i++)
                <div class="border rounded-lg p-4 bg-white shadow mb-1">
                    <h2 class="text-lg font-semibold text-gray-700 mb-2">
                        {{ $days[$i] }} - {{ $current->format('M d') }}
                    </h2>

                    @php
                        $dayAppointments = $appointments->filter(function ($a) use ($current) {
                            return $a->date === $current->toDateString();
                        });
                    @endphp

                    @if ($dayAppointments->isEmpty())
                        <p class="text-sm text-gray-400">No Appointments</p>
                    @else
                        <ul class="space-y-2">
                            @foreach ($dayAppointments as $a)
                                <li class="bg-gray-100 p-2 rounded text-sm mb-2" style="border:2px solid grey; color:blue">
                                    <strong style="color:green">{{ $a->title }}</strong><br>
                                    {{ \Carbon\Carbon::parse($a->time)->format('g:i A') }}
                                    ({{ $a->category }})
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>

                @php
                    $current->addDay();
                @endphp
            @endfor
        </div>
    </div>
</x-app-layout>
