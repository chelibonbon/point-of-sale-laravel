@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="ri-stack-line me-2"></i>Bulk Stock In
        </h5>
    </div>
    <div class="card-body">
        <form action="{{ route('stock-movements.bulk-store') }}" method="POST" id="bulkForm">
            @csrf
            <div class="table-responsive">
                <table class="table table-hover" id="bulkTable">
                    <thead>
                        <tr>
                            <th width="50">No</th>
                            <th>Product</th>
                            <th>Current Stock</th>
                            <th width="150">Quantity to Add</th>
                            <th width="300">Note</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $index => $product)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    @if($product->image)
                                        <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" class="rounded me-2" width="30" height="30">
                                    @else
                                        <div class="bg-light rounded d-flex align-items-center justify-content-center me-2" style="width: 30px; height: 30px;">
                                            <i class="ri-image-line text-muted"></i>
                                        </div>
                                    @endif
                                    <div>
                                        <strong>{{ $product->name }}</strong><br>
                                        <small class="text-muted">Barcode: {{ $product->barcode }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge @if($product->stock <= 10) bg-danger @elseif($product->stock <= 50) bg-warning @else bg-success @endif">
                                    {{ $product->stock }}
                                </span>
                            </td>
                            <td>
                                <input type="number" 
                                       class="form-control form-control-sm" 
                                       name="movements[{{ $product->id }}][product_id]" 
                                       value="{{ $product->id }}" 
                                       hidden />
                                <input type="number" 
                                       class="form-control form-control-sm quantity-input" 
                                       name="movements[{{ $product->id }}][quantity]" 
                                       value="0" 
                                       min="0" 
                                       placeholder="0" />
                            </td>
                            <td>
                                <input type="text" 
                                       class="form-control form-control-sm" 
                                       name="movements[{{ $product->id }}][note]" 
                                       placeholder="Optional note" />
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div>
                    <button type="button" class="btn btn-outline-primary" onclick="setAllQuantities(10)">
                        Set All (10)
                    </button>
                    <button type="button" class="btn btn-outline-primary" onclick="setAllQuantities(25)">
                        Set All (25)
                    </button>
                    <button type="button" class="btn btn-outline-primary" onclick="setAllQuantities(50)">
                        Set All (50)
                    </button>
                    <button type="button" class="btn btn-outline-danger" onclick="clearAllQuantities()">
                        Clear All
                    </button>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('stock-movements.index') }}" class="btn btn-outline-secondary">
                        <i class="ri-arrow-left-line"></i> Cancel
                    </a>
                    <button type="submit" class="btn btn-primary" onclick="return validateBulkForm()">
                        <i class="ri-save-line"></i> Process Bulk Stock In
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    $('#bulkTable').DataTable({
        paging: false,
        scrollY: '400px',
        responsive: true
    });
});

function setAllQuantities(quantity) {
    $('.quantity-input').val(quantity);
    showNotification('All quantities set to ' + quantity, 'success');
}

function clearAllQuantities() {
    $('.quantity-input').val(0);
    showNotification('All quantities cleared', 'info');
}

function validateBulkForm() {
    let hasItems = false;
    $('.quantity-input').each(function() {
        if (parseInt($(this).val()) > 0) {
            hasItems = true;
            return false;
        }
    });
    
    if (!hasItems) {
        showNotification('Please enter at least one quantity', 'warning');
        return false;
    }
    
    return true;
}

function showNotification(message, type) {
    const alertClass = 'alert-' + type;
    const notification = $('<div class="alert ' + alertClass + ' alert-dismissible fade show position-fixed" style="top: 20px; right: 20px; z-index: 9999;">' +
        '<i class="ri-information-line me-2"></i>' + message + 
        '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>' +
        '</div>');
    
    $('body').append(notification);
    setTimeout(function() {
        notification.alert('close');
    }, 3000);
}
</script>
@endsection
