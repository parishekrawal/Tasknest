<x-app-layout>
<div class="max-w-5xl mx-auto mt-10 px-6">
    
    <div class="flex items-center gap-3 mb-8">
        <div class="bg-gradient-to-r from-blue-500 to-purple-500 p-2 rounded-xl shadow-md">
            <img 
                src="https://www.gstatic.com/images/branding/product/1x/calendar_2020q4_48dp.png" 
                alt="Google Calendar" 
                class="w-10 h-10"
            >
        </div>
        <h2 class="text-3xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-blue-600 via-purple-500 to-pink-500">
            Google Calendar Events
        </h2>
    </div>

    @if(session('success'))
            <div x-data="{ show: true }"
                x-show="show"
                x-init="setTimeout(() => show = false, 6000)"
                class="fixed top-4 right-4 z-50 flex items-center gap-3 bg-green-600 text-white px-6 py-3 rounded-xl shadow-lg transition transform ease-in-out duration-500">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
            {{ session('success') }}
        </div>
    @endif

    @if(isset($events) && count($events) > 0)
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($events as $event)
                @php
                    $startDateTime = optional($event->getStart())->getDateTime() ?? optional($event->getStart())->getDate();
                    $formattedTime = $startDateTime ? \Carbon\Carbon::parse($startDateTime)->format('h:i A') : 'No Start Time';
                    $formattedDate = $startDateTime ? \Carbon\Carbon::parse($startDateTime)->format('d M Y') : '';
                    $colors = [
                        'from-blue-500 to-indigo-500',
                        'from-pink-500 to-rose-500',
                        'from-emerald-500 to-teal-500',
                        'from-amber-400 to-orange-500',
                        'from-violet-500 to-purple-600'
                    ];
                    $gradient = $colors[array_rand($colors)];
                @endphp

                <div class="rounded-2xl shadow-md border border-gray-100 
                            overflow-hidden bg-white hover:shadow-xl 
                            transition duration-300 transform hover:-translate-y-1">
                    <div class="h-2 bg-gradient-to-r {{ $gradient }}"></div>

                    <div class="p-5">
                        <h3 class="text-lg font-bold text-gray-800 mb-1 truncate">
                            {{ $event->getSummary() ?? 'Untitled Event' }}
                        </h3>
                        <div class="flex items-center gap-2 text-gray-600 text-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7H3v12a2 2 0 002 2z" />
                            </svg>
                            <span>{{ $formattedDate }} at {{ $formattedTime }}</span>
                        </div>

                        <div class="mt-4 flex justify-between items-center">
                            <div class="text-xs text-gray-400">
                                Event ID: {{ $event->getId() }}
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="text-center mt-12 bg-gradient-to-r from-gray-50 to-gray-100 border border-gray-200 rounded-2xl py-12 shadow-inner">
            <img src="https://cdn-icons-png.flaticon.com/512/2921/2921222.png" class="mx-auto w-24 h-24 opacity-70 mb-4">
            <p class="text-gray-600 text-lg font-medium">No events found in your Google Calendar.</p>
            <p class="text-gray-400 text-sm mt-1">Try creating a new task to sync with Google Calendar ✨</p>
        </div>
    @endif
</div>

<style>
    @keyframes fade-in {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in { animation: fade-in 0.4s ease-out; }
</style>
</x-app-layout>
