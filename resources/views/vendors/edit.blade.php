<x-app-layout>
    <div class="max-w-6xl mx-auto p-6 bg-white rounded-3xl shadow-2xl">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10">
            <h2 class="text-4xl md:text-5xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-indigo-500 to-pink-500">
                Edit Vendor Details
            </h2>
            <a href="{{ route('vendors.index') }}" 
               class="mt-4 md:mt-0 inline-block bg-gradient-to-r from-indigo-500 to-pink-500 text-white px-6 py-3 rounded-xl shadow-lg hover:scale-105 transition-transform duration-300 font-semibold">
                Back to Directory
            </a>
        </div>

        <form action="{{ route('vendors.update', $vendor->id) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                <div>
                    <h3 class="text-2xl font-semibold text-gray-800 mb-4">Vendor Image</h3>
                    <div class="w-full h-80 bg-gray-200 flex items-center justify-center text-gray-400 rounded-2xl shadow-xl">
                        @if($vendor->image)
                            <img src="{{ asset('storage/'.$vendor->image) }}" alt="{{ $vendor->name }}" class="w-full h-80 object-cover rounded-2xl shadow-xl">
                        @else
                            <div class="w-full h-full bg-gray-200 flex items-center justify-center text-gray-400">No Image Available</div>
                        @endif
                    </div>
                    <div class="mt-4">
                        <label for="image" class="block text-sm text-gray-600">Upload New Image (Optional)</label>
                        <input type="file" id="image" name="image" class="mt-2 w-full p-3 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                </div>

                <div>
                    <h3 class="text-2xl font-semibold text-gray-800 mb-4">Vendor Information</h3>
                    <div class="space-y-6">
                        <div>
                            <label for="name" class="block text-sm text-gray-600">Vendor Name</label>
                            <input type="text" id="name" name="name" value="{{ old('name', $vendor->name) }}" class="w-full p-3 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500" required>
                        </div>

                        <div>
                            <label for="category" class="block text-sm text-gray-600">Category</label>
                            <input type="text" id="category" name="category" value="{{ old('category', $vendor->category) }}" class="w-full p-3 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500" required>
                        </div>

                        <div>
                            <label for="description" class="block text-sm text-gray-600">Description</label>
                            <textarea id="description" name="description" rows="4" class="w-full p-3 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">{{ old('description', $vendor->description) }}</textarea>
                        </div>

                        <div>
                            <label for="phone" class="block text-sm text-gray-600">Phone</label>
                            <input type="text" id="phone" name="phone" value="{{ old('phone', $vendor->phone) }}" class="w-full p-3 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        </div>

                        <div>
                            <label for="email" class="block text-sm text-gray-600">Email</label>
                            <input type="email" id="email" name="email" value="{{ old('email', $vendor->email) }}" class="w-full p-3 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        </div>

                        <div>
                            <label for="city" class="block text-sm text-gray-600">City</label>
                            <input type="text" id="city" name="city" value="{{ old('city', $vendor->city) }}" class="w-full p-3 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        </div>

                        <div>
                            <label for="address" class="block text-sm text-gray-600">Address</label>
                            <input type="text" id="address" name="address" value="{{ old('address', $vendor->address) }}" class="w-full p-3 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-6">
                <h3 class="text-2xl font-semibold text-gray-800 mb-4">Rating (Optional)</h3>
                <div class="flex items-center space-x-2">
                    @for ($i = 1; $i <= 5; $i++)
                        <input type="radio" id="rating-{{ $i }}" name="rating" value="{{ $i }}" class="hidden" {{ old('rating', $vendor->rating) == $i ? 'checked' : '' }}>
                        <label for="rating-{{ $i }}" class="cursor-pointer text-3xl {{ old('rating', $vendor->rating) >= $i ? 'text-yellow-400' : 'text-gray-300' }} hover:text-yellow-400 transition duration-200">&#9733;</label>
                    @endfor
                </div>
            </div>

            <div class="mt-8 flex justify-end">
                <button type="submit" class="bg-gradient-to-r from-indigo-500 to-pink-500 text-white px-6 py-3 rounded-xl shadow-lg hover:scale-105 transition-transform duration-300 font-semibold">
                    Update Vendor
                </button>
            </div>
        </form>
    </div>

    <script>
        const stars = document.querySelectorAll('label[for^="rating-"]');
        const radioButtons = document.querySelectorAll('input[name="rating"]');

        stars.forEach((star, index) => {
            star.addEventListener('mouseenter', () => {
                for (let i = 0; i <= index; i++) {
                    stars[i].classList.add('text-yellow-400');
                }
            });

            star.addEventListener('mouseleave', () => {
                for (let i = 0; i < stars.length; i++) {
                    if (radioButtons[i].checked) {
                        stars[i].classList.add('text-yellow-400');
                    } else {
                        stars[i].classList.remove('text-yellow-400');
                    }
                }
            });

            star.addEventListener('click', () => {
                radioButtons[index].checked = true;
                for (let i = 0; i <= index; i++) {
                    stars[i].classList.add('text-yellow-400');
                }
                for (let i = index + 1; i < stars.length; i++) {
                    stars[i].classList.remove('text-yellow-400');
                }
            });
        });
    </script>
</x-app-layout>
