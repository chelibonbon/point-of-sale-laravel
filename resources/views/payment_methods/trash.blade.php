@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            <i class="ri-delete-bin-line me-2"></i>Deleted Payment Methods
        </h5>
        <a href="{{ route('payment-methods.index') }}" class="btn btn-outline-secondary">
            <i class="ri-arrow-left-line"></i> Back to Payment Methods
        </a>
    </div>
    <div class="card-body">
        @if($paymentMethods->count() > 0)
        <div class="table-responsive text-nowrap">
            <table class="table table-hover" id="trashTable">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Name</th>
                        <th>Code</th>
                        <th>Status</th>
                        <th>Deleted At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($paymentMethods as $index => $paymentMethod)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>
                            <strong>{{ $paymentMethod->name }}</strong>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark">{{ $paymentMethod->code ?: '-' }}</span>
                        </td>
                        <td>
                            <span class="badge @if($paymentMethod->is_active) bg-success @else bg-danger @endif">
                                {{ $paymentMethod->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td>{{ $paymentMethod->deleted_at->format('d M Y H:i') }}</td>
                        <td>
                            <div class="dropdown">
                                <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                    <i class="ri-more-2-line"></i>
                                </button>
                                <div class="dropdown-menu">
                                    <form action="{{ route('payment-methods.restore', $paymentMethod->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item">
                                            <i class="ri-refresh-line me-1"></i> Restore
                                        </button>
                                    </form>
                                    @if(auth()->user()->role === 'superadmin')
                                    <form action="{{ route('payment-methods.force-delete', $paymentMethod->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to permanently delete this payment method? This action cannot be undone.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="ri-delete-bin-line me-1"></i> Delete Permanently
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
        @else
        <div class="text-center py-5">
            <i class="ri-delete-bin-line" style="font-size: 48px; color: #ccc;"></i>
            <h5 class="mt-3 text-muted">No deleted payment methods found</h5>
            <a href="{{ route('payment-methods.index') }}" class="btn btn-primary mt-2">
                <i class="ri-arrow-left-line"></i> Back to Payment Methods
            </a>
        </div>
        @endif
    </div>
</div>
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    $('#trashTable').DataTable({
        responsive: true
    });
});
</script>
@endsection
