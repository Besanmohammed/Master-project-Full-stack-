<x-app-layout>
    <div class="container py-5">
        <div class="card shadow border-0 rounded-4 mx-auto overflow-hidden responsive-card">
            <div class="image-wrapper">
                <img src="{{ asset('images/restaurants/' . $meal->image) }}"
                    alt="{{ $meal->name }}"
                    class="meal-image">
            </div>

            <div class="card-body text-center p-4">
                <h2 class="fw-bold text-orange mb-3">{{ $meal->name }}</h2>
                <p class="text-muted mb-3">{{ $meal->description }}</p>
                <h4 class="fw-bold text-orange mb-4">${{ $meal->price }}</h4>

                <form action="{{ route('cart.store', $meal->id) }}" method="POST" class="cart-form">
                    @csrf
                <div class="d-flex justify-content-center align-items-center mb-2">
                    <label for="quantity_cart_{{ $meal->id }}" class="me-2 fw-semibold text-muted">Qty:</label>
                    <input type="number" id="quantity_cart_{{ $meal->id }}" name="quantity" value="1" min="1"
                    class="form-control quantity-input">
                </div>
                <button type="submit" class="btn cart-btn w-100">
                    <i class='bx bx-cart me-2'></i> Add to Cart
                </button>
                </form>

                <a href="{{ url()->previous() }}" class="btn bg-orange text-white fw-bold mt-2">
                    ← Back to Menu
                </a>
            </div>
        </div>
    </div>

    <style>
        .text-orange { color: #e67e22; }
        .bg-orange { background-color: #e67e22; }

        .image-wrapper { width: 100%; height: 350px; overflow: hidden; }
        .meal-image { width: 100%; height: 100%; object-fit: cover; display: block; }

        .responsive-card {
            max-width: 600px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .responsive-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }

        .btn.bg-orange, .cart-btn {
            padding: 0.6rem 1.2rem;
            font-size: 1rem;
            border-radius: 0.5rem;
        }
        .btn.bg-orange:hover { background-color: #cf711f; }
        .cart-btn { background-color: #3490dc; color: #fff; }
        .cart-btn:hover { background-color: #2779bd; }

        @media (max-width: 992px) { .image-wrapper { height: 300px; } }
        @media (max-width: 768px) { .image-wrapper { height: 250px; } .responsive-card { max-width: 90%; } }
        @media (max-width: 576px) { .image-wrapper { height: 200px; } .responsive-card { max-width: 95%; } .card-body h2 { font-size: 1.4rem; } }
    </style>

    <script>
        document.querySelectorAll('.cart-form').forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                const url = this.action;
                const formData = new FormData(this);

                fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                        'Accept': 'application/json'
                    },
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    const cartCount = document.getElementById('cart-count');
                    if(cartCount) cartCount.textContent = data.cart_count;
                    alert('Item added to cart!');
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Something went wrong.');
                });
            });
        });
    </script>

    <script src="https://unpkg.com/boxicons@2.1.4/dist/boxicons.js"></script>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</x-app-layout>
