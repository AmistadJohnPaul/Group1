@extends('layouts.app')

@section('title', 'Add New T-Shirt')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            {{-- Card --}}
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-primary text-white rounded-top-4">
                    <h4 class="mb-0 fw-bold">👕 Add New T-Shirt</h4>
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

                    {{-- Form --}}
                    <form action="{{ route('admin.tshirt.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        {{-- Name --}}
                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold">T-Shirt Name</label>
                            <input type="text" name="name" id="name" class="form-control" placeholder="Enter T-shirt name" value="{{ old('name') }}" required>
                        </div>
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
                        {{-- Description --}}
                        <div class="mb-3">
                            <label for="description" class="form-label fw-semibold">Description</label>
                            <textarea name="description" id="description" class="form-control" rows="3" placeholder="Describe the T-shirt" required>{{ old('description') }}</textarea>
                        </div>

                        {{-- Category --}}
                        <div class="mb-3">
                            <label for="category" class="form-label fw-semibold">Category</label>
                            <select name="category" id="category" class="form-select" required>
                                <option value="" disabled selected>-- Select Category --</option>
                                <option value="Men" {{ old('category') == 'Men' ? 'selected' : '' }}>Men</option>
                                <option value="Women" {{ old('category') == 'Women' ? 'selected' : '' }}>Women</option>
                                <option value="Unisex" {{ old('category') == 'Unisex' ? 'selected' : '' }}>Unisex</option>
                            </select>
                        </div>

                        {{-- Price --}}
                        <div class="mb-3">
                            <label for="price" class="form-label fw-semibold">Price (₱)</label>
                            <input type="number" name="price" id="price" step="0.01" class="form-control" placeholder="Enter price" value="{{ old('price') }}" required>
                        </div>


                        {{-- Image --}}
                        <div class="mb-3">
                            <label for="image" class="form-label fw-semibold">T-Shirt Image</label>
                            <input type="file" name="image" id="image" class="form-control" accept="image/*">
                        </div>

                        {{-- Buttons --}}
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.tshirt.index') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Back
                            </a>
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-save"></i> Save T-Shirt
                            </button>
                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection
