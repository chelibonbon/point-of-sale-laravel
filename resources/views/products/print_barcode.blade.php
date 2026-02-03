@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header d-flex align-items-center">
        <h5 class="mb-0">
            <i class="ri-printer-line me-2"></i>Print Barcode Labels
        </h5>
         <div class="ms-auto d-flex gap-2">
        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
            <i class="ri-arrow-left-line"></i> Back to Products
        </a>
          <button 
    type="submit" 
    class="btn btn-primary"
    form="printForm"
    onclick="return validateForm()"
>
    <i class="ri-printer-line"></i> Generate Barcode Labels
</button>

</div>
    </div>
    <div class="card-body">
        <!-- Quick Actions -->
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="btn-group" role="group">
                    <button type="button" class="btn btn-outline-primary" onclick="selectAll(1)">
                        Select All (1 qty)
                    </button>
                    <button type="button" class="btn btn-outline-primary" onclick="selectAll(5)">
                        Select All (5 qty)
                    </button>
                    <button type="button" class="btn btn-outline-primary" onclick="selectAll(10)">
                        Select All (10 qty)
                    </button>
                    <button type="button" class="btn btn-outline-danger" onclick="clearAll()">
                        Clear All
                    </button>
                </div>
            </div>
            <div class="col-md-6 text-end">
                <div class="d-inline-block">
                    <strong>Total Labels:</strong> 
                    <span id="totalLabels" class="badge bg-primary">0</span>
                </div>

            </div>
        </div>

        <form action="{{ route('products.print-labels') }}" method="POST" target="_blank" id="printForm">
            @csrf
            <div class="table-responsive text-nowrap mb-3">
                <table class="table table-hover" id="printTable">
                    <thead>
                        <tr>
                            <th width="60">Image</th>
                            <th>Product Details</th>
                            <th>Stock</th>
                            <th width="200">Quantity to Print</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $product)
                        <tr>
                            <td>
                                @if($product->image)
                                    <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" class="rounded" width="50">
                                @else
                                    <div class="bg-light rounded d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                        <i class="ri-image-line text-muted"></i>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex flex-column">
                                    <strong>{{ $product->name }}</strong>
                                    <small class="text-muted">Barcode: {{ $product->barcode }}</small>
                                    <small class="text-success">Rp {{ number_format($product->price, 0, ',', '.') }}</small>

                                </div>
                            </td>
                            <td>
                                @if($product->stock <= 10)
                                    <span class="badge bg-danger">{{ $product->stock }}</span>
                                @elseif($product->stock <= 50)
                                    <span class="badge bg-warning">{{ $product->stock }}</span>
                                @else
                                    <span class="badge bg-success">{{ $product->stock }}</span>
                                @endif
                            </td>
                            <td>
                                <div class="input-group input-group-sm">
                                    <button type="button" class="btn btn-outline-secondary" onclick="decrementQty({{ $product->id }})" data-product-id="{{ $product->id }}" data-action="decrement">
                                        <i class="ri-subtract-line"></i>
                                    </button>
                                    <input type="number" 
                                           class="form-control text-center" 
                                           name="quantities[{{ $product->id }}]" 
                                           id="qty_{{ $product->id }}"
                                           value="0" 
                                           min="0" 
                                           max="100"
                                           onchange="updateTotal()">
                                    <button type="button" class="btn btn-outline-secondary" onclick="incrementQty({{ $product->id }})" data-product-id="{{ $product->id }}" data-action="increment">
                                        <i class="ri-add-line"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <!-- Print Actions -->
           
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    // Initialize DataTable if available
    if ($.fn.DataTable) {
        $('#printTable').DataTable({
            paging: false,
            scrollY: '400px',
            responsive: true
        });
    }

    // Initialize total
    updateTotal();

    // Add click handlers for quantity inputs
    $(document).on('input', 'input[name^="quantities"]', function() {
        updateTotal();
    });
    
    // Add click handlers for increment/decrement buttons
    $(document).on('click', '[data-action]', function(e) {
        e.preventDefault();
        var productId = $(this).data('product-id');
        var action = $(this).data('action');
        
        if (action === 'increment') {
            incrementQty(productId);
        } else if (action === 'decrement') {
            decrementQty(productId);
        }
    });
});

function selectAll(quantity) {
    $('input[name^="quantities"]').val(quantity);
    updateTotal();
    showNotification('All products set to ' + quantity + ' labels', 'success');
}

function clearAll() {
    $('input[name^="quantities"]').val(0);
    updateTotal();
    showNotification('All quantities cleared', 'info');
}

function incrementQty(productId) {
    var input = $('#qty_' + productId);
    var currentValue = parseInt(input.val()) || 0;
    if(currentValue < 100) {
        input.val(currentValue + 1);
        updateTotal();
    }
}

function decrementQty(productId) {
    var input = $('#qty_' + productId);
    var currentValue = parseInt(input.val()) || 0;
    if(currentValue > 0) {
        input.val(currentValue - 1);
        updateTotal();
    }
}

function updateTotal() {
    var total = 0;
    $('input[name^="quantities"]').each(function() {
        total += parseInt($(this).val()) || 0;
    });
    $('#totalLabels').text(total);
    
    // Update badge color based on total
    var badge = $('#totalLabels');
    badge.removeClass('bg-primary bg-success bg-warning bg-danger');
    if(total === 0) {
        badge.addClass('bg-secondary');
    } else if(total <= 10) {
        badge.addClass('bg-success');
    } else if(total <= 50) {
        badge.addClass('bg-warning');
    } else {
        badge.addClass('bg-danger');
    }
}

function validateForm() {
    var total = 0;
    $('input[name^="quantities"]').each(function() {
        total += parseInt($(this).val()) || 0;
    });
    
    if(total === 0) {
        showNotification('Please select at least one product to print', 'warning');
        return false;
    }
    
    if(total > 500) {
        if(!confirm('You are about to print ' + total + ' labels. This may take a while. Continue?')) {
            return false;
        }
    }
    
    return true;
}

function showNotification(message, type) {
    var alertClass = 'alert-' + type;
    var notification = $('<div class="alert ' + alertClass + ' alert-dismissible fade show position-fixed" style="top: 20px; right: 20px; z-index: 9999;">' +
        '<i class="ri-information-line me-2"></i>' + message + 
        '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>' +
        '</div>');
    
    $('body').append(notification);
    setTimeout(function() {
        notification.alert('close');
    }, 3000);
}
</script>
@push('scripts')
@endsection
