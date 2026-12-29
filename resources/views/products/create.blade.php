
@extends('layouts.app')

@section('title', 'Add Product')

@section('content')

<div class="mb-4">
    <a href="{{ route('products.index') }}" class="text-decoration-none text-secondary">
        <i class="bi bi-arrow-left"></i> Back to products
    </a>

    <h2 class="page-title mt-3">Add New Product</h2>
    <p class="text-muted">Add a new product to your inventory.</p>
</div>

<div class="card p-4">
    <form action="{{ route('products.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        @include('products.partials.form', [
            'buttonText' => 'Save Product'
        ])

    </form>
</div>

@endsection
