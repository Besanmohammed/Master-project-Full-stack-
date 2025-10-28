<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-gray-50">
        <div class="bg-white p-8 rounded-2xl shadow-lg w-full max-w-md">
            <h1 class="text-3xl font-extrabold text-orange-500 mb-6 text-center">Welcome to Talabi</h1>

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email -->
                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-2">Email</label>
                    <input id="email" class="w-full border border-gray-300 rounded-lg p-3 focus:ring-orange-400 focus:border-orange-400" type="email" name="email" required autofocus>
                </div>

                <!-- Password -->
                <div class="mb-6">
                    <label class="block text-gray-700 font-semibold mb-2">Password</label>
                    <input id="password" class="w-full border border-gray-300 rounded-lg p-3 focus:ring-orange-400 focus:border-orange-400" type="password" name="password" required>
                </div>

                <button type="submit" class="w-full bg-orange-500 hover:bg-orange-600 text-white font-bold py-3 rounded-lg">
                    Log In
                </button>
            </form>

            <p class="text-center text-gray-500 mt-4">
                Don’t have an account?
                <a href="{{ route('register') }}" class="text-orange-500 font-semibold">Register</a>
            </p>
        </div>
    </div>
</x-guest-layout>
