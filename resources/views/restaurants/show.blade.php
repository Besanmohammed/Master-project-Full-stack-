<x-app-layout>
    <div class="container py-5">
        <div class="card shadow border-0 rounded-4 mx-auto" style="max-width: 700px;">
            <img src="{{ $restaurant->image ? asset('images/restaurants/' . $restaurant->image) : 'https://via.placeholder.com/700x400?text=Restaurant' }}"
                class="card-img-top"
                alt="{{ $restaurant->name }}"
                style="height: 400px; object-fit: cover;">

            <div class="card-body text-center p-4">
                <h2 class="fw-bold text-orange mb-3">{{ $restaurant->name }}</h2>
                <p class="text-muted mb-3">{{ $restaurant->description ?? 'No description available.' }}</p>
                <p class="mb-1"><i class='bx bx-map text-orange me-1'></i> {{ $restaurant->address ?? 'N/A' }}</p>
                <p class="mb-3"><i class='bx bx-phone text-orange me-1'></i> {{ $restaurant->phone ?? 'N/A' }}</p>


                <a href="{{ route('meals.index', $restaurant->id) }}"
                    class="btn bg-orange text-white fw-bold">
                    <i class='bx bx-restaurant me-1'></i> View Menu
                </a>

            </div>

            <div class="card-footer text-center bg-light py-2">
                <a href="{{ route('restaurants.index') }}" class="text-orange text-decoration-none fw-semibold">
                    <i class='bx bx-left-arrow-alt me-1'></i> Back to Restaurants
                </a>
            </div>
        </div>
    </div>

    <style>
        .text-orange { color: #e67e22; }
        .bg-orange { background-color: #e67e22; }
        .btn.bg-orange { padding: 0.6rem 1.2rem; font-size: 1rem; border-radius: 0.5rem; }
        .btn.bg-orange:hover { background-color: #cf711f; }
        .card-footer a:hover { text-decoration: underline; }
    </style>

    <script src="https://unpkg.com/boxicons@2.1.4/dist/boxicons.js"></script>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</x-app-layout>
