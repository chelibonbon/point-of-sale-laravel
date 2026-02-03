@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            <i class="ri-bank-card-line me-2"></i>Payment Methods
        </h5>
        <div class="ms-auto d-flex gap-2">
        <a href="{{ route('payment-methods.create') }}" class="btn btn-primary">
            <i class="ri-add-line"></i> Add Payment Method
        </a>
         <a href="{{ route('payment-methods.trash') }}" class="btn btn-danger">
            <i class="ri-delete-bin-line"></i> Trash
        </a>
    </div>
</div>
    <div class="card-body">
        <div class="table-responsive text-nowrap">
            <table class="table table-hover" id="paymentMethodsTable">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Name</th>
                        <th>Code</th>
                        <th>Status</th>
                        <th>Created At</th>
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
                        <td>{{ $paymentMethod->created_at->format('d M Y') }}</td>
                        <td>
                            <div class="dropdown">
                                <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                    <i class="ri-more-2-line"></i>
                                </button>
                                <div class="dropdown-menu">
                                    <a class="dropdown-item" href="{{ route('payment-methods.edit', $paymentMethod->id) }}">
                                        <i class="ri-pencil-line me-1"></i> Edit
                                    </a>
                                    @if(auth()->user()->role === 'superadmin')
                                    <form action="{{ route('payment-methods.destroy', $paymentMethod->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this payment method?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="ri-delete-bin-line me-1"></i> Delete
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
</div>
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    $('#paymentMethodsTable').DataTable({
        responsive: true
    });
});
</script>
@endsection
