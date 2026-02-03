@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4>
            <i class="ri-file-list-3-line me-2"></i>Transaction Details
        </h4>
        <div>
            <a href="{{ route('transaction-history.print-receipt', $transaction->id) }}" 
               class="btn btn-primary" 
               target="_blank">
                <i class="ri-printer-line"></i> Print Receipt
            </a>
            <a href="{{ route('transaction-history.index') }}" class="btn btn-outline-secondary ms-2">
                <i class="ri-arrow-left-line"></i> Back
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Transaction Info -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Transaction Information</h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <td><strong>Transaction ID:</strong></td>
                            <td>#{{ str_pad($transaction->id, 6, '0', STR_PAD_LEFT) }}</td>
                        </tr>
                        <tr>
                            <td><strong>Transaction Code:</strong></td>
                            <td>
                                <span class="badge bg-secondary">{{ $transaction->transaction_code }}</span>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Date & Time:</strong></td>
                            <td>{{ $transaction->created_at->format('d M Y H:i:s') }}</td>
                        </tr>
                        <tr>
                            <td><strong>Payment Method:</strong></td>
                            <td>
                                <span class="badge bg-info">{{ $transaction->paymentMethod ? $transaction->paymentMethod->name : 'Unknown' }}</span>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <!-- Payment Summary -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Payment Summary</h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <td><strong>Subtotal:</strong></td>
                            <td class="text-end">Rp {{ number_format($transaction->total_amount / 1.1, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td><strong>Tax (10%):</strong></td>
                            <td class="text-end">Rp {{ number_format($transaction->total_amount / 11, 0, ',', '.') }}</td>
                        </tr>
                        <tr class="border-top">
                            <td><strong>Total Amount:</strong></td>
                            <td class="text-end"><strong>Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</strong></td>
                        </tr>
                        <tr>
                            <td><strong>Amount Paid:</strong></td>
                            <td class="text-end">Rp {{ number_format($transaction->amount_paid, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td><strong>Change:</strong></td>
                            <td class="text-end text-success">Rp {{ number_format($transaction->change, 0, ',', '.') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Items Table -->
    <div class="card mt-4">
        <div class="card-header">
            <h5 class="mb-0">Items Purchased</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Code</th>
                            <th class="text-end">Price</th>
                            <th class="text-end">Quantity</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transaction->items as $item)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <strong>{{ $item->product->name }}</strong>
                                    @if($item->product->category)
                                        <span class="badge bg-secondary ms-2">{{ $item->product->category->name }}</span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <code>{{ $item->product->code }}</code>
                            </td>
                            <td class="text-end">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                            <td class="text-end">{{ $item->quantity }}</td>
                            <td class="text-end"><strong>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</strong></td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="table-active">
                            <th colspan="4" class="text-end">Total:</th>
                            <th class="text-end">Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
