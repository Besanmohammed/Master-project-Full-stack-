<x-app-layout>
    <div class="page-wrapper d-flex justify-content-center align-items-center">
        <div class="card shadow-lg rounded-4 p-5 w-100 form-card" style="max-width: 600px;">
            <h2 class="text-center text-orange fw-bold mb-4 fs-3">
                <i class='bx bx-plus-circle me-2'></i> Add New Restaurant
            </h2>

            @if(session('success'))
                <div class="alert alert-success text-center py-2 mb-3">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('restaurants.store') }}" method="POST" enctype="multipart/form-data" class="d-flex flex-column gap-3">
                @csrf

                <div class="form-group">
                    <label for="name" class="form-label fw-semibold">Restaurant Name</label>
                    <input type="text" name="name" id="name"
                        class="form-control @error('name') is-invalid @enderror"
                        placeholder="Enter restaurant name" value="{{ old('name') }}">
                    @error('name')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="description" class="form-label fw-semibold">Description</label>
                    <textarea name="description" id="description" rows="3"
                        class="form-control @error('description') is-invalid @enderror"
                        placeholder="Optional description">{{ old('description') }}</textarea>
                    @error('description')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="address" class="form-label fw-semibold">Address</label>
                    <input type="text" name="address" id="address"
                        class="form-control @error('address') is-invalid @enderror"
                        placeholder="Restaurant address" value="{{ old('address') }}">
                    @error('address')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="phone" class="form-label fw-semibold">Phone</label>
                    <input type="text" name="phone" id="phone"
                        class="form-control @error('phone') is-invalid @enderror"
                        placeholder="Restaurant phone number" value="{{ old('phone') }}">
                    @error('phone')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="image" class="form-label fw-semibold">Restaurant Image</label>
                    <input type="file" name="image" id="image"
                        class="form-control @error('image') is-invalid @enderror">
                    @error('image')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-between mt-3">
                    <a href="{{ route('restaurants.index') }}" class="btn btn-outline-secondary fw-bold">
                        <i class='bx bx-arrow-back me-1'></i> Back
                    </a>
                    <button type="submit" class="btn bg-orange text-white fw-bold">
                        <i class='bx bx-plus me-1'></i> Add Restaurant
                    </button>
                </div>
            </form>
        </div>
    </div>

    <style>
        .page-wrapper {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: #f8f9fa;
            padding: 2rem;
        }

        .text-orange { color: #e67e22; }
        .bg-orange { background-color: #e67e22; }

        .btn.bg-orange {
            transition: all 0.3s ease;
        }
        .btn.bg-orange:hover {
            background-color: #cf711f;
        }

        .card input, .card textarea, .card select {
            border-radius: 10px;
            padding: 0.7rem 0.85rem;
            width: 100%;
            box-sizing: border-box;
            font-size: 1rem;
        }

        .form-label {
            margin-bottom: 0.5rem;
            font-size: 1.05rem;
        }

        form.d-flex.flex-column.gap-3 .form-group {
            display: flex;
            flex-direction: column;
        }

        .card {
            padding: 3rem 2.5rem;
        }

        @media (max-width: 576px) {
            .card { padding: 2rem; }
        }
    </style>

    <script src="https://unpkg.com/boxicons@2.1.4/dist/boxicons.js"></script>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</x-app-layout>
