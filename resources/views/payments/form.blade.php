<x-app-layout>
<div class="flex items-center justify-center min-h-screen bg-gradient-to-br from-pink-50 via-purple-50 to-red-50 py-12 px-6">

    <div class="max-w-md w-full bg-white rounded-2xl shadow-2xl border border-gray-100 overflow-hidden animate-fade-in-up">
        
        <div class="bg-gradient-to-r from-purple-600 via-pink-500 to-red-500 text-white py-6 text-center">
            <h2 class="text-2xl font-extrabold tracking-wide">🌟 Upgrade to Business Plan</h2>
            <p class="text-sm opacity-90 mt-1">Access advanced tools & features for your growing team.</p>
        </div>

        <div class="p-8">
            <form action="{{ route('payments.make') }}" method="POST" class="space-y-6">
                @csrf

                <div class="bg-gradient-to-br from-indigo-50 to-indigo-100 border border-indigo-200 rounded-xl p-5 text-center shadow-inner">
                    <p class="text-lg font-semibold text-indigo-800">Business Plan</p>
                    <p class="text-sm text-indigo-600 mt-1">Ideal for teams & professionals</p>
                    <div class="mt-4">
                        <p class="text-4xl font-extrabold text-indigo-700">₹1000 
                            <span class="text-base text-gray-500 font-medium">/month</span>
                        </p>
                    </div>
                </div>

                <button type="submit"
                    class="w-full flex items-center justify-center gap-2 bg-gradient-to-r from-pink-500 to-red-500 
                           hover:from-pink-600 hover:to-red-600 text-white font-semibold py-3 rounded-xl 
                           shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 hover:scale-[1.02] 
                           transition-all duration-300 ease-out">
                    🚀 Proceed to Pay ₹1000
                </button>

                <p class="text-xs text-gray-400 text-center mt-6">
                    🔒 Secure payment powered by 
                    <span class="font-semibold text-indigo-600">Razorpay</span>
                </p>
            </form>
        </div>
    </div>
</div>

<style>
@keyframes fade-in-up {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}
.animate-fade-in-up { animation: fade-in-up 0.6s ease-out forwards; }
</style>
</x-app-layout>
