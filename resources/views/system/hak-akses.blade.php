@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4>
            <i class="ri-user-settings-line me-2"></i>Hak Akses Menu
        </h4>
        <!-- @if(Auth::user()->role === 'superadmin' || Auth::user()->role === 'admin')
            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addMenuModal">
                <i class="ri-add-line"></i> Tambah Menu Baru
            </button>
        @endif -->
    </div>

    <!-- Menu Access Management for Admin/Superadmin -->
    @if(Auth::user()->role === 'superadmin' || Auth::user()->role === 'admin')
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="ri-settings-3-line me-2"></i>Manajemen Hak Akses Menu
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('system.hak-akses.save') }}" method="POST">
                    @csrf
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th class="text-center" style="width: 200px;">Menu</th>
                                    @foreach($roles as $roleKey => $roleLabel)
                                        <th class="text-center" style="width: 120px;">
                                            {{ $roleLabel }}
                                        </th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($menus as $menuKey => $menuLabel)
                                    <tr>
                                        <td class="fw-medium">
                                            {{ $menuLabel }}
                                            @if(isset($customMenus[$menuKey]) && $customMenus[$menuKey])
                                                <span class="badge bg-info ms-2">Custom</span>
                                            @endif
                                        </td>
                                        @foreach($roles as $roleKey => $roleLabel)
                                            <td class="text-center">
                                                <div class="form-check form-check-custom form-check-solid form-check-success form-check-lg d-flex justify-content-center">
                                                    <input class="form-check-input" 
                                                           type="checkbox" 
                                                           name="access[{{ $roleKey }}][{{ $menuKey }}]" 
                                                           value="1"
                                                           {{ isset($accessData[$roleKey][$menuKey]) && $accessData[$roleKey][$menuKey] ? 'checked' : '' }}>
                                                </div>
                                            </td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="d-flex justify-content-end mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="ri-save-line me-2"></i>Simpan Hak Akses
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @else
        <div class="card">
            <div class="card-body text-center">
                <div class="py-5">
                    <i class="ri-lock-line display-1 text-muted"></i>
                    <h5 class="mt-3">Akses Terbatas</h5>
                    <p class="text-muted">Hanya Admin dan Superadmin yang dapat mengakses manajemen hak akses menu.</p>
                </div>
            </div>
        </div>
    @endif

    <!-- Add Menu Modal -->
    @if(Auth::user()->role === 'superadmin' || Auth::user()->role === 'admin')
        <div class="modal fade" id="addMenuModal" tabindex="-1" aria-labelledby="addMenuModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="addMenuModalLabel">
                            <i class="ri-add-line me-2"></i>Tambah Menu Baru
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="{{ route('system.hak-akses.add-menu') }}" method="POST">
                        @csrf
                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="menu_name" class="form-label">Nama Menu</label>
                                <input type="text" class="form-control" id="menu_name" name="menu_name" required 
                                       placeholder="Contoh: Laporan Keuangan">
                                <div class="form-text">Nama menu yang akan ditampilkan di tabel hak akses.</div>
                            </div>
                            <div class="mb-3">
                                <label for="menu_key" class="form-label">Kode Menu</label>
                                <input type="text" class="form-control" id="menu_key" name="menu_key" required 
                                       placeholder="Contoh: laporan_keuangan">
                                <div class="form-text">Kode unik untuk menu (tanpa spasi, gunakan underscore).</div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-success">
                                <i class="ri-save-line me-2"></i>Tambah Menu
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
