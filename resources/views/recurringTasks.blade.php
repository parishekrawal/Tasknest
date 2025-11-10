<x-app-layout>

    <x-slot name="header">
        <h2 class="text-3xl font-semibold text-gray-900 tracking-tight flex items-center gap-2">
            <svg class="w-7 h-7 text-blue-600" fill="none" stroke="currentColor" stroke-width="2"
                viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round"
                d="M4 6h16M4 12h16M4 18h16"/></svg>
            Recurring Tasks
        </h2>
    </x-slot>

    <div class="max-w-6xl mx-auto mt-10 px-6">
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm text-left text-gray-800">
                    <thead class="bg-gray-100 text-gray-700 uppercase text-xs tracking-wider">
                        <tr>
                            <th class="px-6 py-3">ID</th>
                            <th class="px-6 py-3">Title</th>
                            <th class="px-6 py-3">Recurring</th>
                            <th class="px-6 py-3">Recurring Type</th>
                            <th class="px-6 py-3 text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($recurringTasks as $task)
                            <tr class="hover:bg-gray-50 transition duration-150">
                                <td class="px-6 py-4 font-medium text-gray-900">{{ $task->id }}</td>
                                <td class="px-6 py-4">{{ $task->title }}</td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center px-2 py-1 rounded text-xs font-medium
                                        {{ $task->recurring ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                        {{ $task->recurring ? 'Active' : 'Paused' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 capitalize">{{ $task->recurrence_type }}</td>
                                <td class="px-6 py-4 text-center">
                                    <form action="{{ route('recurring.update', $task->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" name="recurring" value="{{ $task->recurring ? '0' : '1' }}"
                                            class="inline-flex items-center px-4 py-2 text-sm font-semibold rounded-md shadow-sm
                                                {{ $task->recurring
                                                    ? 'bg-red-600 hover:bg-red-700 text-white focus:ring-4 focus:ring-red-300'
                                                    : 'bg-green-600 hover:bg-green-700 text-white focus:ring-4 focus:ring-green-300' }}
                                                transition duration-200">
                                            @if($task->recurring)
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" stroke-width="2"
                                                    viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M10 9v6m4-6v6m-9 6h14a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2z"/></svg>
                                                Pause
                                            @else
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" stroke-width="2"
                                                    viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M5 3l14 9-14 9V3z"/></svg>
                                                Resume
                                            @endif
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-6 text-gray-500">No recurring tasks found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</x-app-layout>
