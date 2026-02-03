@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="ri-user-add-line me-2"></i>Add User
        </h5>
    </div>
    <div class="card-body">
        <form action="{{ route('users.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label" for="name">
                        <i class="ri-user-line"></i> Full Name
                    </label>
                    <input type="text" 
                           class="form-control" 
                           id="name" 
                           name="name" 
                           value="{{ old('name') }}" 
                           required 
                           placeholder="Enter full name" />
                    @error('name')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label" for="email">
                        <i class="ri-mail-line"></i> Email Address
                    </label>
                    <input type="email" 
                           class="form-control" 
                           id="email" 
                           name="email" 
                           value="{{ old('email') }}" 
                           required 
                           placeholder="Enter email address" />
                    @error('email')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label" for="password">
                        <i class="ri-lock-line"></i> Password
                    </label>
                    <input type="password" 
                           class="form-control" 
                           id="password" 
                           name="password" 
                           required 
                           placeholder="Enter password" />
                    @error('password')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label" for="password_confirmation">
                        <i class="ri-lock-line"></i> Confirm Password
                    </label>
                    <input type="password" 
                           class="form-control" 
                           id="password_confirmation" 
                           name="password_confirmation" 
                           required 
                           placeholder="Confirm password" />
                    @error('password_confirmation')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label" for="role">
                        <i class="ri-shield-user-line"></i> Role
                    </label>
                    <select class="form-select" id="role" name="role" required>
                        <option value="">Select Role</option>
                        <option value="kasir" {{ old('role') == 'kasir' ? 'selected' : '' }}>Kasir</option>
                        <option value="leader_kasir" {{ old('role') == 'leader_kasir' ? 'selected' : '' }}>Leader Kasir</option>
                        <option value="manajer" {{ old('role') == 'manajer' ? 'selected' : '' }}>Manajer</option>
                        <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="superadmin" {{ old('role') == 'superadmin' ? 'selected' : '' }}>Super Admin</option>
                    </select>
                    @error('role')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label" for="photo">
                        <i class="ri-image-line"></i> Photo
                    </label>
                    <input type="file" 
                           class="form-control" 
                           id="photo" 
                           name="photo" 
                           accept="image/jpeg,image/jpg,image/png,image/gif,image/webp" />
                    <small class="text-muted">Allowed: JPEG, JPG, PNG, GIF, WebP (Max 2MB)</small>
                    @error('photo')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="ri-save-line"></i> Save User
                </button>
                <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">
                    <i class="ri-arrow-left-line"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
