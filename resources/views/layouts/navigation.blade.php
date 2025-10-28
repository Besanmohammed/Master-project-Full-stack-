<nav x-data="{ open: false }" class="bg-white border-b border-gray-100 shadow-sm">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">

            <div class="flex-shrink-0 flex items-center">
                <a href="{{ route('restaurants.index') }}" class="text-2xl font-extrabold text-orange-500 hover:text-orange-600">
                    Talabi
                </a>
            </div>

            <div class="hidden space-x-8 sm:flex sm:items-center">
                <a href="{{ route('restaurants.index') }}" class="text-gray-700 hover:text-orange-500 font-semibold">Restaurants</a>

                @auth
                    <a href="{{ route('orders.index') }}" class="text-gray-700 hover:text-orange-500 font-semibold">My Orders</a>

                    <a href="{{ route('cart.index') }}" class="relative text-gray-700 hover:text-orange-500 font-semibold">
                        Cart
                        <span id="cart-count" class="absolute -top-2 -right-3 bg-orange-500 text-white text-xs rounded-full px-1.5 py-0.5">
                            {{ \App\Models\Cart::where('user_id', Auth::id())->count() }}
                        </span>
                    </a>
                @endauth
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6">
                @auth
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="flex items-center text-sm font-medium text-gray-700 hover:text-orange-500 focus:outline-none transition">
                                <div>{{ Auth::user()->name }}</div>
                                <div class="ms-1">
                                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                              d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                              clip-rule="evenodd"/>
                                    </svg>
                                </div>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')">Profile</x-dropdown-link>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                                 onclick="event.preventDefault(); this.closest('form').submit();">
                                    Log Out
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @else
                    <a href="{{ route('login') }}" class="text-gray-700 hover:text-orange-500 font-semibold">Login</a>
                    <a href="{{ route('register') }}" class="text-gray-700 hover:text-orange-500 font-semibold">Register</a>
                @endauth
            </div>
        </div>
    </div>
</nav>


<script>
document.addEventListener('DOMContentLoaded', () => {
    const cartForms = document.querySelectorAll('.cart-form');

    cartForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();

            fetch(this.action, {
                method: 'POST',
                body: new FormData(this),
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    updateCartCount(data.cart_count);
                }
            });
        });
    });
});

function updateCartCount(count) {
    const cartCount = document.getElementById('cart-count');
    if (cartCount) {
        cartCount.textContent = count;
    }
}
</script>
