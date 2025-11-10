<x-app-layout>
    <div class="max-w-md mx-auto mt-10 p-6 bg-white rounded shadow" style="text-align:center">
        <h2 class="text-xl font-bold mb-4 text-center">Choose Your Role</h2>

        <form method="POST" action="{{ route('choose.role.store') }}">
            @csrf

            <div class="mb-4">
                <label for="role" class="block font-semibold mb-1">Select Role</label>
                <select id="role" name="role" class="w-full border rounded p-2"style="width:25%" required>
                    <option value="">-- Select --</option>
                    <option value="individual">Individual User</option>
                    <option value="business">Business Owner</option>
                </select>
                @error('role')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="button-88">
                Continue
            </button>
        </form>
    </div>
</x-app-layout>
