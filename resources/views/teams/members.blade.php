<x-app-layout>
    <div class="max-w-6xl mx-auto mt-12 bg-white border border-gray-200 shadow-2xl rounded-2xl p-10 space-y-10">
        <div class="flex items-center justify-between border-b border-gray-200 pb-6">
            <div class="flex items-center gap-3">
                <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" stroke-width="2"
                     viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M17 20h5v-2a4 4 0 0 0-4-4h-4m-6 6H3v-2a4 4 0 0 1 4-4h4m0-4a4 4 0 1 0 0-8 4 4 0 0 0 0 8zm6 0a4 4 0 1 0 0-8 4 4 0 0 0 0 8z"/>
                </svg>
                <h2 class="text-3xl font-semibold text-gray-900">Team Members</h2>
            </div>
        </div>

        @if(session('success'))
            <div 
                x-data="{ show: true }" 
                x-show="show" 
                x-init="setTimeout(() => show = false, 5000)"
                class="fixed top-6 right-6 z-50 flex items-center gap-3 bg-green-600 text-white px-6 py-3 rounded-xl shadow-lg transition-all duration-300 ease-in-out"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                     viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                </svg>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
        @endif

        @isset($team->owner_id)
            @if($team->owner_id === Auth::id())
                <form action="{{ route('team.members.add') }}" method="POST" 
                      class="flex flex-col sm:flex-row items-center gap-3">
                    @csrf
                    <input type="email" name="email" placeholder="Enter user email to add" required
                           class="w-full sm:flex-1 border border-gray-300 rounded-lg px-4 py-2.5 text-gray-700 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 placeholder-gray-400 transition duration-200">
                    <button type="submit"
                            class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2.5 rounded-lg shadow focus:ring-4 focus:ring-blue-300 transition duration-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                        </svg>
                        Add Member
                    </button>
                </form>
            @endif
        @endisset

        <div class="overflow-x-auto border border-gray-200 rounded-xl shadow">
            <table class="min-w-full text-sm text-gray-800">
                <thead class="bg-gray-50">
                    <tr class="text-left text-gray-600 font-semibold uppercase tracking-wider text-xs">
                        <th class="px-6 py-3">Name</th>
                        <th class="px-6 py-3">Email</th>
                        <th class="px-6 py-3">Role</th>
                        <th class="px-6 py-3 text-center">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @isset($team->users)
                        @forelse($team->users as $member)
                            <tr class="hover:bg-gray-50 transition duration-150">
                                <td class="px-6 py-4 flex items-center gap-3 font-medium text-gray-900">
                                    <div class="w-9 h-9 flex items-center justify-center rounded-full bg-blue-100 text-blue-700 font-bold uppercase">
                                        {{ substr($member->name, 0, 1) }}
                                    </div>
                                    {{ $member->name }}
                                </td>

                                <td class="px-6 py-4">{{ $member->email }}</td>

                                <td class="px-6 py-4">
                                    @if($member->pivot->role === 'owner')
                                        <span class="inline-flex items-center px-2.5 py-1 text-xs font-medium bg-yellow-100 text-yellow-700 rounded-md">
                                            👑 Owner
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 text-xs font-medium bg-blue-100 text-blue-700 rounded-md">
                                            👤 Member
                                        </span>
                                    @endif
                                </td>

                                <td class="px-6 py-4 text-center">
                                    @if($member->pivot->role === 'member')
                                        <form action="{{ route('team.members.remove', $member->id) }}" method="POST"
                                              onsubmit="return confirm('Are you sure you want to remove this member?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="inline-flex items-center gap-2 bg-red-600 hover:bg-red-700 text-white text-sm font-medium px-4 py-1.5 rounded-lg shadow focus:ring-4 focus:ring-red-300 transition duration-200">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                                     viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          d="M6 18L18 6M6 6l12 12"/>
                                                </svg>
                                                Remove
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-gray-400 text-sm italic">Owner</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-6 text-center text-gray-500 italic">
                                    No team members yet.
                                </td>
                            </tr>
                        @endforelse
                    @endisset
                </tbody>
            </table>
        </div>

        @if(!empty($memberStats))
            <div class="bg-gray-50 border border-gray-200 rounded-xl p-5 shadow-sm">
                <h2 class="text-lg font-semibold text-gray-800 mb-4">📊 Team Member Performance (This Month)</h2>

                <div class="overflow-x-auto">
                    <table class="min-w-full border border-gray-200 text-sm text-gray-700">
                        <thead class="bg-white">
                            <tr>
                                <th class="border border-gray-200 px-4 py-2 text-left">Member</th>
                                <th class="border border-gray-200 px-4 py-2 text-left text-green-600">Completed</th>
                                <th class="border border-gray-200 px-4 py-2 text-left text-yellow-600">Pending</th>
                                <th class="border border-gray-200 px-4 py-2 text-left text-red-600">Cancelled</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($memberStats as $member)
                                <tr class="hover:bg-white transition">
                                    <td class="border border-gray-200 px-4 py-2 font-medium">{{ $member['name'] }}</td>
                                    <td class="border border-gray-200 px-4 py-2 text-green-700">{{ $member['completed'] }}</td>
                                    <td class="border border-gray-200 px-4 py-2 text-yellow-700">{{ $member['pending'] }}</td>
                                    <td class="border border-gray-200 px-4 py-2 text-red-700">{{ $member['cancelled'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
