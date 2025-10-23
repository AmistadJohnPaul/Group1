@extends('layouts.app')

@section('title', $tshirt->name . ' Details')

@section('content')
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">T-Shirt Management</h2>
        <a href="{{ route('admin.tshirt.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Add New T-Shirt
        </a>
    </div>

    {{-- Success Message --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif


            </div>

            {{-- Right Side: T-shirt Info --}}
            <div class="col-md-7">
                <div class="card-body p-4">
                    <h2 class="fw-bold mb-2">{{ $tshirt->name }}</h2>
                    <p class="text-muted mb-3">Size: <strong>{{ $tshirt->size }}</strong></p>

                    <p class="mb-3">{{ $tshirt->description ?? 'No description available.' }}</p>

                    <h3 class="text-success fw-bold mb-4">₱{{ number_format($tshirt->price, 2) }}</h3>

                    {{-- Add to Cart Form --}}
                    <form action="{{ url('/cart/add/' . $tshirt->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-primary btn-lg w-100">
                            🛒 Add to Cart
                        </button>
                    </form>

                    {{-- Back to List --}}
                    <div class="mt-3 text-center">
                        <a href="{{ url('/tshirt') }}" class="text-decoration-none text-secondary">
                            ← Back to T-shirt List
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
