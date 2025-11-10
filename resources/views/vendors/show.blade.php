<x-app-layout>
    <div class="max-w-6xl mx-auto p-6 bg-white rounded-3xl shadow-2xl">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10">
            <h2 class="text-4xl md:text-5xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-indigo-500 to-pink-500">
                Vendor Details
            </h2>
            <a href="{{ route('vendors.index') }}" 
               class="mt-4 md:mt-0 inline-block bg-gradient-to-r from-indigo-500 to-pink-500 text-white px-6 py-3 rounded-xl shadow-lg hover:scale-105 transition-transform duration-300 font-semibold">
                Back to Directory
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
            <div class="md:col-span-1">
                @if($vendor->image)
                    <img src="{{ asset('storage/'.$vendor->image) }}" 
                         alt="{{ $vendor->name }}" 
                         class="w-full h-80 object-cover rounded-2xl shadow-xl hover:scale-105 transition-transform duration-300">
                @else
                    <div class="w-full h-80 bg-gray-200 flex items-center justify-center text-gray-400 rounded-2xl shadow-xl">
                        No Image Available
                    </div>
                @endif
            </div>

            <div class="md:col-span-2 flex flex-col justify-between space-y-6">
                <div>
                    <h3 class="text-4xl font-bold text-gray-800">{{ $vendor->name }}</h3>
                    <span class="inline-block mt-2 px-3 py-1 bg-indigo-100 text-indigo-800 font-semibold rounded-full text-sm">
                        {{ $vendor->category }}
                    </span>

                    <div class="flex items-center mt-4 space-x-1">
                        @php
                            $fullStars = floor($vendor->rating ?? 0);
                            $halfStar = ($vendor->rating ?? 0) - $fullStars >= 0.5;
                            $emptyStars = 5 - $fullStars - ($halfStar ? 1 : 0);
                        @endphp
                        @for ($i = 0; $i < $fullStars; $i++)
                            <svg class="w-6 h-6 text-yellow-400 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09L5.4 12.545.822 8.91l6.064-.88L10 2.5l3.114 5.53 6.064.88-4.578 3.636 1.278 5.545z"/></svg>
                        @endfor
                        @if($halfStar)
                            <svg class="w-6 h-6 text-yellow-400 fill-current" viewBox="0 0 20 20"><defs><linearGradient id="half-grad"><stop offset="50%" stop-color="currentColor"/><stop offset="50%" stop-color="transparent"/></linearGradient></defs><path fill="url(#half-grad)" d="M10 15l-5.878 3.09L5.4 12.545.822 8.91l6.064-.88L10 2.5l3.114 5.53 6.064.88-4.578 3.636 1.278 5.545z"/></svg>
                        @endif
                        @for ($i = 0; $i < $emptyStars; $i++)
                            <svg class="w-6 h-6 text-gray-300 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09L5.4 12.545.822 8.91l6.064-.88L10 2.5l3.114 5.53 6.064.88-4.578 3.636 1.278 5.545z"/></svg>
                        @endfor
                        <span class="ml-2 text-gray-500 font-medium">({{ $vendor->rating ?? 0 }})</span>
                    </div>

                    <div class="mt-6">
                        <h4 class="text-2xl font-semibold text-gray-700 mb-2">Description</h4>
                        <p class="text-gray-600 leading-relaxed text-lg">{{ $vendor->description }}</p>
                    </div>

                    <div class="mt-6">
                        <h4 class="text-2xl font-semibold text-gray-700 mb-2">Contact Information</h4>
                        <ul class="text-gray-700 space-y-2 text-lg">
                            @if($vendor->phone)
                                <li><span class="font-semibold text-gray-800">Phone:</span> <a href="tel:{{ $vendor->phone }}" class="text-indigo-600 hover:underline">{{ $vendor->phone }}</a></li>
                            @endif
                            @if($vendor->email)
                                <li><span class="font-semibold text-gray-800">Email:</span> <a href="mailto:{{ $vendor->email }}" class="text-indigo-600 hover:underline">{{ $vendor->email }}</a></li>
                            @endif
                            @if($vendor->city)
                                <li><span class="font-semibold text-gray-800">City:</span> {{ $vendor->city }}</li>
                            @endif
                            @if($vendor->address)
                                <li><span class="font-semibold text-gray-800">Address:</span> {{ $vendor->address }}</li>
                            @endif
                        </ul>
                    </div>
                </div>

                <div class="mt-6 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                    <p class="text-gray-500 text-lg">Owner: <span class="font-medium text-gray-800">{{ $vendor->user->name }}</span></p>
                    
                    @if($vendor->phone || $vendor->email)
                        <div class="flex gap-4 flex-wrap">
                            @if($vendor->phone)
                                <a href="tel:{{ $vendor->phone }}" class="bg-indigo-500 hover:bg-indigo-600 text-white px-5 py-2 rounded-xl shadow font-semibold transition duration-300">Call Now</a>
                            @endif
                            @if($vendor->email)
                                <a href="mailto:{{ $vendor->email }}" class="bg-pink-500 hover:bg-pink-600 text-white px-5 py-2 rounded-xl shadow font-semibold transition duration-300">Send Email</a>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
