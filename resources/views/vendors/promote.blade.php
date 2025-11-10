<x-app-layout>
    <div class="max-w-5xl mx-auto p-8 bg-white rounded-3xl shadow-2xl">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10">
            <h2 class="text-4xl md:text-5xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-indigo-500 to-pink-500">
                Promote {{ $vendor->name }}
            </h2>
            <a href="{{ route('vendors.index') }}" 
               class="mt-4 md:mt-0 inline-block bg-gradient-to-r from-indigo-500 to-pink-500 text-white px-6 py-3 rounded-xl shadow-lg hover:scale-105 transition-transform duration-300 font-semibold">
                ← Back to Directory
            </a>
        </div>

        <p class="text-gray-600 mb-10">
            Choose a promotion plan to make your vendor listing more visible to potential customers.
        </p>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($plans as $plan)
                <div class="p-6 rounded-2xl shadow-lg border border-gray-100 text-center transition-transform duration-300 hover:scale-105 hover:shadow-xl">
                    <h3 class="text-2xl font-bold text-{{ $plan['color'] }}-600 mb-2">{{ $plan['name'] }} Plan</h3>
                    <p class="text-gray-600 mb-4">Duration: <span class="font-semibold">{{ $plan['days'] }} days</span></p>
                    <p class="text-gray-600 mb-4">
                        Price: 
                        @if($plan['price'] > 0)
                            <span class="font-semibold text-gray-800">₹{{ $plan['price'] }}</span>
                        @else
                            <span class="text-green-600 font-semibold">Free</span>
                        @endif
                    </p>
                    <form action="{{ route('vendors.promote.store', $vendor->id) }}" method="POST">
                        @csrf
                        <input type="hidden" name="plan" value="{{ $plan['name'] }}">
                        <button type="submit"
                            class="bg-{{ $plan['color'] }}-500 hover:bg-{{ $plan['color'] }}-600 text-white px-6 py-2 rounded-xl shadow font-semibold transition duration-300">
                            Choose {{ $plan['name'] }}
                        </button>
                    </form>
                </div>
            @endforeach
        </div>

        @if($vendor->promotion_plan)
            @php
                $endDate = \Carbon\Carbon::parse($vendor->promotion_end);
                $startDate = \Carbon\Carbon::parse($vendor->promotion_start);
                $totalDuration = $startDate->diffInSeconds($endDate);
                $elapsed = $startDate->diffInSeconds(\Carbon\Carbon::now());
                $progress = min(100, ($elapsed / $totalDuration) * 100);
            @endphp

            <div x-data="countdown('{{ $endDate->format('Y-m-d H:i:s') }}')" class="mt-12 bg-gradient-to-r from-indigo-50 to-pink-50 border border-indigo-100 rounded-2xl p-8 shadow-sm">
                <h3 class="text-2xl font-semibold text-indigo-700 mb-3 flex items-center">
                    <span class="mr-2">🎉</span> Active Promotion
                </h3>
                <p class="text-gray-700 text-lg mb-4">
                    <strong>{{ $vendor->promotion_plan }}</strong> Plan is currently active.<br>
                    <span class="text-gray-500">Valid until:</span> 
                    <strong class="text-indigo-600">{{ $endDate->format('d M, Y') }}</strong>
                </p>

                <div class="text-gray-800 font-semibold text-lg mb-4">
                    <span x-text="days"></span> Days 
                    <span x-text="hours"></span> H 
                    <span x-text="minutes"></span> M 
                    <span x-text="seconds"></span> S Remaining
                </div>

                <div class="w-full bg-gray-200 rounded-full h-4 mb-2 overflow-hidden">
                    <div class="bg-indigo-500 h-4 rounded-full transition-all duration-500" style="width: {{ $progress }}%"></div>
                </div>
                <p class="text-gray-500 text-sm">
                    Promotion progress: {{ round($progress) }}%
                </p>
            </div>

            <script>
                function countdown(endTime) {
                    return {
                        days: 0,
                        hours: 0,
                        minutes: 0,
                        seconds: 0,
                        update() {
                            const now = new Date().getTime();
                            const distance = new Date(endTime).getTime() - now;

                            if(distance > 0){
                                this.days = Math.floor(distance / (1000 * 60 * 60 * 24));
                                this.hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                                this.minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                                this.seconds = Math.floor((distance % (1000 * 60)) / 1000);
                            } else {
                                this.days = this.hours = this.minutes = this.seconds = 0;
                            }
                        },
                        init() {
                            this.update();
                            setInterval(() => this.update(), 1000);
                        }
                    }
                }
            </script>
        @endif
    </div>
</x-app-layout>
