@extends('layouts.app')

@section('content')
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Edit Product</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label" for="barcode">Barcode</label>
                    <input type="text" class="form-control" id="barcode" name="barcode" value="{{ $product->barcode }}" readonly />
                    <div class="form-text">Barcode cannot be changed once created.</div>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label" for="name">Product Name</label>
                    <input type="text" class="form-control" id="name" name="name" value="{{ $product->name }}" required />
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label" for="price">
                        <i class="ri-money-dollar-circle-line"></i> Selling Price
                    </label>
                    <div class="input-group">
                        <span class="input-group-text">Rp</span>
                        <input type="text" 
                               class="form-control" 
                               id="price" 
                               name="price" 
                               value="{{ number_format($product->price, 0, ',', '.') }}" 
                               required 
                               onkeyup="formatNumber(this)"
                               onkeypress="return onlyNumbers(event)" />
                    </div>
                    <small class="text-muted">Format: 1.000.000 (otomatis terformat)</small>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label" for="buy_price">
                        <i class="ri-money-dollar-circle-line"></i> Buy Price
                    </label>
                    <div class="input-group">
                        <span class="input-group-text">Rp</span>
                        <input type="text" 
                               class="form-control" 
                               id="buy_price" 
                               name="buy_price" 
                               value="{{ number_format($product->buy_price, 0, ',', '.') }}" 
                               required 
                               onkeyup="formatNumber(this)"
                               onkeypress="return onlyNumbers(event)" />
                    </div>
                    <small class="text-muted">Format: 1.000.000 (otomatis terformat)</small>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label" for="stock">Stock</label>
                    <input type="number" class="form-control" id="stock" name="stock" value="{{ $product->stock }}" required />
                </div>
                <div class="col-md-12 mb-3">
                    <label class="form-label" for="image">Image</label>
                    @if($product->image)
                        <div class="mb-2">
                            <img src="{{ asset($product->image) }}" width="100" class="rounded">
                        </div>
                    @endif
                    <input type="file" class="form-control" id="image" name="image" accept="image/*" />
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Update Product</button>
            <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    // Form validation
    $('form').on('submit', function(e) {
        // Remove formatting from price fields before submit
        var price = $('#price').val().replace(/\./g, '');
        var buyPrice = $('#buy_price').val().replace(/\./g, '');
        
        // Set clean values back to form
        $('#price').val(price);
        $('#buy_price').val(buyPrice);
        
        // Validate buy price vs selling price
        if(parseInt(buyPrice) > parseInt(price)) {
            e.preventDefault();
            if(confirm('Buy price is higher than selling price. Are you sure you want to continue?')) {
                this.submit();
            }
        }
    });
});

// Number formatting functions
function formatNumber(input) {
    // Remove all non-digit characters
    let value = input.value.replace(/\D/g, '');
    
    // Format with thousand separators (Indonesian format)
    if (value.length > 0) {
        input.value = parseInt(value).toLocaleString('id-ID');
    } else {
        input.value = '';
    }
}

function onlyNumbers(event) {
    // Allow: backspace, delete, tab, escape, enter
    if ([8, 9, 13, 27, 46].indexOf(event.keyCode) !== -1 ||
        // Allow: Ctrl+A, Command+A
        (event.keyCode === 65 && (event.ctrlKey === true || event.metaKey === true)) ||
        // Allow: home, end, left, right, down, up
        (event.keyCode >= 35 && event.keyCode <= 40)) {
        // let it happen, don't do anything
        return;
    }
    
    // Ensure that it is a number and stop the keypress
    if ((event.shiftKey || (event.keyCode < 48 || event.keyCode > 57)) && (event.keyCode < 96 || event.keyCode > 105)) {
        event.preventDefault();
    }
}
</script>
@endsection
