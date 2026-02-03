@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="ri-add-circle-line me-2"></i>Add Stock Movement
        </h5>
    </div>
    <div class="card-body">
        <form action="{{ route('stock-movements.store') }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label" for="product_id">
                        <i class="ri-shopping-bag-line"></i> Product
                    </label>
                    <select class="form-select" id="product_id" name="product_id" required>
                        <option value="">Select Product</option>
                        @foreach($products as $product)
                        <option value="{{ $product->id }}" {{ old('product_id') == $product->id ? 'selected' : '' }}>
                            {{ $product->name }} (Stock: {{ $product->stock }})
                        </option>
                        @endforeach
                    </select>
                    @error('product_id')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label" for="type">
                        <i class="ri-exchange-line"></i> Movement Type
                    </label>
                    <select class="form-select" id="type" name="type" required onchange="toggleType()">
                        <option value="">Select Type</option>
                        <option value="in" {{ old('type') == 'in' ? 'selected' : '' }}>Stock In</option>
                        <option value="out" {{ old('type') == 'out' ? 'selected' : '' }}>Stock Out</option>
                    </select>
                    @error('type')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label" for="quantity">
                        <i class="ri-stack-line"></i> Quantity
                    </label>
                    <input type="number" 
                           class="form-control" 
                           id="quantity" 
                           name="quantity" 
                           value="{{ old('quantity') }}" 
                           required 
                           min="1" 
                           placeholder="Enter quantity" />
                    @error('quantity')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-12 mb-3">
                    <label class="form-label" for="note">
                        <i class="ri-file-text-line"></i> Note
                    </label>
                    <textarea class="form-control" 
                              id="note" 
                              name="note" 
                              rows="3" 
                              placeholder="Enter note (optional)">{{ old('note') }}</textarea>
                    @error('note')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="ri-save-line"></i> Save Stock Movement
                </button>
                <a href="{{ route('stock-movements.index') }}" class="btn btn-outline-secondary">
                    <i class="ri-arrow-left-line"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
function toggleType() {
    const type = document.getElementById('type').value;
    const quantityInput = document.getElementById('quantity');
    
    if (type === 'out') {
        quantityInput.setAttribute('max', '999999');
    } else {
        quantityInput.removeAttribute('max');
    }
}

// Show current stock when product is selected
document.getElementById('product_id').addEventListener('change', function() {
    const productId = this.value;
    if (productId) {
        const option = this.querySelector(`option[value="${productId}"]`);
        const stockInfo = option.textContent.match(/\(Stock: (\d+)\)/);
        if (stockInfo) {
            const currentStock = parseInt(stockInfo[1]);
            const type = document.getElementById('type').value;
            
            if (type === 'out' && currentStock === 0) {
                alert('This product has no stock available for stock out!');
                document.getElementById('type').value = 'in';
            }
        }
    }
});
</script>
@endsection
