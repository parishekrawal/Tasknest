<x-app-layout>
<div class="max-w-4xl mx-auto p-6">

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

    <div class="flex items-center justify-between mb-4 animate-fade-in-down">
        <h2 class="text-2xl font-bold bg-gradient-to-r from-indigo-600 to-blue-500 bg-clip-text text-transparent">
            💬 Chat Support
        </h2>
        <a href="{{ route('chat.index') }}" 
           class="text-sm text-gray-500 hover:text-blue-600 transition">← Back to Conversations</a>
    </div>

    <div class="bg-white border border-gray-200 rounded-2xl shadow-xl overflow-hidden animate-fade-in-up">
        <div class="bg-gradient-to-r from-blue-50 via-indigo-50 to-blue-100 border-b border-gray-200 py-3 px-4">
            <h3 class="text-sm font-semibold text-gray-700">Conversation #{{ $conversation->id }}</h3>
            <p class="text-xs text-gray-500">Started {{ $conversation->created_at->diffForHumans() }}</p>
        </div>

        <div id="chatBox" class="h-96 overflow-y-auto p-4 space-y-4 bg-gradient-to-br from-blue-50 to-indigo-100">
            @if(!empty($conversation->messages))
                @foreach($conversation->messages as $message)
                    @if($message->sender_id === Auth::id())
                        <div class="flex justify-end animate-fade-in">
                            <div class="bg-gradient-to-r from-indigo-600 to-blue-500 text-white px-4 py-2 rounded-2xl shadow-md max-w-xs message-bubble-right">
                                <p>{{ $message->message }}</p>
                                <div class="text-xs text-indigo-100 mt-1 text-right">{{ $message->created_at->format('h:i A') }}</div>
                            </div>
                        </div>
                    @else
                        <div class="flex justify-start animate-fade-in">
                            <div class="bg-white text-gray-800 px-4 py-2 rounded-2xl shadow-md max-w-xs message-bubble-left">
                                <p>{{ $message->message }}</p>
                                <div class="text-xs text-gray-500 mt-1">{{ $message->created_at->format('h:i A') }}</div>
                            </div>
                        </div>
                    @endif
                @endforeach
            @endif
        </div>

        <form id="chatForm" action="{{ route('chat.send', $conversation->id) }}" method="POST" class="flex items-center border-t border-gray-300 bg-white px-3">
            @csrf
            <input type="text" name="message" id="messageInput" placeholder="Type your message..."
                   class="flex-1 p-3 text-gray-700 border-none outline-none focus:ring-0"
                   required>

            <button type="submit" id="sendBtn" class="flex items-center gap-2 bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-5 py-2.5 rounded-lg shadow-md hover:shadow-lg transform hover:scale-105 transition duration-300 ease-in-out">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M5 13l4 4L19 7" />
                </svg>
                Send
            </button>
        </form>
    </div>
</div>

<script>
const chatBox = document.getElementById('chatBox');
const form = document.getElementById('chatForm');
const input = document.getElementById('messageInput');

function loadMessages() {
    fetch("{{ route('chat.fetch', $conversation->id) }}")
        .then(response => response.json())
        .then(messages => {
            chatBox.innerHTML = '';
            messages.forEach(msg => {
                const isMine = msg.sender_id === {{ Auth::id() }};
                const bubble = document.createElement('div');
                bubble.className = `flex ${isMine ? 'justify-end' : 'justify-start'} mb-2`;
                bubble.innerHTML = `
                    <div class="${isMine ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-800'} px-4 py-2 rounded-lg max-w-xs animate-fadeIn">
                        ${msg.message}
                        <div class="text-xs ${isMine ? 'text-gray-200' : 'text-gray-500'} mt-1">
                            ${new Date(msg.created_at).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })}
                        </div>
                    </div>
                `;
                chatBox.appendChild(bubble);
            });
            chatBox.scrollTop = chatBox.scrollHeight;
        });
}

form.addEventListener('submit', e => {
    e.preventDefault();
    const message = input.value.trim();
    if (!message) return;

    fetch(form.action, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ message })
    })
    .then(res => res.ok && loadMessages()) 
    .then(() => input.value = '') 
    .catch(console.error);
});

setInterval(loadMessages, 5000);
loadMessages();

document.head.insertAdjacentHTML('beforeend', `
<style>
@keyframes fadeIn {
  from { opacity: 0; transform: translateY(5px); }
  to { opacity: 1; transform: translateY(0); }
}
.animate-fadeIn {
  animation: fadeIn 0.3s ease-in-out;
}
</style>
`);
</script>

<style>
@keyframes fade-in {
    from { opacity: 0; transform: translateY(8px); }
    to { opacity: 1; transform: translateY(0); }
}
.animate-fade-in { animation: fade-in 0.4s ease-out; }

@keyframes fade-in-up {
    from { opacity: 0; transform: translateY(15px); }
    to { opacity: 1; transform: translateY(0); }
}
.animate-fade-in-up { animation: fade-in-up 0.6s ease-out; }

@keyframes fade-in-down {
    from { opacity: 0; transform: translateY(-15px); }
    to { opacity: 1; transform: translateY(0); }
}
.animate-fade-in-down { animation: fade-in-down 0.6s ease-out; }

@keyframes bounce-in {
    0% { transform: scale(0.8); opacity: 0; }
    50% { transform: scale(1.05); opacity: 1; }
    100% { transform: scale(1); }
}
.animate-bounce-in { animation: bounce-in 0.6s ease-out; }

.message-bubble-right {
    animation: fade-in 0.5s ease-out;
    border-bottom-right-radius: 4px;
}
.message-bubble-left {
    animation: fade-in 0.5s ease-out;
    border-bottom-left-radius: 4px;
}
</style>
</x-app-layout>
