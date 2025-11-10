<x-app-layout>
<div class="max-w-5xl mx-auto px-6 py-10">

   @if(session('success'))
            <div x-data="{ show: true }"
                x-show="show"
                x-init="setTimeout(() => show = false, 6000)"
                class="fixed top-4 right-4 z-50 flex items-center gap-3 bg-green-600 text-white px-6 py-3 rounded-xl shadow-lg transition transform ease-in-out duration-500">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
            {{ session('success') }}
        </div>
    @endif

    <div class="flex items-center justify-between mb-8">
        <div class="animate-fade-in-down">
            <h1 class="text-3xl font-extrabold bg-gradient-to-r from-blue-600 via-indigo-500 to-purple-500 bg-clip-text text-transparent">
                💬 Chat Support Center
            </h1>
            <p class="text-gray-500 mt-1 text-sm">Get help or track your past conversations easily.</p>
        </div>

        <form action="{{ route('chat.start') }}" method="POST" class="animate-fade-in">
            @csrf
            <button type="submit" 
                class="flex items-center gap-2 bg-gradient-to-r from-indigo-500 to-blue-600 text-white px-5 py-2.5 rounded-lg shadow-md hover:shadow-lg transform hover:scale-105 transition duration-300 ease-in-out">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                New Chat
            </button>
        </form>
    </div>
    
    @if($conversations->count() > 0)
        <div class="bg-white border border-gray-200 rounded-2xl shadow-xl overflow-hidden animate-fade-in-up">
            <ul class="divide-y divide-gray-100">
                @foreach($conversations as $conversation)
                    <li>
                        <a href="{{ route('chat.show', $conversation->id) }}"
                           class="block px-6 py-5 hover:bg-gradient-to-r from-indigo-50 to-blue-50 transition duration-300 flex justify-between items-center group">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-800 group-hover:text-indigo-600 transition">
                                    Conversation #{{ $conversation->id }}
                                </h3>
                                <p class="text-sm text-gray-500">
                                    Started {{ $conversation->created_at->diffForHumans() }}
                                </p>
                            </div>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-400 group-hover:text-indigo-500 transition transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    @else

        <div class="text-center bg-gradient-to-br from-blue-50 to-indigo-100 rounded-2xl shadow-inner py-10 px-6 animate-fade-in-up">
            <img src="https://cdn-icons-png.flaticon.com/512/4076/4076500.png" 
                 alt="No chats" 
                 class="w-24 h-24 mx-auto opacity-90 mb-4 animate-float">
            <h3 class="text-2xl font-semibold text-gray-700 mb-2">No Conversations Yet</h3>
            <p class="text-gray-500 mb-6">Start a new chat to get instant help from support.</p>
            <form action="{{ route('chat.start') }}" method="POST">
                @csrf
                <button type="submit" 
                        class="bg-gradient-to-r from-blue-600 to-indigo-500 text-blue px-6 py-3 rounded-lg shadow-md hover:shadow-lg hover:scale-105 transition duration-300 ease-in-out">
                    Start New Chat
                </button>
            </form>
        </div>
    @endif
</div>

<style>
@keyframes float {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-6px); }
}
.animate-float { animation: float 3s ease-in-out infinite; }

@keyframes fade-in {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}
.animate-fade-in { animation: fade-in 0.6s ease-out forwards; }

@keyframes fade-in-up {
    from { opacity: 0; transform: translateY(15px); }
    to { opacity: 1; transform: translateY(0); }
}
.animate-fade-in-up { animation: fade-in-up 0.8s ease-out forwards; }

@keyframes fade-in-down {
    from { opacity: 0; transform: translateY(-15px); }
    to { opacity: 1; transform: translateY(0); }
}
.animate-fade-in-down { animation: fade-in-down 0.8s ease-out forwards; }

@keyframes bounce-in {
    0% { transform: scale(0.8); opacity: 0; }
    50% { transform: scale(1.05); opacity: 1; }
    100% { transform: scale(1); }
}
.animate-bounce-in { animation: bounce-in 0.6s ease-out forwards; }
</style>
</x-app-layout>
