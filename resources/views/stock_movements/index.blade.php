@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            <i class="ri-exchange-line me-2"></i>Stock Movements
        </h5>
        <div class="d-flex gap-2">
            <!-- <a href="{{ route('stock-movements.bulk') }}" class="btn btn-info">
                <i class="ri-stack-line"></i> Bulk Stock In
            </a> -->
            <a href="{{ route('stock-movements.create') }}" class="btn btn-primary">
                <i class="ri-add-line"></i> Add Stock Movement
            </a>
            
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive text-nowrap">
            <table class="table table-hover" id="stockMovementsTable">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Product</th>
                        <th>Type</th>
                        <th>Quantity</th>
                        <th>Note</th>
                        <th>Reference</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($stockMovements as $index => $movement)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>
                            @if($movement->product)
                                <div class="d-flex align-items-center">
                                    @if($movement->product->image)
                                        <img src="{{ asset($movement->product->image) }}" alt="{{ $movement->product->name }}" class="rounded me-2" width="30" height="30">
                                    @else
                                        <div class="bg-light rounded d-flex align-items-center justify-content-center me-2" style="width: 30px; height: 30px;">
                                            <i class="ri-image-line text-muted"></i>
                                        </div>
                                    @endif
                                    <div>
                                        <strong>{{ $movement->product->name }}</strong><br>
                                        <small class="text-muted">Barcode: {{ $movement->product->barcode }}</small>
                                    </div>
                                </div>
                            @else
                                <span class="text-danger">Product deleted</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge @if($movement->type === 'in') bg-success @else bg-danger @endif">
                                {{ strtoupper($movement->type) }}
                            </span>
                        </td>
                        <td>
                            <span class="badge @if($movement->type === 'in') bg-success @else bg-danger @endif">
                                @if($movement->type === 'in') + @else - @endif {{ $movement->quantity }}
                            </span>
                        </td>
                        <td>
                            <span class="text-muted">{{ $movement->note ?: '-' }}</span>
                        </td>
                        <td>
                            <small class="text-muted">
                                {{ ucfirst($movement->reference_type) }}
                                @if($movement->reference_id)
                                    #{{ $movement->reference_id }}
                                @endif
                            </small>
                        </td>
                        <td>{{ $movement->created_at->format('d M Y H:i') }}</td>
                        <td>
                            <a class="btn btn-sm btn-outline-primary" href="{{ route('stock-movements.show', $movement->id) }}">
                                <i class="ri-eye-line"></i>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    $('#stockMovementsTable').DataTable({
        responsive: true
    });
});
</script>
@endsection
