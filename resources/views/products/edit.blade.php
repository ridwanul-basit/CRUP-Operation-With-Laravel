
@extends('layouts.app')

@section('title', 'Edit Product')

@section('content')

<div class="mb-4">
    <a href="{{ route('products.index') }}" class="text-decoration-none text-secondary">
        <i class="bi bi-arrow-left"></i> Back to products
    </a>

    <h2 class="page-title mt-3">Edit Product</h2>
    <p class="text-muted">Update your product information.</p>
</div>

<div class="card p-4">
    <form action="{{ route('products.update', $product) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        @include('products.partials.form', [
            'product' => $product,
            'buttonText' => 'Update Product'
        ])

    </form>
</div>

@endsection
