<x-app-layout>
    @if(session('notification') || session('success'))
        <div x-data="{ show: true }"
             x-show="show"
             x-init="setTimeout(() => show = false, 5000)"
             class="fixed top-6 right-6 z-50 flex items-center gap-3 bg-emerald-600 text-white px-6 py-3 rounded-xl shadow-lg transform transition-all duration-500 ease-in-out">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round"
                d="M5 13l4 4L19 7"/></svg>
            <p class="font-medium text-sm">
                {{ session('notification') ?? session('success') }}
            </p>
        </div>
    @endif

    <div class="max-w-7xl mx-auto px-6 py-10">

        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-10">
            <div>
                <h1 class="text-3xl font-semibold text-gray-900 tracking-tight flex items-center gap-2">
                    <svg class="w-7 h-7 text-indigo-600" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round"
                        d="M8 7V3m8 4V3m-9 8h10m-7 4h4m5 6H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2z"/></svg>
                    Tasks
                </h1>
                <p class="text-gray-500 text-sm mt-1">
                    Manage your personal tasks and reminders.
                </p>
            </div>
            <a href="{{ route('tasks.create') }}"
               class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white font-medium px-5 py-2.5 rounded-lg shadow-sm focus:ring-4 focus:ring-indigo-300 transition duration-200">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                    viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round"
                    d="M12 4v16m8-8H4"/></svg>
                New Task
            </a>
        </div>

        @if($habit)
            <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 text-white p-6 shadow-lg hover:shadow-xl transition mb-10">
                <div class="relative z-10">
                    <h3 class="text-lg font-semibold">Smart Suggestion ✨</h3>
                    <p class="mt-2 text-sm opacity-90">
                        You often create tasks in the <strong>{{ ucfirst($habit) }}</strong> category.
                        Would you like a reminder tomorrow?
                    </p>
                    <form action="{{ route('remind.me') }}" method="POST" class="mt-4">
                        @csrf
                        <button class="bg-white text-indigo-600 px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-100 transition">
                            Yes, remind me
                        </button>
                    </form>
                </div>
                <div class="absolute top-0 right-4 text-8xl text-white/20 font-black select-none">💡</div>
            </div>
        @endif

        <form method="GET" action="{{ route('tasks.index') }}" class="mb-10 bg-white border border-gray-200 rounded-xl shadow p-6">
            <div class="flex flex-wrap items-end gap-4">
                <div class="flex-1 min-w-[150px]">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Date</label>
                    <select name="date_filter" class="w-full border-gray-300 rounded-md px-3 py-2">
                        <option value="">-- Select --</option>
                        <option value="today" {{ request('date_filter') == 'today' ? 'selected' : '' }}>Today</option>
                        <option value="this_week" {{ request('date_filter') == 'this_week' ? 'selected' : '' }}>This Week</option>
                    </select>
                </div>

                <div class="flex-1 min-w-[150px]">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Priority</label>
                    <select name="priority" class="w-full border-gray-300 rounded-md px-3 py-2">
                        <option value="">-- Select --</option>
                        <option value="low" {{ request('priority') == 'low' ? 'selected' : '' }}>Low</option>
                        <option value="medium" {{ request('priority') == 'medium' ? 'selected' : '' }}>Medium</option>
                        <option value="high" {{ request('priority') == 'high' ? 'selected' : '' }}>High</option>
                    </select>
                </div>

                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-md font-semibold">
                    Apply
                </button>
            </div>
        </form>

        <div class="p-6 bg-white rounded-xl shadow mb-10">
            <h3 class="text-xl font-semibold mb-2">Task Summary</h3>
            <p>You have <b>{{ $tasksToday }}</b> tasks today, 
            <b>{{ $tasksUpcoming }}</b> upcoming, and <b>{{ $tasksOverdue }}</b> overdue.</p>
            <div class="flex flex-wrap gap-3 mt-3">
                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">Completed: {{ $completed }}</span>
                <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm">Pending: {{ $pending }}</span>
                <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm">Overdue: {{ $tasksOverdue }}</span>
            </div>
        </div>

        @isset($tasks)
            @if($tasks->isEmpty())
                <p class="text-center text-gray-500 mt-12 text-lg">No tasks found.</p>
            @else
                <div class="grid gap-6 mt-10 sm:grid-cols-2 lg:grid-cols-3 items-stretch">
                    @foreach($tasks as $task)
                        <div class="h-full group bg-white border border-gray-100 rounded-2xl shadow-sm hover:shadow-xl hover:border-indigo-200 transition-all duration-300 p-6 flex flex-col justify-between">
                            
                            <div>
                                <div class="flex justify-between items-start mb-3">
                                    <h3 class="text-lg font-semibold text-gray-900 group-hover:text-indigo-600 transition">
                                        {{ $task->title }}
                                    </h3>
                                </div>

                                <div class="flex flex-wrap gap-2 mb-3">
                                    <span class="inline-flex items-center px-2.5 py-0.5 text-xs font-medium rounded-full 
                                        @if($task->priority == 'high') bg-red-100 text-red-700
                                        @elseif($task->priority == 'medium') bg-yellow-100 text-yellow-700
                                        @else bg-green-100 text-green-700 @endif">
                                        {{ ucfirst($task->priority) }}
                                    </span>

                                    <span class="inline-flex items-center px-2.5 py-0.5 text-xs font-medium rounded-full bg-blue-100 text-blue-700">
                                        {{ ucfirst($task->category) }}
                                    </span>
                                </div>

                                <p class="text-sm text-gray-600 mb-2">
                                    📅 {{ \Carbon\Carbon::parse($task->date)->format('d M Y') }} &nbsp; ⏰ {{ \Carbon\Carbon::parse($task->time)->format('h:i A') }}
                                </p>

                                <p class="text-sm text-gray-700">
                                    👤 Assigned to:
                                    @if($task->assignedUser)
                                        <span class="font-medium">{{ $task->assignedUser->name }}</span>
                                    @else
                                        <span class="italic text-gray-400">Unassigned</span>
                                    @endif
                                </p>

                                @if($task->user)
                                    <p class="text-xs text-gray-400 mt-1">
                                        🧾 Created by {{ $task->user->name }}
                                    </p>
                                @endif

                                @if($task->notes)
                                    <p class="mt-3 text-sm bg-orange-50 border-l-4 border-orange-400 px-3 py-2 rounded-r-md text-gray-700">
                                        📝 {{ $task->notes }}
                                    </p>
                                @endif

                                @if ($task->attachment)
                                    <div class="mt-4">
                                        <p class="text-xs text-gray-500 font-semibold mb-1">📎 Attachment</p>
                                        @if(Str::endsWith($task->attachment, ['.jpg', '.jpeg', '.png']))
                                            <a href="{{ asset('storage/' . $task->attachment) }}" target="_blank">
                                                <img src="{{ asset('storage/' . $task->attachment) }}"
                                                    class="rounded-md border border-gray-200 shadow-sm hover:shadow-md transition w-full max-h-32 object-contain">
                                            </a>
                                        @else
                                            <a href="{{ asset('storage/' . $task->attachment) }}" target="_blank">
                                                <img src="{{ asset('storage/attachments/pdf.jpg') }}" 
                                                    class="rounded-md border border-gray-200 shadow-sm hover:shadow-md transition w-16 h-16 object-cover">
                                            </a>
                                        @endif
                                    </div>
                                @endif
                            </div>

                            <div class="mt-6 space-y-2">
                                <div class="flex gap-2">
                                    <a href="{{ route('tasks.edit', $task->id) }}" 
                                       class="w-full text-center bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium py-2 rounded-lg transition">
                                        ✏️ Edit
                                    </a>
                                    <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" 
                                          onsubmit="return confirm('Are you sure you want to delete this task?');" class="w-full">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="w-full bg-red-500 hover:bg-red-600 text-white text-sm font-medium py-2 rounded-lg transition">
                                            🗑️ Delete
                                        </button>
                                    </form>
                                </div>

                                <form action="{{ route('tasks.toggleStatus', $task->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                        @if(in_array($task->status, ['completed', 'cancelled'])) disabled @endif
                                        class="w-full py-2 text-sm font-semibold rounded-lg border transition
                                            @if($task->status == 'completed')
                                                bg-green-50 text-green-700 border-green-300
                                            @elseif($task->status == 'cancelled')
                                                bg-red-50 text-red-600 border-red-300
                                            @else
                                                bg-gray-800 text-white hover:bg-gray-900
                                            @endif">
                                        @if($task->status == 'completed')
                                            ✅ Completed
                                        @elseif($task->status == 'cancelled')
                                            ❌ Cancelled
                                        @else
                                            Mark as Done
                                        @endif
                                    </button>
                                </form>

                                <form action="{{ route('appointments.resend', $task->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" 
                                            class="w-full bg-amber-500 hover:bg-amber-600 text-white py-2 rounded-lg text-sm font-semibold transition">
                                        📩 Resend Confirmation
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        @else
            <p class="text-center text-gray-500 mt-12 text-lg">No tasks found.</p>
        @endisset
    </div>
</x-app-layout>
