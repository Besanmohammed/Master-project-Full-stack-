<x-app-layout>
    <div class="container py-5">
        <h1 class="custom-title text-center text-orange mb-5">
            <i class='bx bxs-food-menu me-3'></i> {{ $restaurant->name }} Menu
        </h1>

        <div class="meals-grid">
            @foreach($meals as $meal)
                <div class="card shadow border-0 rounded-4 overflow-hidden hover-scale d-flex flex-column">
                    <img src="{{ asset('images/restaurants/' . $meal->image) }}"
                        class="card-img-top"
                        alt="{{ $meal->name }}"
                        style="height: 220px; object-fit: cover; width: 100%;">

                    <div class="card-body text-center flex-grow-1 d-flex flex-column justify-content-between pb-4">
                        <div>
                            <h5 class="card-title fw-bold text-orange mb-2">{{ $meal->name }}</h5>
                            <p class="card-description text-muted mb-3">{{ $meal->description ?? 'No description available.' }}</p>
                            <p class="card-info text-muted mb-3">Price: ${{ $meal->price ?? 'N/A' }}</p>
                        </div>

                        <div class="d-flex flex-column gap-2">
                            <form action="{{ route('orders.store', $meal->id) }}" method="POST" class="order-form">
                                @csrf
                                <div class="d-flex justify-content-center align-items-center mb-2">
                                    <label for="quantity_order_{{ $meal->id }}" class="me-2 fw-semibold text-muted">Qty:</label>
                                    <input type="number" id="quantity_order_{{ $meal->id }}" name="quantity" value="1" min="1"
                                        class="form-control quantity-input">
                                </div>
                                <button type="submit" class="btn order-btn w-100">
                                    <i class='bx bx-cart-add me-2'></i> Order Now
                                </button>
                            </form>

                            <form class="cart-form" action="{{ route('cart.store', $meal->id) }}" method="POST">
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
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <style>
        .text-orange { color: #e67e22; }
        .bg-orange { background-color: #e67e22; }

        .meals-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 2rem; justify-items: center; }

        .card { width: 100%; max-width: 350px; display: flex; flex-direction: column; }
        .hover-scale { transition: transform 0.3s ease, box-shadow 0.3s ease; }
        .hover-scale:hover { transform: translateY(-6px); box-shadow: 0 10px 25px rgba(0,0,0,0.15); }
        .custom-title { font-size: 3rem; font-weight: 900; line-height: 1.2; }
        .custom-title i { font-size: 3.5rem; vertical-align: middle; }
        .quantity-input { width: 70px; text-align: center; border-radius: 0.5rem; border: 1px solid #ccc; padding: 0.3rem; }

        .order-btn { background-color: #e67e22; color: #fff; font-weight: 600; padding: 0.6rem 1.2rem; border: none; border-radius: 1rem; }
        .order-btn:hover { background-color: #cf711f; transform: translateY(-2px); }

        .cart-btn { background-color: #3490dc; color: #fff; font-weight: 600; padding: 0.6rem 1.2rem; border: none; border-radius: 1rem; }
        .cart-btn:hover { background-color: #2779bd; transform: translateY(-2px); }

        @media (max-width: 992px) { .custom-title { font-size: 2.5rem; } .custom-title i { font-size: 3rem; } }
        @media (max-width: 768px) { .custom-title { font-size: 2rem; } .custom-title i { font-size: 2.5rem; } .card img { height: 180px; } }
        @media (max-width: 576px) { .custom-title { font-size: 1.8rem; } .custom-title i { font-size: 2rem; } .card img { height: 150px; } }
    </style>

    <script src="https://unpkg.com/boxicons@2.1.4/dist/boxicons.js"></script>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const cartForms = document.querySelectorAll(".cart-form");

            cartForms.forEach(form => {
                form.addEventListener("submit", async (e) => {
                    e.preventDefault();

                    const formData = new FormData(form);
                    const url = form.action;

                    try {
                        const response = await fetch(url, {
                            method: "POST",
                            headers: { "X-CSRF-TOKEN": form.querySelector("[name=_token]").value, "Accept": "application/json" },
                            body: formData
                        });

                        if (!response.ok) {
                            let text = await response.text();
                            console.error("Server error:", response.status, text);
                            showToast("Server error: " + response.status);
                            return;
                        }

                        const data = await response.json();

                        if (data.success) {
                            const cartCountEl = document.getElementById("cart-count");
                            if (cartCountEl && data.cart_count !== undefined) {
                                cartCountEl.textContent = data.cart_count;
                            }
                            showToast("Added to cart!");
                        } else {
                            console.error("Add to cart failed:", data);
                            showToast("Could not add to cart.");
                        }
                    } catch (err) {
                        console.error("Fetch error:", err);
                        showToast("Error adding to cart!");
                    }
                });
            });
        });

        function showToast(message) {
            const toast = document.createElement("div");
            toast.textContent = message;
            toast.style.position = "fixed";
            toast.style.top = "20px";
            toast.style.right = "20px";
            toast.style.background = "#e67e22";
            toast.style.color = "#fff";
            toast.style.padding = "10px 15px";
            toast.style.borderRadius = "8px";
            toast.style.fontWeight = "600";
            toast.style.boxShadow = "0 4px 10px rgba(0,0,0,0.2)";
            toast.style.zIndex = "9999";
            document.body.appendChild(toast);
            setTimeout(() => toast.remove(), 1800);
        }
    </script>
</x-app-layout>
