@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            <i class="ri-eye-line me-2"></i>Stock Movement Details
        </h5>
        <a href="{{ route('stock-movements.index') }}" class="btn btn-outline-secondary">
            <i class="ri-arrow-left-line"></i> Back to Stock Movements
        </a>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <h6 class="mb-3">Movement Information</h6>
                <table class="table table-borderless">
                    <tr>
                        <td width="150"><strong>Product:</strong></td>
                        <td>
                            @if($stockMovement->product)
                                <div class="d-flex align-items-center">
                                    @if($stockMovement->product->image)
                                        <img src="{{ asset($stockMovement->product->image) }}" alt="{{ $stockMovement->product->name }}" class="rounded me-2" width="40" height="40">
                                    @else
                                        <div class="bg-light rounded d-flex align-items-center justify-content-center me-2" style="width: 40px; height: 40px;">
                                            <i class="ri-image-line text-muted"></i>
                                        </div>
                                    @endif
                                    <div>
                                        <strong>{{ $stockMovement->product->name }}</strong><br>
                                        <small class="text-muted">Barcode: {{ $stockMovement->product->barcode }}</small>
                                    </div>
                                </div>
                            @else
                                <span class="text-danger">Product deleted</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td><strong>Type:</strong></td>
                        <td>
                            <span class="badge @if($stockMovement->type === 'in') bg-success @else bg-danger @endif">
                                {{ strtoupper($stockMovement->type) }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <td><strong>Quantity:</strong></td>
                        <td>
                            <span class="badge @if($stockMovement->type === 'in') bg-success @else bg-danger @endif fs-6">
                                @if($stockMovement->type === 'in') + @else - @endif {{ $stockMovement->quantity }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <td><strong>Note:</strong></td>
                        <td>{{ $stockMovement->note ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td><strong>Reference:</strong></td>
                        <td>
                            <small class="text-muted">
                                {{ ucfirst($stockMovement->reference_type) }}
                                @if($stockMovement->reference_id)
                                    #{{ $stockMovement->reference_id }}
                                @endif
                            </small>
                        </td>
                    </tr>
                    <tr>
                        <td><strong>Created At:</strong></td>
                        <td>{{ $stockMovement->created_at->format('d M Y H:i:s') }}</td>
                    </tr>
                </table>
            </div>
            
            @if($stockMovement->product)
            <div class="col-md-6">
                <h6 class="mb-3">Product Information</h6>
                <table class="table table-borderless">
                    <tr>
                        <td width="150"><strong>Current Stock:</strong></td>
                        <td>
                            <span class="badge @if($stockMovement->product->stock <= 10) bg-danger @elseif($stockMovement->product->stock <= 50) bg-warning @else bg-success @endif">
                                {{ $stockMovement->product->stock }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <td><strong>Price:</strong></td>
                        <td>Rp {{ number_format($stockMovement->product->price, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td><strong>Buy Price:</strong></td>
                        <td>Rp {{ number_format($stockMovement->product->buy_price, 0, ',', '.') }}</td>
                    </tr>
                    @if($stockMovement->product->category)
                    <tr>
                        <td><strong>Category:</strong></td>
                        <td>{{ $stockMovement->product->category->name }}</td>
                    </tr>
                    @endif
                </table>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
