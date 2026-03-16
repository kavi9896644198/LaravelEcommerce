<div class="form-grid">
    <div class="form-row">
        <label class="form-label" for="name">Product Name</label>
        <input class="form-input" id="name" name="name" type="text" value="{{ old('name', $product?->name) }}" required>
        @error('name')
            <p class="form-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-row">
        <label class="form-label" for="sku">SKU</label>
        <input class="form-input" id="sku" name="sku" type="text" value="{{ old('sku', $product?->sku) }}" required>
        @error('sku')
            <p class="form-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-row">
        <label class="form-label" for="price">Price</label>
        <input class="form-input" id="price" name="price" type="number" step="0.01" min="0" value="{{ old('price', $product?->price) }}" required>
        @error('price')
            <p class="form-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-row">
        <label class="form-label" for="stock">Stock</label>
        <input class="form-input" id="stock" name="stock" type="number" min="0" value="{{ old('stock', $product?->stock) }}" required>
        @error('stock')
            <p class="form-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-row form-row--full">
        <label class="form-label" for="description">Description</label>
        <textarea class="form-textarea" id="description" name="description" rows="5">{{ old('description', $product?->description) }}</textarea>
        @error('description')
            <p class="form-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-row form-row--full">
        <label class="checkbox-row" for="is_active">
            <input id="is_active" name="is_active" type="checkbox" value="1" {{ old('is_active', $product?->is_active ?? true) ? 'checked' : '' }}>
            <span>Product is active</span>
        </label>
    </div>
</div>
