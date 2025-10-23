@extends('layouts.app')

@section('title', 'Manage T-Shirts')

@section('content')
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">T-Shirt Management</h2>
        <a href="{{ route('admin.tshirt.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Add New T-Shirt
        </a>
    </div>

    {{-- ✅ Success Message --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- ✅ T-Shirt Table --}}
    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Description</th>
                          <th>Size</th>
                        <th>Category</th>
                        <th>Price</th>

                        <th width="180">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($tshirts as $tshirt)
                        <tr>
                            <td>{{ $tshirt->id }}</td>
                            <td>
                                @php
                                    $imagePath = $tshirt->image 
                                        ? asset('storage/' . $tshirt->image)
                                        : asset('images/tshirt1.jpg'); // fallback image
                                @endphp
                                <img src="{{ $imagePath }}" alt="T-shirt Image" 
                                     width="60" height="60" 
                                     class="rounded shadow-sm object-fit-cover">
                            </td>
                            <td>{{ $tshirt->name }}</td>
                            <td>{{ Str::limit($tshirt->description, 50, '...') }}</td>
                            <td>{{ $tshirt->size ?? '—' }}</td>
                            <td>{{ $tshirt->category ?? '—' }}</td>
                            <td>₱{{ number_format($tshirt->price, 2) }}</td>
                            <td>
                                <a href="{{ route('admin.tshirt.edit', $tshirt->id) }}" class="btn btn-sm btn-warning me-1">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>
                                <form action="{{ route('admin.tshirt.destroy', $tshirt->id) }}" 
                                      method="POST" class="d-inline" 
                                      onsubmit="return confirm('Are you sure you want to delete this T-shirt?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash"></i> Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                No T-shirts found. Click “Add New T-Shirt” to create one.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{-- ✅ Pagination --}}
            <div class="d-flex justify-content-center mt-3">
                {{ $tshirts->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
