@extends('layouts.app')

@section('content')
<style>
.animate-pulse {
    animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
}

@keyframes pulse {
    0%, 100% {
        opacity: 1;
    }
    50% {
        opacity: .5;
    }
}

.spin {
    animation: spin 1s linear infinite;
}

@keyframes spin {
    from {
        transform: rotate(0deg);
    }
    to {
        transform: rotate(360deg);
    }
}

.table-warning {
    background-color: #fff3cd !important;
    transition: background-color 0.3s ease;
}

#barcodeScanner {
    font-family: 'Courier New', monospace;
    font-size: 16px;
    letter-spacing: 1px;
}

#scannerStatus {
    transition: all 0.3s ease;
}

.badge {
    transition: all 0.2s ease;
}

.badge:hover {
    transform: scale(1.05);
}

.dropdown-item:hover {
    background-color: #f8f9fa;
}
</style>

<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Product Management</h5>
            <div class="d-flex gap-2">
                <a href="{{ route('products.print-barcode') }}" class="btn btn-info">
                    <i class="ri-printer-line"></i> Print Barcode
                </a>
                <a href="{{ route('products.create') }}" class="btn btn-primary">
                    <i class="ri-add-line"></i> Add Product
                </a>
                <a href="{{ route('products.trash') }}" class="btn btn-danger">
                    <i class="ri-delete-bin-line"></i> Trash
                </a>
            </div>
        </div>
    </div>
    
    <!-- Barcode Scanner Section -->
    <div class="card-body border-bottom">
        <div class="row">
            <div class="col-md-6">
                <label class="form-label">
                    <i class="ri-barcode-line"></i> Scan Barcode or Enter Product Code
                </label>
                <div class="input-group">
                    <input type="text" 
                           id="barcodeScanner" 
                           class="form-control" 
                           placeholder="Scan barcode with scanner or type manually..."
                           autocomplete="off">
                    <button class="btn btn-outline-primary" type="button" id="searchBtn">
                        <i class="ri-search-line"></i> Search
                    </button>
                    <button class="btn btn-success" type="button" id="addNewBtn">
                        <i class="ri-add-line"></i> Add New
                    </button>
                </div>
                <small class="text-muted">Use barcode scanner or type barcode number, then press Enter</small>
            </div>
            <div class="col-md-6">
                <div class="d-flex align-items-center h-100">
                    <div id="scannerStatus" class="d-flex align-items-center">
                        <i class="ri-checkbox-blank-circle-line text-muted me-2"></i>
                        <span class="text-muted">Ready to scan</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="table-responsive text-nowrap p-4">
        <table class="table table-hover" id="productsTable">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Barcode</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                <tr>
                    <td>
                        @if($product->image)
                            <img src="{{ asset($product->image) }}" alt="img" width="50" class="rounded">
                        @else
                            <span class="badge bg-label-secondary">No Image</span>
                        @endif
                    </td>
                    <td>
                        <div class="d-flex flex-column align-items-start">
                            @php
                                $generator = new \Picqer\Barcode\BarcodeGeneratorPNG();
                                $barcodeData = $generator->getBarcode($product->barcode, $generator::TYPE_CODE_128);
                                $base64 = base64_encode($barcodeData);
                            @endphp
                            <img src="data:image/png;base64,{{ $base64 }}" alt="barcode" width="100">
                            <span class="small text-muted mt-1 copy-text" style="cursor:pointer" title="Click to Copy" onclick="copyToClipboard('{{ $product->barcode }}')">{{ $product->barcode }} <i class="ri-file-copy-line"></i></span>
                        </div>
                    </td>
                    <td>
                        <div>
                            <strong>{{ $product->name }}</strong>
                            @if($product->description)
                            <br><small class="text-muted">{{ Str::limit($product->description, 50) }}</small>
                            @endif
                        </div>
                    </td>
                    <td>
                        @if($product->category)
                            <span class="badge bg-primary">{{ $product->category->name }}</span>
                        @else
                            <span class="badge bg-secondary">No Category</span>
                        @endif
                    </td>
                    <td>
                        <div class="text-success fw-semibold">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                        <small class="text-muted">Buy: Rp {{ number_format($product->buy_price, 0, ',', '.') }}</small>
                    </td>
                    <td>
                        <div class="d-flex align-items-center">
                            @if($product->stock <= 10)
                                <span class="badge bg-danger me-2">{{ $product->stock }}</span>
                            @elseif($product->stock <= 50)
                                <span class="badge bg-warning me-2">{{ $product->stock }}</span>
                            @else
                                <span class="badge bg-success me-2">{{ $product->stock }}</span>
                            @endif
                        </div>
                    </td>
                    <td>
                        @if($product->stock > 0)
                            <span class="badge bg-success">Available</span>
                        @else
                            <span class="badge bg-danger">Out of Stock</span>
                        @endif
                    </td>
                    <td>
                        <div class="dropdown">
                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                <i class="ri-more-2-line"></i>
                            </button>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="{{ route('products.edit', $product->id) }}">
                                    <i class="ri-pencil-line me-1"></i> Edit
                                </a>
                                <button class="dropdown-item" onclick="printSingleBarcode({{ $product->id }})">
                                    <i class="ri-printer-line me-1"></i> Print Barcode
                                </button>
                                @if(auth()->user()->role === 'superadmin')
                                <form action="{{ route('products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this product?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="ri-delete-bin-6-line me-1"></i> Delete
                                    </button>
                                </form>
                                @endif
                            </div>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Print Barcode Modal -->
<div class="modal fade" id="printBarcodeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Print Barcode</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Number of Labels</label>
                    <input type="number" class="form-control" id="labelQuantity" value="1" min="1" max="100">
                </div>
                <div id="barcodePreview"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="confirmPrintBarcode()">Print</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
// Wait for jQuery to be loaded
function waitForJQuery() {
    if (typeof $ !== 'undefined') {
        console.log('jQuery loaded, initializing...');
        initProductsPage();
    } else {
        console.log('Waiting for jQuery...');
        setTimeout(waitForJQuery, 100);
    }
}

// Initialize page when jQuery is ready
function initProductsPage() {
    $(document).ready(function() {
        console.log('Products index page ready!');
        
        // Initialize DataTable if available
        if ($.fn.DataTable) {
            $('#productsTable').DataTable({
                responsive: true,
                order: [[2, 'asc']]
            });
        } else {
            console.log('DataTable not available');
        }

        // Barcode Scanner
        $('#barcodeScanner').focus();
        
        $('#barcodeScanner').on('keypress', function(e) {
            if(e.which == 13) {
                e.preventDefault();
                handleBarcodeScan();
            }
        });

        $('#searchBtn').click(function() {
            handleBarcodeScan();
        });

        $('#addNewBtn').click(function() {
            console.log('Add New button clicked!');
            var barcode = $('#barcodeScanner').val().trim();
            console.log('Barcode value:', barcode);
            
            if(barcode) {
                showNotification('Redirecting to create product with barcode: ' + barcode, 'info');
                setTimeout(function() {
                    window.location.href = "{{ route('products.create') }}?barcode=" + barcode;
                }, 500);
            } else {
                showNotification('Redirecting to create new product...', 'info');
                setTimeout(function() {
                    window.location.href = "{{ route('products.create') }}";
                }, 500);
            }
        });

        function handleBarcodeScan() {
            var barcode = $('#barcodeScanner').val().trim();
            if(!barcode) {
                showNotification('Please enter or scan a barcode', 'warning');
                return;
            }

            // Update status
            $('#scannerStatus').html('<i class="ri-loader-4-line spin me-2"></i><span>Searching...</span>');

            // AJAX search for product
            $.ajax({
                url: "{{ route('products.search-barcode') }}",
                method: 'GET',
                data: { barcode: barcode },
                success: function(response) {
                    if(response.success) {
                        // Product found, highlight and scroll to it
                        $('#scannerStatus').html('<i class="ri-checkbox-circle-line text-success me-2"></i><span class="text-success">Product found: ' + response.product.name + '</span>');
                        
                        // Find and highlight the product row
                        $('#productsTable tbody tr').each(function() {
                            var barcodeCell = $(this).find('td:nth-child(2)').text().trim();
                            if(barcodeCell.includes(barcode)) {
                                $(this).addClass('table-warning animate-pulse');
                                $('html, body').animate({
                                    scrollTop: $(this).offset().top - 100
                                }, 500);
                                
                                // Remove highlight after 3 seconds
                                setTimeout(function() {
                                    $(this).removeClass('table-warning animate-pulse');
                                }.bind(this), 3000);
                                return false;
                            }
                        });
                        
                        $('#barcodeScanner').val('');
                        setTimeout(function() {
                            $('#scannerStatus').html('<i class="ri-checkbox-blank-circle-line text-muted me-2"></i><span class="text-muted">Ready to scan</span>');
                        }, 3000);
                    } else {
                        // Product not found - automatically redirect to create with barcode
                        $('#scannerStatus').html('<i class="ri-error-warning-line text-warning me-2"></i><span class="text-warning">Product not found - Redirecting to create...</span>');
                        
                        showNotification('Product not found. Redirecting to create new product...', 'info');
                        
                        // Auto redirect after 1 second
                        setTimeout(function() {
                            window.location.href = "{{ route('products.create') }}?barcode=" + barcode;
                        }, 1000);
                    }
                },
                error: function() {
                    $('#scannerStatus').html('<i class="ri-error-warning-line text-danger me-2"></i><span class="text-danger">Search failed</span>');
                    setTimeout(function() {
                        $('#scannerStatus').html('<i class="ri-checkbox-blank-circle-line text-muted me-2"></i><span class="text-muted">Ready to scan</span>');
                    }, 2000);
                }
            });
        }
    });
}

function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(function() {
        showNotification('Barcode copied: ' + text, 'success');
    }, function(err) {
        console.error('Copy failed: ', err);
    });
}

function printSingleBarcode(productId) {
    window.open('{{ route("products.print-barcode") }}?product=' + productId, '_blank');
}

function showNotification(message, type) {
    var alertClass = 'alert-' + type;
    var notification = $('<div class="alert ' + alertClass + ' alert-dismissible fade show position-fixed" style="top: 20px; right: 20px; z-index: 9999;">' +
        message + 
        '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>' +
        '</div>');
    
    $('body').append(notification);
    setTimeout(function() {
        notification.alert('close');
    }, 3000);
}

// Start waiting for jQuery
waitForJQuery();
</script>
@push('scripts')
@endsection
