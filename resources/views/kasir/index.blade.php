@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- Left Column - Scanner and Cart -->
        <div class="col-lg-8">
            <!-- Scanner Section -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="ri-camera-line me-2"></i>Scan Barcode / Manual Input
                    </h5>
                </div>
                <div class="card-body">
                    <form id="addToCartForm">
                        @csrf
                        <div class="row align-items-end">
                            <div class="col-md-8">
                                <div class="input-group">
                                    <input type="text" 
                                           class="form-control" 
                                           id="productCode" 
                                           name="product_code"
                                           placeholder="Scan barcode or enter product code..."
                                           autofocus>
                                    <button class="btn btn-primary" type="submit">
                                        <i class="ri-add-line"></i> Add
                                    </button>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Quantity</label>
                                <input type="number" 
                                       class="form-control" 
                                       id="quantity" 
                                       name="quantity"
                                       value="1" 
                                       min="1">
                            </div>
                        </div>
                        <div class="mt-2">
                            <small class="text-muted">Tips: Scan barcode dengan scanner (cursor di input) atau ketik manual lalu tekan Enter</small>
                            <div class="mt-1">
                                <small class="text-info">
                                    <i class="ri-information-line"></i> 
                                    Test dengan barcode: <strong>1701010010004</strong>
                                </small>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Cart Table -->
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="ri-shopping-cart-line me-2"></i>Shopping Cart
                    </h5>
                    <button class="btn btn-sm btn-outline-danger" id="clearCartBtn" 
                        title="Clear cart (requires Leader Kasir authorization)">
                        <i class="ri-delete-bin-line"></i> Clear Cart
                    </button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover" id="cartTable">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Subtotal</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($cartItems as $item)
                                <tr data-product-id="{{ $item['product']->id }}">
                                    <td style="vertical-align: middle;">
                                        <div class="d-flex align-items-center">
                                            <div class="me-3">
                                                @if($item['product']->image)
                                                    <img src="{{ asset($item['product']->image) }}" 
                                                         alt="{{ $item['product']->name }}" 
                                                         class="rounded" 
                                                         style="width: 50px; height: 50px; object-fit: cover;">
                                                @else
                                                    <div class="rounded bg-secondary d-flex align-items-center justify-content-center" 
                                                         style="width: 50px; height: 50px;">
                                                        <i class="ri-image-line text-white"></i>
                                                    </div>
                                                @endif
                                            </div>
                                            <div>
                                                <strong>{{ $item['product']->name }}</strong>
                                                <br>
                                                <small class="text-muted">{{ $item['product']->barcode }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td style="vertical-align: middle;">Rp {{ number_format($item['price'], 0, ',', '.') }}</td>
                                    <td class="text-center" style="vertical-align: middle;">
                                        <input type="number" 
                                               class="form-control form-control-sm quantity-input" 
                                               value="{{ $item['quantity'] }}" 
                                               min="0" 
                                               max="{{ $item['product']->stock }}"
                                               data-product-id="{{ $item['product']->id }}"
                                               style="width: 80px; margin: 0 auto; text-align: center; display: inline-block;">
                                    </td>
                                    <td class="subtotal" style="vertical-align: middle; text-align: right;">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</td>
                                    <td style="vertical-align: middle; text-align: center;">
                                        <button class="btn btn-sm btn-danger remove-item-btn" 
                                                data-product-id="{{ $item['product']->id }}"
                                                title="Remove item (requires Leader Kasir authorization)">
                                            <i class="ri-delete-bin-line"></i>
                                        </button>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted">
                                        <i class="ri-shopping-cart-line fs-1"></i>
                                        <br>Cart is empty
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column - Payment -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="ri-bank-card-line me-2"></i>Payment
                    </h5>
                </div>
                <div class="card-body">
                    <!-- Total Summary -->
                    <div class="mb-4">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal:</span>
                            <strong id="subtotal">Rp {{ number_format($total, 0, ',', '.') }}</strong>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-3">
                            <h5>Total:</h5>
                            <h5 class="text-primary" id="totalAmount">Rp {{ number_format($total, 0, ',', '.') }}</h5>
                        </div>
                    </div>

                    <!-- Payment Method -->
                    <div class="mb-3">
                        <label class="form-label">Payment Method</label>
                        <select class="form-select" id="paymentMethod" required>
                            <option value="">Select Payment Method</option>
                            @foreach($paymentMethods as $method)
                            <option value="{{ $method->id }}">{{ $method->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Amount Paid -->
                    <div class="mb-3">
                        <label class="form-label">Amount Paid</label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="text" 
                                   class="form-control" 
                                   id="amountPaid" 
                                   placeholder=""
                                   style="text-align: right;">
                        </div>
                    </div>

                    <!-- Change -->
                    <div class="mb-4">
                        <div class="d-flex justify-content-between">
                            <span>Change:</span>
                            <strong class="text-success" id="change">Rp 0</strong>
                        </div>
                    </div>

                    <!-- Checkout Button -->
                    <button class="btn btn-success w-100" id="checkoutBtn">
                        <i class="ri-check-line"></i> Process Transaction
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Remove Item Modal -->
<div class="modal fade" id="removeItemModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Authorization Required</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>This action requires Leader Kasir authorization. Please enter your PIN to continue.</p>
                <div class="mb-3">
                    <label class="form-label">Enter PIN:</label>
                    <input type="password" class="form-control" id="removePin" placeholder="Enter PIN">
                    <!-- <small class="text-muted">Default PIN: 1234 (Leader Kasir), 5678 (Admin), 9999 (Superadmin)</small> -->
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmRemoveBtn">Confirm</button>
            </div>
        </div>
    </div>
</div>

<!-- Success Modal -->
<div class="modal fade" id="successModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Transaction Successful</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="text-center">
                    <i class="ri-check-line text-success" style="font-size: 3rem;"></i>
                    <h6 class="mt-3">Transaction completed successfully!</h6>
                    <p>Transaction ID: <strong id="transactionId"></strong></p>
                    <div class="mt-3">
                        <button class="btn btn-primary" id="printReceiptBtn" onclick="printReceipt('{{ $transactionId ?? '' }}')">
                            <i class="ri-printer-line"></i> Print Receipt
                        </button>
                        <button class="btn btn-secondary ms-2" data-bs-dismiss="modal">
                            <i class="ri-close-line"></i> Close
                        </button>
                        <button class="btn btn-success ms-2" onclick="newTransaction()">
                            <i class="ri-refresh-line"></i> New Transaction
                        </button>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
            </div>
        </div>
    </div>
@endsection

@push('styles')
<style>
    /* Improve table alignment */
    .table td {
        vertical-align: middle;
    }
    
    .table .subtotal {
        text-align: right;
    }
    
    /* Center remove button */
    .table td:last-child {
        text-align: center;
    }
    
    /* Fix quantity input positioning */
    .quantity-input {
        display: inline-block;
        text-align: center;
        width: 80px !important;
        margin: 0 auto;
    }
    
    /* Ensure table cells have proper height */
    .table td {
        height: auto;
        min-height: 60px;
    }
    
    /* Remove button styling */
    .remove-item-btn {
        padding: 4px 8px;
        font-size: 12px;
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Handle form submission
    const form = document.getElementById('addToCartForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(form);
            const productCode = formData.get('product_code');
            const quantity = formData.get('quantity');
            
            if (!productCode || !productCode.trim()) {
                // Show inline error instead of alert
                const input = document.getElementById('productCode');
                input.classList.add('is-invalid');
                setTimeout(() => input.classList.remove('is-invalid'), 2000);
                return;
            }
            
            // Show loading state
            const submitBtn = form.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="ri-loader-4-line animate-spin"></i> Adding...';
            submitBtn.disabled = true;
            
            // Send request
            fetch('/kasir/add-to-cart', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    product_code: productCode.trim(),
                    quantity: parseInt(quantity) || 1
                })
            })
            .then(response => {
                return response.json().then(data => {
                    if (data.success) {
                        // Show success feedback
                        submitBtn.innerHTML = '<i class="ri-check-line"></i> Added!';
                        submitBtn.classList.add('btn-success');
                        form.reset();
                        
                        // Reload page after short delay
                        setTimeout(() => {
                            window.location.reload();
                        }, 800);
                    } else {
                        // Show error feedback
                        submitBtn.innerHTML = '<i class="ri-error-warning-line"></i> Error';
                        submitBtn.classList.add('btn-danger');
                        
                        // Show error message
                        const input = document.getElementById('productCode');
                        input.classList.add('is-invalid');
                        
                        // Create or update error message
                        let errorDiv = input.parentNode.querySelector('.invalid-feedback');
                        if (!errorDiv) {
                            errorDiv = document.createElement('div');
                            errorDiv.className = 'invalid-feedback';
                            input.parentNode.appendChild(errorDiv);
                        }
                        errorDiv.textContent = data.message;
                        
                        // Reset after delay
                        setTimeout(() => {
                            submitBtn.innerHTML = originalText;
                            submitBtn.classList.remove('btn-danger');
                            submitBtn.disabled = false;
                            input.classList.remove('is-invalid');
                            input.focus();
                        }, 2000);
                    }
                }).catch(error => {
                    console.error('Response error:', error);
                    submitBtn.innerHTML = '<i class="ri-error-warning-line"></i> Error';
                    submitBtn.classList.add('btn-danger');
                    
                    setTimeout(() => {
                        submitBtn.innerHTML = originalText;
                        submitBtn.classList.remove('btn-danger');
                        submitBtn.disabled = false;
                    }, 2000);
                });
            })
            .catch(error => {
                console.error('Fetch error:', error);
                submitBtn.innerHTML = '<i class="ri-error-warning-line"></i> Error';
                submitBtn.classList.add('btn-danger');
                
                setTimeout(() => {
                    submitBtn.innerHTML = originalText;
                    submitBtn.classList.remove('btn-danger');
                    submitBtn.disabled = false;
                }, 2000);
            });
        });
    }
    
    // Handle quantity change
    document.addEventListener('input', function(e) {
        if (e.target.classList.contains('quantity-input')) {
            updateQuantity(e.target);
        }
    });
    
    // Update quantity function
    function updateQuantity(input) {
        const productId = input.dataset.productId;
        const newQuantity = parseInt(input.value) || 0;
        const row = input.closest('tr');
        const priceText = row.querySelector('td:nth-child(2)').textContent;
        const price = parseInt(priceText.replace(/[^\d]/g, ''));
        
        // Update subtotal
        const subtotal = newQuantity * price;
        row.querySelector('.subtotal').textContent = 'Rp ' + subtotal.toLocaleString('id-ID');
        
        // Show loading state
        const originalValue = input.value;
        input.disabled = true;
        input.style.opacity = '0.5';
        
        // Send update to backend
        fetch('/kasir/update-cart', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                product_id: productId,
                quantity: newQuantity
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update page totals
                updatePageTotals();
                
                // Show success feedback
                input.style.borderColor = '#28a745';
                setTimeout(() => {
                    input.style.borderColor = '';
                }, 1000);
            } else {
                // Show error feedback
                input.value = originalValue;
                input.style.borderColor = '#dc3545';
                
                // Show error message
                let errorDiv = input.parentNode.querySelector('.quantity-error');
                if (!errorDiv) {
                    errorDiv = document.createElement('div');
                    errorDiv.className = 'quantity-error text-danger small';
                    errorDiv.style.fontSize = '0.75rem';
                    input.parentNode.appendChild(errorDiv);
                }
                errorDiv.textContent = data.message;
                
                setTimeout(() => {
                    input.style.borderColor = '';
                    if (errorDiv.parentNode) {
                        errorDiv.remove();
                    }
                }, 3000);
            }
        })
        .catch(error => {
            console.error('Update quantity error:', error);
            input.value = originalValue;
            input.style.borderColor = '#dc3545';
            
            setTimeout(() => {
                input.style.borderColor = '';
            }, 2000);
        })
        .finally(() => {
            input.disabled = false;
            input.style.opacity = '1';
        });
    }
    
    // Update page totals
    function updatePageTotals() {
        fetch('/kasir/get-totals', {
            method: 'GET',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update global totalAmount
                totalAmount = data.total;
                
                // Update subtotal display
                const subtotalElement = document.getElementById('subtotal');
                if (subtotalElement) {
                    subtotalElement.textContent = 'Rp ' + data.total.toLocaleString('id-ID');
                }
                
                // Update total display
                const totalElement = document.getElementById('totalAmount');
                if (totalElement) {
                    totalElement.textContent = 'Rp ' + data.total.toLocaleString('id-ID');
                }
                
                // Update change calculation
                const amountPaidInput = document.getElementById('amountPaid');
                if (amountPaidInput) {
                    calculateChange();
                }
            }
        })
        .catch(error => {
            console.error('Get totals error:', error);
        });
    }
    
    // Payment calculations
    const amountPaidInput = document.getElementById('amountPaid');
    const changeElement = document.getElementById('change');
    let totalAmount = {{ $total }}; // Initial total from backend
    
    if (amountPaidInput && changeElement) {
        // Format currency function with proper Indonesian formatting
        function formatCurrency(amount) {
            const num = parseFloat(amount || 0);
            return num.toLocaleString('id-ID');
        }
        
        // Parse currency input
        function parseCurrency(value) {
            // Remove all non-digit characters
            return parseFloat(value.replace(/[^\d]/g, '')) || 0;
        }
        
        // Calculate change
        function calculateChange() {
            const amountPaid = parseCurrency(amountPaidInput.value);
            const change = amountPaid - totalAmount;
            
            changeElement.textContent = 'Rp ' + formatCurrency(change);
            
            // Add color coding
            if (change >= 0) {
                changeElement.className = 'text-success';
            } else {
                changeElement.className = 'text-danger';
            }
        }
        
        // Format input as user types
        amountPaidInput.addEventListener('input', function(e) {
            let value = e.target.value;
            
            // Remove all non-digit characters
            value = value.replace(/[^\d]/g, '');
            
            // Update input value with formatting
            if (value) {
                e.target.value = formatCurrency(value);
            } else {
                e.target.value = '';
            }
            
            // Calculate change
            calculateChange();
        });
        
        // Format on focus (remove formatting for editing)
        amountPaidInput.addEventListener('focus', function(e) {
            const value = parseCurrency(e.target.value);
            if (value > 0) {
                e.target.value = value.toString();
            } else {
                e.target.value = '';
            }
        });
        
        // Initialize change calculation
        calculateChange();
    }
    
    // Handle clear cart
    const clearBtn = document.getElementById('clearCartBtn');
    if (clearBtn) {
        clearBtn.addEventListener('click', function() {
            if (confirm('Clear all items from cart?')) {
                fetch('/kasir/clear-cart', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        window.location.reload();
                    }
                });
            }
        });
    }
    
    // Handle checkout
    const checkoutBtn = document.getElementById('checkoutBtn');
    if (checkoutBtn) {
        checkoutBtn.addEventListener('click', function() {
            const paymentMethodId = document.getElementById('paymentMethod').value;
            const amountPaid = parseCurrency(document.getElementById('amountPaid').value);
            const total = totalAmount;
            
            if (!paymentMethodId) {
                // Show error for payment method
                const paymentSelect = document.getElementById('paymentMethod');
                paymentSelect.classList.add('is-invalid');
                setTimeout(() => paymentSelect.classList.remove('is-invalid'), 2000);
                return;
            }
            
            if (amountPaid < total) {
                // Show error for insufficient payment
                const amountInput = document.getElementById('amountPaid');
                amountInput.classList.add('is-invalid');
                
                // Create or update error message
                let errorDiv = amountInput.parentNode.parentNode.querySelector('.invalid-feedback');
                if (!errorDiv) {
                    errorDiv = document.createElement('div');
                    errorDiv.className = 'invalid-feedback';
                    amountInput.parentNode.parentNode.appendChild(errorDiv);
                }
                errorDiv.textContent = 'Insufficient payment amount. Minimum: ' + formatCurrency(total);
                
                setTimeout(() => amountInput.classList.remove('is-invalid'), 3000);
                return;
            }
            
            // Show loading state
            const originalText = checkoutBtn.innerHTML;
            checkoutBtn.innerHTML = '<i class="ri-loader-4-line animate-spin"></i> Processing...';
            checkoutBtn.disabled = true;
            
            fetch('/kasir/checkout', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    payment_method_id: paymentMethodId,
                    amount_paid: amountPaid
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('transactionId').textContent = data.transaction_id;
                    const modal = new bootstrap.Modal(document.getElementById('successModal'));
                    modal.show();
                    
                    // Update print receipt button with correct transaction code
                    setTimeout(() => {
                        const printBtn = document.getElementById('printReceiptBtn');
                        if (printBtn) {
                            printBtn.setAttribute('onclick', `printReceipt('${data.transaction_id}')`);
                            console.log('Updated print button with transaction code:', data.transaction_id);
                        } else {
                            console.error('Print receipt button not found');
                        }
                    }, 100);
                } else {
                    alert(data.message);
                }
            })
            .catch(error => {
                console.error('Checkout error:', error);
                alert('Error processing transaction');
            })
            .finally(() => {
                checkoutBtn.innerHTML = originalText;
                checkoutBtn.disabled = false;
            });
        });
    }
    
    // Print receipt function
    function printReceipt(transactionCode) {
        if (transactionCode) {
            console.log('Printing receipt for:', transactionCode);
            const url = '/kasir/print-receipt/' + transactionCode;
            console.log('Opening URL:', url);
            
            // Open in new window with specific size for receipt
            const printWindow = window.open(url, '_blank', 'width=400,height=600,scrollbars=yes,resizable=yes');
            
            if (!printWindow) {
                alert('Please allow popups for this site to print receipt');
                // Fallback: open in same tab
                window.location.href = url;
            }
        } else {
            console.error('No transaction code provided');
            alert('Transaction code not found');
        }
    }
    
    // Global print function for manual trigger
    window.printReceipt = printReceipt;
    
    // Remove item functionality with PIN validation
    document.addEventListener('click', function(e) {
        if (e.target.closest('.remove-item-btn')) {
            e.preventDefault();
            const btn = e.target.closest('.remove-item-btn');
            const productId = btn.dataset.productId;
            
            // Always show PIN modal for security
            const modal = new bootstrap.Modal(document.getElementById('removeItemModal'));
            
            // Reset modal content
            document.querySelector('#removeItemModal .modal-title').textContent = 'Remove Item';
            document.querySelector('#removeItemModal .modal-body p').textContent = 'This action requires Leader Kasir authorization. Please enter your PIN to remove this item.';
            document.getElementById('confirmRemoveBtn').textContent = 'Remove Item';
            document.getElementById('removePin').value = '';
            
            // Show modal
            modal.show();
            
            // Set up confirm button
            document.getElementById('confirmRemoveBtn').onclick = function() {
                const pin = document.getElementById('removePin').value;
                
                if (!pin) {
                    alert('Please enter PIN');
                    return;
                }
                
                // Verify PIN
                fetch('/kasir/verify-pin', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        pin: pin,
                        action: 'remove_item',
                        product_id: productId
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Remove the item
                        removeItem(productId);
                        modal.hide();
                    } else {
                        alert('Invalid PIN or insufficient permissions');
                        document.getElementById('removePin').value = '';
                    }
                })
                .catch(error => {
                    console.error('PIN verification error:', error);
                    alert('Error verifying PIN');
                });
            };
        }
    });
    
    // Clear cart functionality with PIN validation
    document.getElementById('clearCartBtn').addEventListener('click', function(e) {
        e.preventDefault();
        
        // Always show PIN modal for security
        const modal = new bootstrap.Modal(document.getElementById('removeItemModal'));
        
        // Update modal for clear cart
        document.querySelector('#removeItemModal .modal-title').textContent = 'Clear Cart';
        document.querySelector('#removeItemModal .modal-body p').textContent = 'This action requires Leader Kasir authorization. Please enter your PIN to clear the entire cart.';
        document.getElementById('confirmRemoveBtn').textContent = 'Clear Cart';
        document.getElementById('removePin').value = '';
        
        // Show modal
        modal.show();
        
        // Set up confirm button
        document.getElementById('confirmRemoveBtn').onclick = function() {
            const pin = document.getElementById('removePin').value;
            
            if (!pin) {
                alert('Please enter PIN');
                return;
            }
            
            // Verify PIN
            fetch('/kasir/verify-pin', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    pin: pin,
                    action: 'clear_cart'
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Clear the cart
                    clearCart();
                    modal.hide();
                } else {
                    alert('Invalid PIN or insufficient permissions');
                    document.getElementById('removePin').value = '';
                }
            })
            .catch(error => {
                console.error('PIN verification error:', error);
                alert('Error verifying PIN');
            });
        };
    });
    
    // Remove item function
    function removeItem(productId) {
        fetch('/kasir/remove-item', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                product_id: productId
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                window.location.reload();
            } else {
                alert('Error removing item');
            }
        })
        .catch(error => {
            console.error('Remove item error:', error);
            alert('Error removing item');
        });
    }
    
    // Clear cart function
    function clearCart() {
        fetch('/kasir/clear-cart', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                window.location.reload();
            } else {
                alert('Error clearing cart');
            }
        })
        .catch(error => {
            console.error('Clear cart error:', error);
            alert('Error clearing cart');
        });
    }
    
    // New transaction function
    function newTransaction() {
        // Close modal first
        const modal = bootstrap.Modal.getInstance(document.getElementById('successModal'));
        if (modal) {
            modal.hide();
        }
        
        // Clear cart
        fetch('/kasir/clear-cart', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Reload page to start new transaction
                window.location.reload();
            }
        })
        .catch(error => {
            console.error('Clear cart error:', error);
            // Fallback: reload anyway
            window.location.reload();
        });
    }
});
</script>

<style>
.animate-spin {
    animation: spin 1s linear infinite;
}

@keyframes spin {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

/* Smooth transitions for button states */
.btn {
    transition: all 0.3s ease;
}

.is-invalid {
    border-color: #dc3545 !important;
}

.invalid-feedback {
    display: block;
    color: #dc3545;
    font-size: 0.875rem;
    margin-top: 0.25rem;
}
</style>
@endpush
