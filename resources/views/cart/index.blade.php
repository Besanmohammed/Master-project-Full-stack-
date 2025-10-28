<x-app-layout>
    <div class="container py-5">
        <h1 class="custom-title text-center text-orange mb-5">
            My Cart
        </h1>

        @if(session('success'))
            <div id="success-alert" class="alert alert-success text-center">{{ session('success') }}</div>
            <script>
                setTimeout(() => {
                    document.getElementById('success-alert').style.display = 'none';
                }, 2000);
            </script>
        @endif

        @if($carts->isEmpty())
            <p class="text-center text-muted">Your cart is empty.</p>
        @else
            <div class="cart-grid">
                @foreach($carts as $cart)
                    <div class="card shadow border-0 rounded-4 overflow-hidden d-flex flex-column">
                        <div class="card-img-wrapper">
                            <img src="{{ asset('images/restaurants/' . $cart->meal->image) }}" alt="{{ $cart->meal->name }}">
                        </div>

                        <div class="card-body p-4 text-center flex-grow-1">
                            <h5 class="fw-bold text-orange mb-2">{{ $cart->meal->name }}</h5>
                            <p class="text-muted mb-1">Restaurant: {{ $cart->meal->restaurant->name }}</p>
                            <p class="text-muted mb-1">Unit Price: ${{ $cart->meal->price }}</p>

                            <form action="{{ route('cart.update', $cart->id) }}" method="POST" class="d-flex justify-content-center align-items-center gap-2 mb-3">
                                @csrf
                                @method('PATCH')
                                <input type="number" name="quantity" value="{{ $cart->quantity }}" min="1" class="form-control w-25 text-center">
                            </form>

                            <p class="fw-bold">Total: ${{ $cart->total_price }}</p>

                            <form action="{{ route('cart.destroy', $cart->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger rounded-pill mt-2">Remove</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <style>
        .text-orange { color: #e67e22; }
        .cart-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
        }
        .card { display: flex; flex-direction: column; max-width: 350px; width: 100%; }
        .card-img-wrapper { width: 100%; overflow: hidden; }
        .card-img-wrapper img { width: 100%; height: 200px; object-fit: cover; display: block; }
        @media (max-width: 768px) { .card-img-wrapper img { height: 180px; } }
        @media (max-width: 576px) { .card-img-wrapper img { height: 150px; } }
    </style>
</x-app-layout>
