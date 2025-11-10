<x-app-layout>
    <div class="max-w-4xl mx-auto p-6 bg-white rounded-lg shadow-lg">
        <h2 class="text-3xl font-bold text-center text-transparent bg-clip-text bg-gradient-to-r from-indigo-500 to-pink-500 mb-8">
            Add New Vendor
        </h2>

        <form action="{{ route('vendors.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div>
                <label for="name" class="block text-sm font-medium text-gray-700">Business Name</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required
                    class="mt-2 block w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                @error('name')
                    <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="category" class="block text-sm font-medium text-gray-700">Category</label>
                <select id="category" name="category" required onchange="toggleCustomCategoryField()"
                    class="mt-2 block w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="">Select a Category</option>
                    <option value="electrician" {{ old('category') == 'electrician' ? 'selected' : '' }}>Electrician</option>
                    <option value="plumber" {{ old('category') == 'plumber' ? 'selected' : '' }}>Plumber</option>
                    <option value="salon" {{ old('category') == 'salon' ? 'selected' : '' }}>Salon</option>
                    <option value="caterer" {{ old('category') == 'caterer' ? 'selected' : '' }}>Caterer</option>
                    <option value="photographer" {{ old('category') == 'photographer' ? 'selected' : '' }}>Photographer</option>
                    <option value="event_planner" {{ old('category') == 'event_planner' ? 'selected' : '' }}>Event Planner</option>
                    <option value="cleaning_service" {{ old('category') == 'cleaning_service' ? 'selected' : '' }}>Cleaning Service</option>
                    <option value="landscaping" {{ old('category') == 'landscaping' ? 'selected' : '' }}>Landscaping</option>
                    <option value="painter" {{ old('category') == 'painter' ? 'selected' : '' }}>Painter</option>
                    <option value="other" {{ old('category') == 'other' ? 'selected' : '' }}>Other</option>
                </select>
                @error('category')
                    <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div id="custom-category-container" style="display: none;">
                <label for="custom_category" class="block text-sm font-medium text-gray-700">Enter Custom Category</label>
                <input type="text" id="custom_category" name="custom_category" value="{{ old('custom_category') }}"
                    class="mt-2 block w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                @error('custom_category')
                    <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                <textarea id="description" name="description" rows="4"
                    class="mt-2 block w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">{{ old('description') }}</textarea>
                @error('description')
                    <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <div>
                    <label for="phone" class="block text-sm font-medium text-gray-700">Phone</label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone') }}"
                        class="mt-2 block w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                    @error('phone')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                        class="mt-2 block w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                    @error('email')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="city" class="block text-sm font-medium text-gray-700">City</label>
                    <input type="text" id="city" name="city" value="{{ old('city') }}"
                        class="mt-2 block w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                    @error('city')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="address" class="block text-sm font-medium text-gray-700">Address</label>
                <textarea id="address" name="address" rows="3"
                    class="mt-2 block w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">{{ old('address') }}</textarea>
                @error('address')
                    <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Rating</label>
                <div class="flex items-center space-x-1">
                    @for ($i = 1; $i <= 5; $i++)
                        <input type="radio" name="rating" id="star{{ $i }}" value="{{ $i }}" class="hidden" {{ old('rating') == $i ? 'checked' : '' }}>
                        <label for="star{{ $i }}" class="cursor-pointer text-gray-300 hover:text-yellow-400 text-2xl">★</label>
                    @endfor
                </div>
                @error('rating')
                    <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="image" class="block text-sm font-medium text-gray-700">Business Logo/Image</label>
                <input type="file" id="image" name="image"
                    class="mt-2 block w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                @error('image')
                    <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end mt-4">
                <button type="submit"
                    class="px-6 py-3 bg-gradient-to-r from-indigo-500 to-pink-500 text-white rounded-lg shadow-md hover:bg-indigo-600 transform transition duration-200 hover:scale-105">
                    Save Vendor
                </button>
            </div>
        </form>
    </div>

    <script>
        function toggleCustomCategoryField() {
            var categorySelect = document.getElementById('category');
            var customCategoryContainer = document.getElementById('custom-category-container');
            if (categorySelect.value === 'other') {
                customCategoryContainer.style.display = 'block';
            } else {
                customCategoryContainer.style.display = 'none';
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            toggleCustomCategoryField();

            const stars = document.querySelectorAll('label[for^="star"]');
            stars.forEach(star => {
                star.addEventListener('mouseenter', () => {
                    const value = parseInt(star.htmlFor.replace('star', ''));
                    stars.forEach((s, i) => {
                        s.classList.toggle('text-yellow-400', i < value);
                    });
                });
                star.addEventListener('mouseleave', () => {
                    const checked = document.querySelector('input[name="rating"]:checked');
                    const value = checked ? parseInt(checked.value) : 0;
                    stars.forEach((s, i) => {
                        s.classList.toggle('text-yellow-400', i < value);
                    });
                });
            });
        });
    </script>
</x-app-layout>
