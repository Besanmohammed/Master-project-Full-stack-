<x-app-layout>
  <div class="text-center mb-4 mt-4">
    <a href="{{ route('restaurants.create') }}"
       class="btn bg-orange text-white fw-bold px-4 py-2 rounded">
       <i class='bx bx-plus me-1'></i> Add Restaurant
    </a>
</div>


    <div class="container py-5">
        <h1 class="custom-title text-center text-orange mb-5">
            <i class='bx bxs-food-menu me-3'></i> Discover Top Restaurants
        </h1>

        <div class="restaurants-grid">
            @foreach($restaurants as $restaurant)
                <div class="card shadow border-0 rounded-4 overflow-hidden hover-scale d-flex flex-column">

                    <img src="{{ $restaurant->image ? asset('images/restaurants/' . $restaurant->image) : 'https://via.placeholder.com/400x250?text=Restaurant' }}"
                        class="card-img-top"
                        alt="{{ $restaurant->name }}">

                    <div class="card-body text-center flex-grow-1">
                        <h5 class="card-title fw-bold text-orange mb-2">
                            {{ $restaurant->name }}
                        </h5>

                        <p class="card-description text-muted mb-3">
                            {{ $restaurant->description ?? 'No description available.' }}
                        </p>

                        <p class="card-info text-muted mb-1">
                            <i class='bx bx-map text-orange'></i> {{ $restaurant->address ?? 'N/A' }}
                        </p>

                        <p class="card-info text-muted mb-0">
                            <i class='bx bx-phone text-orange'></i> {{ $restaurant->phone ?? 'N/A' }}
                        </p>
                    </div>

                    <a href="{{ route('restaurants.show', $restaurant->id) }}"
                        class="card-footer bg-orange text-white text-center fw-semibold py-2 text-decoration-none d-block mt-auto hover-btn">
                        <i class='bx bx-show-alt'></i> View Details
                    </a>
                </div>
            @endforeach
        </div>
    </div>

    <style>
        .btn-add {
            font-size: 1.1rem;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }
        .btn-add:hover {
            background-color: #cf711f;
            transform: translateY(-2px);
        }

        .text-orange { color: #e67e22; }
        .bg-orange { background-color: #e67e22; }
        .hover-scale { transition: transform 0.3s ease, box-shadow 0.3s ease; }
        .hover-scale:hover { transform: translateY(-6px); box-shadow: 0 10px 25px rgba(0,0,0,0.15); }

        .restaurants-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
            justify-items: center;
        }

        .card { width: 100%; max-width: 350px; display: flex; flex-direction: column; }
        .card img { width: 100%; height: 220px; object-fit: cover; }
        .card-body { flex-grow: 1; display: flex; flex-direction: column; justify-content: center; }
        .card-footer { margin-top: auto; }

        .custom-title { font-size: 3rem; font-weight: 900; line-height: 1.2; }
        .custom-title i { font-size: 3.5rem; vertical-align: middle; }
        .card-title { font-size: 1.25rem; }
        .card-description { font-size: 0.95rem; line-height: 1.4; }
        .card-info { font-size: 0.9rem; display: flex; align-items: center; justify-content: center; }
        .card-info i { margin-right: 6px; }

        @media (max-width: 992px) { .custom-title { font-size: 2.5rem; } .custom-title i { font-size: 3rem; } }
        @media (max-width: 768px) { .custom-title { font-size: 2rem; } .custom-title i { font-size: 2.5rem; } .card img { height: 180px; } }
        @media (max-width: 576px) { .custom-title { font-size: 1.8rem; } .custom-title i { font-size: 2rem; } .card img { height: 150px; } }
    </style>

    <script src="https://unpkg.com/boxicons@2.1.4/dist/boxicons.js"></script>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</x-app-layout>
