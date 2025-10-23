@extends('layouts.app')

@section('title', 'Add New Category')

@section('content')
<div class="container mt-5">
    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-header bg-success text-white text-center rounded-top-4">
            <h4 class="fw-bold mb-0">➕ Add New Category</h4>
        </div>
        <div class="card-body">

            {{-- Validation Errors --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.categories.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="name" class="form-label fw-bold">Category Name</label>
                    <input type="text" name="name" id="name" class="form-control" placeholder="Enter category name" value="{{ old('name') }}" required>
                </div>

                <div class="mb-3">
                    <label for="price" class="form-label fw-bold">Default Price (₱)</label>
                    <input type="number" name="price" id="price" class="form-control" placeholder="Enter default price" value="{{ old('price') }}" step="0.01" min="0" required>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">← Back to Categories</a>
                    <button type="submit" class="btn btn-success">💾 Save Category</button>
                </div>
            </form>

        </div>
    </div>
</div>
@endsection
