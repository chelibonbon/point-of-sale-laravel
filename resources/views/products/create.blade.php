@extends('layouts.app')

@section('content')
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            <i class="ri-add-circle-line me-2"></i>Add New Product
        </h5>
        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
            <i class="ri-arrow-left-line"></i> Back to Products
        </a>
    </div>
    <div class="card-body">
        <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" id="productForm">
            @csrf
            <div class="row">
                <!-- Barcode Section -->
                <div class="col-md-6 mb-3">
                    <label class="form-label" for="barcode">
                        <i class="ri-barcode-line"></i> Barcode
                        @if(request('barcode'))
                            <span class="badge bg-success ms-2">Scanned</span>
                        @endif
                    </label>
                    <div class="input-group">
                        <input type="text" 
                               class="form-control" 
                               id="barcode" 
                               name="barcode" 
                               value="{{ request('barcode') }}" 
                               placeholder="Scan or Enter Barcode (Leave empty to auto-generate)" 
                               {{ request('barcode') ? 'readonly' : '' }} 
                               autofocus />
                        @if(!request('barcode'))
                        <button type="button" class="btn btn-outline-secondary" onclick="generateBarcode()">
                            <i class="ri-refresh-line"></i> Generate
                        </button>
                        @endif
                    </div>
                    <div class="form-text">
                        @if(request('barcode'))
                            <i class="ri-checkbox-circle-line text-success"></i> Barcode scanned from scanner
                        @else
                            <i class="ri-information-line"></i> Use barcode scanner or leave empty to auto-generate
                        @endif
                    </div>
                </div>

                <!-- Product Name -->
                <div class="col-md-6 mb-3">
                    <label class="form-label" for="name">
                        <i class="ri-shopping-bag-line"></i> Product Name
                    </label>
                    <input type="text" 
                           class="form-control" 
                           id="name" 
                           name="name" 
                           required 
                           placeholder="Enter product name" />
                </div>

                <!-- Category -->
                <div class="col-md-4 mb-3">
                    <label class="form-label" for="category_id">
                        <i class="ri-folder-line"></i> Category
                    </label>
                    <select class="form-select" id="category_id" name="category_id">
                        <option value="">Select Category</option>
                        @foreach(\App\Models\Category::all() as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Selling Price -->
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
                               required 
                               placeholder="0"
                               onkeyup="formatNumber(this)"
                               onkeypress="return onlyNumbers(event)" />
                    </div>
                    <small class="text-muted">Format: 1.000.000 (otomatis terformat)</small>
                </div>

                <!-- Buy Price -->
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
                               required 
                               placeholder="0"
                               onkeyup="formatNumber(this)"
                               onkeypress="return onlyNumbers(event)" />
                    </div>
                    <small class="text-muted">Format: 1.000.000 (otomatis terformat)</small>
                </div>

                <!-- Stock -->
                <div class="col-md-4 mb-3">
                    <label class="form-label" for="stock">
                        <i class="ri-archive-line"></i> Stock
                    </label>
                    <input type="number" 
                           class="form-control" 
                           id="stock" 
                           name="stock" 
                           value="0" 
                           required 
                           min="0" />
                </div>

                <!-- Image -->
                <div class="col-md-8 mb-3">
                    <label class="form-label" for="image">
                        <i class="ri-image-line"></i> Product Image
                    </label>
                    <input type="file" 
                           class="form-control" 
                           id="image" 
                           name="image" 
                           accept="image/*" 
                           onchange="previewImage(event)" />
                    <div class="form-text">Optional: Upload product image (JPG, PNG, GIF - Max 2MB)</div>
                    <div id="imagePreview" class="mt-2"></div>
                </div>

                <!-- Description -->
                <div class="col-12 mb-3">
                    <label class="form-label" for="description">
                        <i class="ri-file-text-line"></i> Description
                    </label>
                    <textarea class="form-control" 
                              id="description" 
                              name="description" 
                              rows="3" 
                              placeholder="Enter product description (optional)"></textarea>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="d-flex justify-content-between">
                <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
                    <i class="ri-arrow-left-line"></i> Cancel
                </a>
                <div>
                    <button type="reset" class="btn btn-outline-danger me-2">
                        <i class="ri-refresh-line"></i> Reset
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="ri-save-line"></i> Save Product
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Barcode Preview Modal -->
<div class="modal fade" id="barcodePreviewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Barcode Preview</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <div id="barcodePreviewContent"></div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    console.log('Products create page ready!');
    
    // Focus on barcode field if not pre-filled
    if (!$('#barcode').val()) {
        $('#barcode').focus();
    } else {
        $('#name').focus();
    }

    // Barcode scanner functionality
    $('#barcode').on('keypress', function(e) {
        if(e.which == 13) {
            e.preventDefault();
            if($(this).val()) {
                $('#name').focus();
                showBarcodePreview($(this).val());
            }
        }
    });

    // Real-time barcode preview
    $('#barcode').on('input', function() {
        var barcode = $(this).val();
        if(barcode.length >= 8) {
            showBarcodePreview(barcode);
        }
    });

    // Form validation
    $('#productForm').on('submit', function(e) {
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

function generateBarcode() {
    console.log('Generate barcode button clicked!');
    var timestamp = Date.now();
    var random = Math.floor(Math.random() * 1000);
    var barcode = timestamp.toString().slice(-6) + random.toString().slice(-3);
    
    console.log('Generated barcode:', barcode);
    
    $('#barcode').val(barcode);
    showBarcodePreview(barcode);
    
    // Show notification
    showNotification('Barcode generated: ' + barcode, 'success');
}

function showBarcodePreview(barcode) {
    if(!barcode) return;
    
    // Create barcode preview using simple div (you can integrate barcode library here)
    var preview = '<div class="mb-2"><strong>' + barcode + '</strong></div>' +
                  '<div style="background: repeating-linear-gradient(90deg, #000 0px, #000 2px, #fff 2px, #fff 4px); height: 50px; width: 200px; margin: 0 auto;"></div>';
    
    $('#barcodePreviewContent').html(preview);
    
    // Show modal if barcode is complete
    if(barcode.length >= 8) {
        var modal = new bootstrap.Modal(document.getElementById('barcodePreviewModal'));
        modal.show();
        
        // Auto-hide after 2 seconds
        setTimeout(function() {
            modal.hide();
        }, 2000);
    }
}

function previewImage(event) {
    var file = event.target.files[0];
    if(file) {
        if(file.size > 2048 * 1024) {
            showNotification('Image size should be less than 2MB', 'warning');
            event.target.value = '';
            return;
        }
        
        var reader = new FileReader();
        reader.onload = function(e) {
            $('#imagePreview').html(
                '<img src="' + e.target.result + '" class="img-thumbnail" style="max-height: 200px;" />' +
                '<div class="mt-2"><small class="text-success">Image preview loaded</small></div>'
            );
        };
        reader.readAsDataURL(file);
    }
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
@push('scripts')
@endsection
