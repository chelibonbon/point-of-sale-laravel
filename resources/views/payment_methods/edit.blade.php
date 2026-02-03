@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="ri-edit-line me-2"></i>Edit Payment Method
        </h5>
    </div>
    <div class="card-body">
        <form action="{{ route('payment-methods.update', $paymentMethod->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label" for="name">
                        <i class="ri-text"></i> Payment Method Name
                    </label>
                    <input type="text" 
                           class="form-control" 
                           id="name" 
                           name="name" 
                           value="{{ old('name', $paymentMethod->name) }}" 
                           required 
                           placeholder="Enter payment method name" />
                    @error('name')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label" for="code">
                        <i class="ri-code-line"></i> Code
                    </label>
                    <input type="text" 
                           class="form-control" 
                           id="code" 
                           name="code" 
                           value="{{ old('code', $paymentMethod->code) }}" 
                           placeholder="Enter payment code (optional)" />
                    @error('code')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label" for="is_active">
                        <i class="ri-toggle-line"></i> Status
                    </label>
                    <div class="form-check">
                        <input class="form-check-input" 
                               type="checkbox" 
                               id="is_active" 
                               name="is_active" 
                               value="1" 
                               {{ old('is_active', $paymentMethod->is_active) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_active">
                            Active
                        </label>
                    </div>
                    <small class="text-muted">Uncheck to make this payment method inactive</small>
                </div>
            </div>
            
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="ri-save-line"></i> Update Payment Method
                </button>
                <a href="{{ route('payment-methods.index') }}" class="btn btn-outline-secondary">
                    <i class="ri-arrow-left-line"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
