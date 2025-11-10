<x-app-layout>
    @php
        $role = Auth::user()->role;
    @endphp

    <x-slot name="header">
        <h2 class="text-3xl font-semibold text-gray-900 tracking-tight flex items-center gap-2">
            <svg class="w-7 h-7 text-blue-600" fill="none" stroke="currentColor" stroke-width="2"
                viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round"
                d="M12 4v16m8-8H4"/></svg>
            Edit Task
        </h2>
    </x-slot>

    <div class="p-6 max-w-3xl mx-auto mt-8">
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8 transition-all duration-300 hover:shadow-xl">

            @if ($errors->any())
                <div class="mb-6 p-4 rounded-lg bg-red-50 border border-red-200 text-red-700">
                    <strong class="font-semibold">Whoops! Something went wrong:</strong>
                    <ul class="mt-2 list-disc list-inside text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('tasks.update', $task->id) }}" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-sm font-semibold text-gray-800 mb-2">Task Title</label>
                    <input type="text" name="title" value="{{ old('title', $task->title) }}"
                        class="w-full rounded-lg border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 placeholder-gray-400"
                        placeholder="e.g. Schedule team meeting">
                    @error('title')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-800 mb-2">Notes</label>
                    <textarea name="notes" rows="4"
                        class="w-full rounded-lg border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 placeholder-gray-400 resize-none"
                        placeholder="Add additional details or objectives...">{{ old('notes', $task->notes) }}</textarea>
                    @error('notes')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-800 mb-2">Date</label>
                        <input type="date" name="date" value="{{ old('date', $task->date) }}"
                            class="w-full rounded-lg border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        @error('date')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-800 mb-2">Time</label>
                        <input type="time" name="time" value="{{ old('time', $task->time) }}"
                            class="w-full rounded-lg border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        @error('time')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-800 mb-2">Category</label>
                    <select name="category" id="category"
                        class="w-full rounded-lg border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Select Category</option>
                        @if($role === 'business')
                            <option value="appointments" {{ old('category', $task->category) == 'appointments' ? 'selected' : '' }}>Appointments</option>
                            <option value="meetings" {{ old('category', $task->category) == 'meetings' ? 'selected' : '' }}>Meetings</option>
                        @else
                            <option value="bill_payments" {{ old('category', $task->category) == 'bill_payments' ? 'selected' : '' }}>Bill Payments</option>
                            <option value="car_service" {{ old('category', $task->category) == 'car_service' ? 'selected' : '' }}>Car Service</option>
                        @endif
                        <option value="other" {{ old('category', $task->category) == 'other' ? 'selected' : '' }}>Other</option>
                    </select>

                    <input type="text" id="otherCategory" name="other_category"
                        value="{{ old('other_category', $task->other_category) }}"
                        class="mt-3 {{ old('category', $task->category) == 'other' ? '' : 'hidden' }} w-full rounded-lg border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 placeholder-gray-400"
                        placeholder="Enter custom category">

                    @error('category')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                    @error('other_category')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-800 mb-2">Repeat</label>
                    <select name="recurrence_type"
                        class="w-full rounded-lg border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="none" {{ old('recurrence_type', $task->recurrence_type) == 'none' ? 'selected' : '' }}>None</option>
                        <option value="daily" {{ old('recurrence_type', $task->recurrence_type) == 'daily' ? 'selected' : '' }}>Daily</option>
                        <option value="weekly" {{ old('recurrence_type', $task->recurrence_type) == 'weekly' ? 'selected' : '' }}>Weekly</option>
                        <option value="monthly" {{ old('recurrence_type', $task->recurrence_type) == 'monthly' ? 'selected' : '' }}>Monthly</option>
                        <option value="yearly" {{ old('recurrence_type', $task->recurrence_type) == 'yearly' ? 'selected' : '' }}>Yearly</option>
                    </select>
                    @error('recurrence_type')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="priority" class="block text-sm font-semibold text-gray-800 mb-2">Priority</label>
                    <select name="priority" id="priority"
                        class="w-full rounded-lg border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="low" {{ old('priority', $task->priority) == 'low' ? 'selected' : '' }}>Low 🟢</option>
                        <option value="medium" {{ old('priority', $task->priority) == 'medium' ? 'selected' : '' }}>Medium 🟡</option>
                        <option value="high" {{ old('priority', $task->priority) == 'high' ? 'selected' : '' }}>High 🔴</option>
                    </select>
                    @error('priority')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="attachment" class="block text-sm font-semibold text-gray-800 mb-2 uploadLabel">
                        Upload File (PDF/Image)
                    </label>
                    <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 text-center hover:border-blue-400 transition duration-200">
                        <input type="file" name="attachment" accept=".pdf,.jpg,.jpeg,.png"
                            class="block w-full text-sm text-gray-700 cursor-pointer focus:ring-blue-500 focus:border-blue-500 uploadFile">
                        <p class="text-xs text-gray-500 mt-2">Accepted: PDF, JPG, PNG</p>
                    </div>

                    @if($task->attachment)
                        <p class="text-sm text-gray-600 mt-3">
                            Current File:
                            <a href="{{ asset('storage/'.$task->attachment) }}" target="_blank" class="text-blue-600 underline">
                                View Attachment
                            </a>
                        </p>
                    @endif

                    @error('attachment')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-800 mb-2">Assign To</label>
                    <select name="assigned_to"
                        class="w-full rounded-lg border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">-- Select Member --</option>
                        @isset(Auth::user()->teams()->first()->users)
                            @foreach(Auth::user()->teams()->first()->users as $member)
                                <option value="{{ $member->id }}" {{ old('assigned_to', $task->assigned_to) == $member->id ? 'selected' : '' }}>
                                    {{ $member->name }}
                                </option>
                            @endforeach
                        @endisset
                    </select>
                </div>

                <div class="pt-4">
                    <button type="submit"
                        class="w-full flex justify-center items-center gap-2 bg-gradient-to-r from-blue-600 to-blue-700 text-white font-semibold py-3 rounded-lg shadow-md hover:from-blue-700 hover:to-blue-800 focus:ring-4 focus:ring-blue-300 transition duration-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 4v16m8-8H4"/></svg>
                        Update Task
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const categorySelect = document.getElementById('category');
        const otherCategoryInput = document.getElementById('otherCategory');
        window.userType = "{{ auth()->user()->role }}";

        categorySelect.addEventListener('change', function() {
            if (this.value === 'other') {
                otherCategoryInput.classList.remove('hidden');
                otherCategoryInput.setAttribute('required', 'required');
            } else {
                otherCategoryInput.classList.add('hidden');
                otherCategoryInput.removeAttribute('required');
            }
        });

        if (window.userType === 'business') {
            const uploadLabel = document.querySelector(".uploadLabel");
            const uploadFile = document.querySelector(".uploadFile");

            uploadLabel.textContent = 'Upload Company Logo';
            uploadFile.setAttribute('accept', '.jpg,.jpeg,.png');
        }
    </script>
</x-app-layout>
