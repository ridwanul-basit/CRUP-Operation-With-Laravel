
@extends('layouts.app')

@section('title', 'Products')

@section('content')

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h2 class="page-title mb-1">Products</h2>
        <p class="text-muted mb-0">Manage your inventory and products.</p>
    </div>

    <a href="{{ route('products.create') }}" class="btn btn-primary px-4">
        <i class="bi bi-plus-lg me-1"></i> Add Product
    </a>
</div>

<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="card p-3">
            <div class="text-muted small">Total Products</div>
            <h3 class="fw-bold mb-0">{{ $products->total() }}</h3>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-3">
            <div class="text-muted small">Current Page</div>
            <h3 class="fw-bold mb-0">{{ $products->count() }}</h3>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-3">
            <div class="text-muted small">Showing</div>
            <h3 class="fw-bold mb-0">{{ $products->firstItem() ?? 0 }}–{{ $products->lastItem() ?? 0 }}</h3>
        </div>
    </div>

</div>

<div class="card p-4">

    <form action="{{ route('products.index') }}" method="GET"
          class="row g-2 mb-4">

        <div class="col-md-6">
            <input type="text" name="search"
                   class="form-control"
                   placeholder="Search by product name or SKU..."
                   value="{{ request('search') }}">
        </div>

        <div class="col-auto">
            <button class="btn btn-dark">
                <i class="bi bi-search me-1"></i> Search
            </button>
        </div>

        <div class="col-auto">
            <a href="{{ route('products.index') }}"
               class="btn btn-light border">Reset</a>
        </div>

    </form>

    <div class="table-responsive">
        <table class="table align-middle">

            <thead>
                <tr>
                    <th>Product</th>
                    <th>SKU</th>
                    <th>Price</th>
                    <th>Status</th>
                    <th>Created</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse($products as $product)

                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-3">

                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}"
                                         class="product-image"
                                         alt="{{ $product->name }}">
                                @else
                                    <div class="product-image bg-light d-flex align-items-center justify-content-center">
                                        <i class="bi bi-image text-secondary fs-4"></i>
                                    </div>
                                @endif

                                <span class="fw-semibold">{{ $product->name }}</span>

                            </div>
                        </td>

                        <td>{{ $product->sku }}</td>

                        <td class="fw-semibold">
                            ৳{{ number_format($product->price, 2) }}
                        </td>

                        <td>
                            @if($product->status === 'active')
                                <span class="badge bg-success-subtle text-success rounded-pill px-3 py-2">
                                    Active
                                </span>
                            @else
                                <span class="badge bg-secondary-subtle text-secondary rounded-pill px-3 py-2">
                                    Inactive
                                </span>
                            @endif
                        </td>

                        <td>{{ $product->created_at->format('d M Y') }}</td>

                        <td>
                            <div class="d-flex justify-content-end gap-2">

                                <a href="{{ route('products.edit', $product) }}"
                                   class="btn btn-sm btn-outline-primary"
                                   title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <form action="{{ route('products.destroy', $product) }}"
                                      method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete this product?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-sm btn-outline-danger"
                                            title="Delete">
                                        <i class="bi bi-trash"></i>
                                    </button>

                                </form>

                            </div>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <i class="bi bi-box-seam fs-1 text-secondary"></i>
                            <h5 class="mt-3">No products found</h5>
                            <p class="text-muted">Add your first product to get started.</p>
                            <a href="{{ route('products.create') }}"
                               class="btn btn-primary">
                                Add Product
                            </a>
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>
    </div>

    <div class="mt-3">
        {{ $products->links() }}
    </div>

</div>

@endsection
