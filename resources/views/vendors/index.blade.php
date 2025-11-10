<x-app-layout>
    @if(session('success'))
        <div 
            x-data="{ show: true }"
            x-show="show"
            x-init="setTimeout(() => show = false, 6000)"
            class="fixed top-4 right-4 z-50 flex items-center gap-3 bg-green-600 text-white px-6 py-3 rounded-xl shadow-lg transition transform ease-in-out duration-500"
        >
            {{ session('success') }}
        </div>
    @endif

    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10">
        <h2 class="text-4xl font-extrabold bg-gradient-to-r from-indigo-500 to-pink-500 text-transparent bg-clip-text">
            Vendor Directory
        </h2>

        <a 
            href="{{ route('vendors.create') }}" 
            class="mt-4 md:mt-0 inline-block bg-gradient-to-r from-indigo-500 to-pink-500 text-white px-6 py-3 rounded-xl shadow-lg hover:scale-105 transition-transform duration-300 font-semibold"
        >
            + Add Vendor
        </a>
    </div>

    <form 
        method="GET" 
        action="{{ route('vendors.index') }}" 
        class="flex flex-col md:flex-row flex-wrap gap-4 mb-10"
    >
        <input 
            type="text" 
            name="search" 
            value="{{ request('search') }}" 
            placeholder="Search by name or description"
            class="flex-1 border border-gray-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition duration-300"
        >
        
        <select 
            name="category" 
            class="border border-gray-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition duration-300"
        >
            <option value="">All Categories</option>
            @foreach($categories as $category)
                <option value="{{ $category }}" {{ request('category') == $category ? 'selected' : '' }}>
                    {{ ucfirst($category) }}
                </option>
            @endforeach
        </select>

        <select 
            name="city" 
            class="border border-gray-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition duration-300"
        >
            <option value="">All Cities</option>
            @foreach($cities as $city)
                <option value="{{ $city }}" {{ request('city') == $city ? 'selected' : '' }}>
                    {{ ucfirst($city) }}
                </option>
            @endforeach
        </select>

        <button 
            type="submit" 
            class="bg-indigo-500 text-white px-6 py-2 rounded-xl shadow hover:bg-indigo-600 transition duration-300 font-semibold"
        >
            Filter
        </button>
    </form>

    @if($vendors->count())
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
            @foreach($vendors as $vendor)
                <div class="bg-white rounded-3xl shadow-lg hover:shadow-2xl transform hover:scale-105 transition-all duration-300 overflow-hidden relative">
                    
                    <div class="relative w-full h-56">
                        @if($vendor->image)
                            <img 
                                src="{{ asset('storage/'.$vendor->image) }}" 
                                alt="{{ $vendor->name }}" 
                                class="w-full h-full object-cover"
                            >
                        @else
                            <div class="w-full h-full bg-gray-100 flex items-center justify-center text-gray-400 text-sm">
                                No Image
                            </div>
                        @endif
                    </div>

                    @if($vendor->is_featured)
                        <span class="absolute top-3 left-3 bg-yellow-400 text-white text-xs px-3 py-1 rounded-md font-bold shadow">
                            🌟 Featured
                        </span>
                    @endif

                    <div class="p-6 flex flex-col justify-between h-64">
                        <div>
                            <h3 class="text-xl font-bold text-gray-800">{{ $vendor->name }}</h3>
                            <span class="inline-block mt-2 px-3 py-1 bg-indigo-100 text-indigo-800 font-semibold rounded-full text-sm">
                                {{ $vendor->category }}
                            </span>

                            <div class="flex items-center mt-3 space-x-1">
                                @php
                                    $fullStars = floor($vendor->rating ?? 0);
                                    $halfStar = ($vendor->rating ?? 0) - $fullStars >= 0.5;
                                    $emptyStars = 5 - $fullStars - ($halfStar ? 1 : 0);
                                @endphp
                                @for ($i = 0; $i < $fullStars; $i++)
                                    <svg class="w-5 h-5 text-yellow-400 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09L5.4 12.545.822 8.91l6.064-.88L10 2.5l3.114 5.53 6.064.88-4.578 3.636 1.278 5.545z"/></svg>
                                @endfor
                                @if($halfStar)
                                    <svg class="w-5 h-5 text-yellow-400 fill-current" viewBox="0 0 20 20">
                                        <defs>
                                            <linearGradient id="half-grad">
                                                <stop offset="50%" stop-color="currentColor"/>
                                                <stop offset="50%" stop-color="transparent"/>
                                            </linearGradient>
                                        </defs>
                                        <path fill="url(#half-grad)" d="M10 15l-5.878 3.09L5.4 12.545.822 8.91l6.064-.88L10 2.5l3.114 5.53 6.064.88-4.578 3.636 1.278 5.545z"/>
                                    </svg>
                                @endif
                                @for ($i = 0; $i < $emptyStars; $i++)
                                    <svg class="w-5 h-5 text-gray-300 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09L5.4 12.545.822 8.91l6.064-.88L10 2.5l3.114 5.53 6.064.88-4.578 3.636 1.278 5.545z"/></svg>
                                @endfor
                                <span class="ml-2 text-gray-500 text-sm">({{ $vendor->rating ?? 0 }})</span>
                            </div>

                            <p class="text-gray-500 text-sm mt-3"><strong>City:</strong> {{ $vendor->city }}</p>
                            <p class="text-gray-600 text-sm mt-1 line-clamp-3">{{ $vendor->description }}</p>
                        </div>

                        <div class="mt-4 flex flex-wrap gap-2">
                            <a href="{{ route('vendors.show', $vendor->id) }}" class="bg-indigo-500 hover:bg-indigo-600 text-white px-3 py-1.5 rounded-md shadow font-semibold text-center transition duration-300 text-sm">
                                View
                            </a>

                            @if(Auth::id() == $vendor->user_id)
                                <a href="{{ route('vendors.edit', $vendor->id) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1.5 rounded-md shadow font-semibold text-center transition duration-300 text-sm">
                                    Edit
                                </a>       
                                <a href="{{ route('vendors.promote', $vendor->id) }}" class="bg-pink-500 hover:bg-pink-600 text-white px-3 py-1.5 rounded-md shadow text-sm">
                                    Promote
                                </a>
                                <form action="{{ route('vendors.destroy', $vendor->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this vendor?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1.5 rounded-md shadow font-semibold text-center transition duration-300 text-sm">
                                        Delete
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-12">
            {{ $vendors->appends(request()->query())->links() }}
        </div>
    @else
        <p class="text-gray-500 text-center mt-16 text-lg">No vendors found.</p>
    @endif
</x-app-layout>
