<x-app-layout>
    <div class="container py-5">
        <h1 class="custom-title text-center text-orange mb-5">
            <i class='bx bx-receipt me-3'></i> My Orders
        </h1>

        @if($orders->isEmpty())
            <p class="text-center text-muted">You haven't placed any orders yet.</p>
        @else
            <div class="orders-grid">
                @foreach($orders as $order)
                    <div class="card shadow border-0 rounded-4 overflow-hidden d-flex flex-column">

                        <div class="card-img-wrapper">
                            <img src="{{ asset('images/restaurants/' . $order->meal->image) }}"
                                alt="{{ $order->meal->name }}">
                        </div>

                        <div class="card-body p-4 text-center flex-grow-1">
                            <h5 class="fw-bold text-orange mb-2">{{ $order->meal->name }}</h5>
                            <p class="text-muted mb-1">Restaurant: {{ $order->restaurant->name }}</p>
                            <p class="text-muted mb-1">Quantity: {{ $order->quantity }}</p>
                            <p class="text-muted mb-2">Total Price: ${{ $order->total_price }}</p>
                            <p class="badge {{ $order->status == 'pending' ? 'bg-warning text-dark' : ($order->status == 'preparing' ? 'bg-info text-dark' : 'bg-success text-dark') }} px-3 py-1 rounded-pill mb-3">
                                {{ ucfirst($order->status) }}
                            </p>
                            <form action="{{ route('orders.destroy', $order->id) }}" method="POST" style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm mb-2">Delete</button>
                            </form>

                            <form action="{{ route('orders.updateStatus', $order->id) }}" method="POST" style="display:inline-block;">
                                @csrf
                                @method('PATCH')
                                <select name="status" onchange="this.form.submit()" class="form-select form-select-sm">
                                    <option value="pending" {{ $order->status=='pending'?'selected':'' }}>Pending</option>
                                    <option value="preparing" {{ $order->status=='preparing'?'selected':'' }}>Preparing</option>
                                    <option value="delivered" {{ $order->status=='delivered'?'selected':'' }}>Delivered</option>
                                </select>
                            </form>

                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <style>
        .text-orange { color: #e67e22; }
        .custom-title { font-size: 2.5rem; font-weight: 900; }

        .orders-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
        }

        .card { display: flex; flex-direction: column; max-width: 350px; width: 100%; }

        .card-img-wrapper { width: 100%; overflow: hidden; }
        .card-img-wrapper img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            display: block;
        }

        .card-body h5 { font-size: 1.25rem; }
        .badge { font-size: 0.85rem; }

        .btn { border-radius: 0.5rem; }

        @media (max-width: 768px) {
            .custom-title { font-size: 2rem; }
            .card-img-wrapper img { height: 180px; }
        }
        @media (max-width: 576px) {
            .custom-title { font-size: 1.8rem; }
            .card-img-wrapper img { height: 150px; }
        }
    </style>

    <script src="https://unpkg.com/boxicons@2.1.4/dist/boxicons.js"></script>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</x-app-layout>
