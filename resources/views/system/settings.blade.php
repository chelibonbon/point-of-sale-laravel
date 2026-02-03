@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4>
            <i class="ri-settings-3-line me-2"></i>Pengaturan Sistem
        </h4>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="ri-global-line me-2"></i>Pengaturan Aplikasi
                    </h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('system.settings.update') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="row g-3">
                            <!-- Logo Upload -->
                            <div class="col-md-6">
                                <label class="form-label">Logo Aplikasi</label>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="logo-preview">
                                        @if($settings['app_logo'])
                                            <img src="{{ asset($settings['app_logo']) }}" alt="Logo" class="img-thumbnail" style="width: 80px; height: 80px; object-fit: cover;">
                                        @else
                                            <div class="bg-light d-flex align-items-center justify-content-center" style="width: 80px; height: 80px; border-radius: 8px;">
                                                <i class="ri-image-add-line text-muted fs-3"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <div>
                                        <input type="file" class="form-control" name="app_logo" accept="image/*" id="logoInput">
                                        <small class="text-muted">Format: JPG, PNG, GIF (Max: 2MB)</small>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- App Name -->
                            <div class="col-md-6">
                                <label class="form-label">Nama Aplikasi</label>
                                <input type="text" class="form-control" name="app_name" value="{{ $settings['app_name'] }}" required placeholder="Masukkan nama aplikasi">
                            </div>
                            
                            <!-- Company Name -->
                            <div class="col-md-6">
                                <label class="form-label">Nama Perusahaan</label>
                                <input type="text" class="form-control" name="company_name" value="{{ $settings['company_name'] }}" placeholder="Nama perusahaan">
                            </div>
                            
                            <!-- Phone -->
                            <div class="col-md-6">
                                <label class="form-label">Telepon</label>
                                <input type="text" class="form-control" name="company_phone" value="{{ $settings['company_phone'] }}" placeholder="No. telepon">
                            </div>
                            
                            <!-- Address -->
                            <div class="col-md-6">
                                <label class="form-label">Alamat</label>
                                <textarea class="form-control" name="company_address" rows="3" placeholder="Alamat lengkap">{{ $settings['company_address'] }}</textarea>
                            </div>
                            
                            <!-- Email -->
                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" name="company_email" value="{{ $settings['company_email'] }}" placeholder="Email perusahaan">
                            </div>
                            
                            <!-- Currency -->
                            <div class="col-md-4">
                                <label class="form-label">Mata Uang</label>
                                <select class="form-select" name="currency" required>
                                    <option value="IDR" {{ $settings['currency'] == 'IDR' ? 'selected' : '' }}>IDR - Rupiah</option>
                                    <option value="USD" {{ $settings['currency'] == 'USD' ? 'selected' : '' }}>USD - Dollar</option>
                                    <option value="EUR" {{ $settings['currency'] == 'EUR' ? 'selected' : '' }}>EUR - Euro</option>
                                </select>
                            </div>
                            
                            <!-- Date Format -->
                            <div class="col-md-4">
                                <label class="form-label">Format Tanggal</label>
                                <select class="form-select" name="date_format" required>
                                    <option value="d-m-Y" {{ $settings['date_format'] == 'd-m-Y' ? 'selected' : '' }}>DD-MM-YYYY</option>
                                    <option value="m/d/Y" {{ $settings['date_format'] == 'm/d/Y' ? 'selected' : '' }}>MM/DD/YYYY</option>
                                    <option value="Y-m-d" {{ $settings['date_format'] == 'Y-m-d' ? 'selected' : '' }}>YYYY-MM-DD</option>
                                </select>
                            </div>
                            
                            <!-- Items Per Page -->
                            <div class="col-md-4">
                                <label class="form-label">Item Per Halaman</label>
                                <input type="number" class="form-control" name="items_per_page" value="{{ $settings['items_per_page'] }}" min="5" max="100" required>
                            </div>
                            
                            <!-- Action Buttons -->
                            <div class="col-12">
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="ri-save-line me-2"></i>Simpan Pengaturan
                                    </button>
                                    <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
                                        <i class="ri-arrow-left-line me-2"></i>Kembali
                                    </a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <!-- Current Settings Preview -->
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">
                        <i class="ri-eye-line me-2"></i>Preview Pengaturan
                    </h5>
                </div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        @if($settings['app_logo'])
                            <img src="{{ asset($settings['app_logo']) }}" alt="Logo" class="img-fluid" style="max-width: 120px; max-height: 120px;">
                        @else
                            <div class="bg-light d-flex align-items-center justify-content-center mx-auto" style="width: 120px; height: 120px; border-radius: 12px;">
                                <i class="ri-image-add-line text-muted fs-1"></i>
                            </div>
                        @endif
                    </div>
                    
                    <div class="text-center">
                        <h5 class="text-primary">{{ $settings['app_name'] }}</h5>
                        <p class="text-muted mb-2">{{ $settings['company_name'] }}</p>
                        <div class="small text-muted">
                            <div><i class="ri-phone-line me-1"></i>{{ $settings['company_phone'] ?: 'Not set' }}</div>
                            <div><i class="ri-mail-line me-1"></i>{{ $settings['company_email'] ?: 'Not set' }}</div>
                            <div><i class="ri-map-pin-line me-1"></i>{{ $settings['company_address'] ?: 'Not set' }}</div>
                            <div><i class="ri-money-dollar-circle-line me-1"></i>{{ $settings['currency'] }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Logo preview on file select
document.getElementById('logoInput').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.querySelector('.logo-preview img, .logo-preview > div');
            if (preview.tagName === 'IMG') {
                preview.src = e.target.result;
            } else {
                preview.outerHTML = `<img src="${e.target.result}" alt="Logo" class="img-thumbnail" style="width: 80px; height: 80px; object-fit: cover;">`;
            }
        };
        reader.readAsDataURL(file);
    }
});
</script>
@endsection
