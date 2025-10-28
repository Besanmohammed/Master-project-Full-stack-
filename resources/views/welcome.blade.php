<x-guest-layout>
    <div class="min-h-screen bg-gradient-to-br from-orange-50 to-white flex flex-col items-center justify-center px-4">

        <h1 class="text-4xl md:text-5xl font-extrabold text-orange-500 mb-4 text-center">
            Welcome to Talabi
        </h1>
        <p class="text-gray-600 mb-8 text-center text-lg md:text-xl">
            Order your favorite meals easily
        </p>

        <div class="flex flex-col sm:flex-row gap-4">
            <a href="{{ route('login') }}"
               class="bg-orange-500 hover:bg-orange-600 text-white font-semibold py-3 px-8 rounded-lg transition duration-200 shadow-md hover:shadow-lg text-center">
               Log In
            </a>
            <a href="{{ route('register') }}"
               class="bg-white border border-orange-500 text-orange-500 font-semibold py-3 px-8 rounded-lg hover:bg-orange-50 transition duration-200 shadow-md hover:shadow-lg text-center">
               Register
            </a>
        </div>

        <p class="mt-8 text-gray-500 text-center text-sm md:text-base">
            Start exploring restaurants and delicious meals now!
        </p>
    </div>
</x-guest-layout>
