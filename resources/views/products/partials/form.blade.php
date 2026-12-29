
<div class="row g-3">

    <div class="col-md-6">
        <label class="form-label fw-semibold">Product Name</label>
        <input type="text" name="name"
               class="form-control @error('name') is-invalid @enderror"
               placeholder="Enter product name"
               value="{{ old('name', $product->name ?? '') }}">

        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">SKU</label>
        <input type="text" name="sku"
               class="form-control @error('sku') is-invalid @enderror"
               placeholder="e.g. PROD-001"
               value="{{ old('sku', $product->sku ?? '') }}">

        @error('sku')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">Price</label>
        <div class="input-group">
            <span class="input-group-text">৳</span>
            <input type="number" name="price" step="0.01" min="0"
                   class="form-control @error('price') is-invalid @enderror"
                   placeholder="0.00"
                   value="{{ old('price', $product->price ?? '') }}">
            @error('price')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">Status</label>
        <select name="status"
                class="form-select @error('status') is-invalid @enderror">
            <option value="active"
                {{ old('status', $product->status ?? 'active') === 'active' ? 'selected' : '' }}>
                Active
            </option>
            <option value="inactive"
                {{ old('status', $product->status ?? '') === 'inactive' ? 'selected' : '' }}>
                Inactive
            </option>
        </select>

        @error('status')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label class="form-label fw-semibold">Product Image</label>
        <input type="file" name="image" accept="image/jpeg,image/png,image/webp"
               class="form-control @error('image') is-invalid @enderror">

        <div class="form-text">JPG, PNG or WebP. Maximum size: 2 MB.</div>

        @error('image')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror

        @if(isset($product) && $product->image)
            <div class="mt-3">
                <img src="{{ asset('storage/' . $product->image) }}"
                     alt="Current product image"
                     class="product-image">
                <span class="text-muted small ms-2">Current image</span>
            </div>
        @endif
    </div>

</div>

<div class="d-flex gap-2 mt-4">
    <button type="submit" class="btn btn-primary px-4">
        <i class="bi bi-check-lg me-1"></i>
        {{ $buttonText }}
    </button>

    <a href="{{ route('products.index') }}" class="btn btn-light border px-4">
        Cancel
    </a>
</div>
