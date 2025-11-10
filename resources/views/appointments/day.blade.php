<x-app-layout>
    <div class="max-w-4xl mx-auto">
        <div class="mt-8">
            <a href="{{ route('calendar') }}" style="background-color:#f8d7da; color:#721c24; padding:4px 10px; border-radius:5px;">← Back to Calendar</a>
        </div>
       <u><h1 class="text-2xl font-bold text-gray-800 mb-4 mt-4">Day View of Appointments</h1></u>
       <u><p class="text-lg text-gray-600 mb-4">{{ \Carbon\Carbon::parse($date)->format('F j, Y') }}</p></u>

        <div class="border-l-2 border-gray-200 pl-4 space-y-4 mb-4">
            @php
                $startTime = \Carbon\Carbon::createFromTime(0, 0); // Start at 9:00 AM
                $endTime = \Carbon\Carbon::createFromTime(24, 0);  // End at 7:00 PM
            @endphp

            @while ($startTime <= $endTime)
                @php
                    $timeLabel = $startTime->format('g:i A');
                    $slotStart = $startTime->copy();                
                    $slotEnd = $startTime->copy()->addHour();  
                    $matchedAppointments = $appointments->filter(function ($a) use ($slotStart, $slotEnd) {
                        $appointmentTime = \Carbon\Carbon::createFromFormat('H:i:s', $a->time);
                        return $appointmentTime >= $slotStart && $appointmentTime < $slotEnd;
                    });
                @endphp

                <div class="flex items-center space-x-4">
                    <div class="w-24 text-sm font-medium text-gray-700 mb-4">{{ $timeLabel }}</div>
                    <div class="flex-1">
                        @if ($appointments->isEmpty())
                            <div class="h-12 border-b border-gray-200"></div>
                        @else
                            <ul class="space-y-2 mb-3 mx-3">
                                @foreach ($matchedAppointments as $a)
                                    <li class="bg-yellow-400 text-black p-2 rounded shadow-sm mb-2">
                                        <strong>{{ $a->title }}</strong>
                                        <span class="text-sm opacity-80 ml-1">({{ $a->category }})</span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </div>

                @php $startTime->addMinutes(60); @endphp
            @endwhile
        </div>
    </div>
</x-app-layout>
