@extends('layouts.app')

@section('title', 'Edit T-Shirt')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            {{-- Card --}}
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-warning text-dark rounded-top-4">
                    <h4 class="mb-0 fw-bold">✏️ Edit T-Shirt</h4>
                </div>
                <div class="card-body p-4">

                    {{-- Validation Errors --}}
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <strong>⚠️ Please fix the following errors:</strong>
                            <ul class="mb-0 mt-2">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Edit Form --}}
                    <form action="{{ route('admin.tshirt.update', $tshirt->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        {{-- Name --}}
                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold">T-Shirt Name</label>
                            <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $tshirt->name) }}" required>
                        </div>

                        {{-- Description --}}
                        <div class="mb-3">
                            <label for="description" class="form-label fw-semibold">Description</label>
                            <textarea name="description" id="description" class="form-control" rows="3" required>{{ old('description', $tshirt->description) }}</textarea>
                        </div>
                        {{-- Size --}}
{{-- Size --}}
<div class="mb-3">
    <label for="size" class="form-label fw-semibold">Size</label>
    <select name="size" id="size" class="form-select" required>
        <option value="" disabled selected>Select size</option>
        <option value="Small" {{ old('size', $tshirt->size ?? '') == 'Small' ? 'selected' : '' }}>Small</option>
        <option value="Medium" {{ old('size', $tshirt->size ?? '') == 'Medium' ? 'selected' : '' }}>Medium</option>
        <option value="Large" {{ old('size', $tshirt->size ?? '') == 'Large' ? 'selected' : '' }}>Large</option>
        <option value="XL" {{ old('size', $tshirt->size ?? '') == 'XL' ? 'selected' : '' }}>XL</option>
        <option value="XXL" {{ old('size', $tshirt->size ?? '') == 'XXL' ? 'selected' : '' }}>XXL</option>
    </select>
</div>

                        {{-- Category --}}
                        <div class="mb-3">
                            <label for="category" class="form-label fw-semibold">Category</label>
                            <select name="category" id="category" class="form-select" required>
                                <option value="Men" {{ old('category', $tshirt->category) == 'Men' ? 'selected' : '' }}>Men</option>
                                <option value="Women" {{ old('category', $tshirt->category) == 'Women' ? 'selected' : '' }}>Women</option>
                                <option value="Unisex" {{ old('category', $tshirt->category) == 'Unisex' ? 'selected' : '' }}>Unisex</option>
                            </select>
                        </div>

                        {{-- Price --}}
                        <div class="mb-3">
                            <label for="price" class="form-label fw-semibold">Price (₱)</label>
                            <input type="number" name="price" id="price" step="0.01" class="form-control" value="{{ old('price', $tshirt->price) }}" required>
                        </div>

                        {{-- Current Image --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Current Image</label><br>
                            @if ($tshirt->image)
                                <img src="{{ asset('storage/' . $tshirt->image) }}" alt="T-Shirt Image" class="img-thumbnail" width="150">
                            @else
                                <p class="text-muted fst-italic">No image uploaded yet.</p>
                            @endif
                        </div>

                        {{-- New Image Upload --}}
                        <div class="mb-3">
                            <label for="image" class="form-label fw-semibold">Change Image (optional)</label>
                            <input type="file" name="image" id="image" class="form-control" accept="image/*">
                        </div>

                        {{-- Buttons --}}
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.tshirt.index') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Back
                            </a>
                            <button type="submit" class="btn btn-warning text-white">
                                <i class="bi bi-save"></i> Update T-Shirt
                            </button>
                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection
