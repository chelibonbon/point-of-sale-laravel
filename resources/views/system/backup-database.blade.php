@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4>
            <i class="ri-database-2-line me-2"></i>Backup Database
        </h4>
        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
            <i class="ri-arrow-left-line"></i> Kembali
        </a>
    </div>

    <div class="row">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Export Database</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted">Download backup database dalam format SQL.</p>
                    <div class="mb-3">
                        <label class="form-label">Informasi Database:</label>
                        <div class="border rounded p-3 bg-light">
                            <div class="mb-2">
                                <strong>Database:</strong> {{ config('database.connections.mysql.database') }}
                            </div>
                            <div class="mb-2">
                                <strong>Host:</strong> {{ config('database.connections.mysql.host') }}
                            </div>
                            <div>
                                <strong>Backup Terakhir:</strong> 
                                <span id="lastBackup">{{ $lastBackupTime ?? 'Belum ada backup' }}</span>
                            </div>
                        </div>
                    </div>
                    <form action="{{ route('system.backup-database.export') }}" method="GET">
                        <button type="submit" class="btn btn-success">
                            <i class="ri-download-line"></i> Export Database
                        </button>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Import Database</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted">Upload file SQL untuk restore database.</p>
                    <div class="alert alert-danger">
                        <i class="ri-alert-line"></i>
                        <strong>PERINGATAN KRITIS:</strong> Import database akan <strong>MENGHAPUS SEMUA DATA YANG ADA</strong> dan menggantinya sepenuhnya dengan data dari file SQL. Semua tabel akan di-drop dan dibuat ulang. Pastikan Anda memiliki backup sebelum melakukan import!
                    </div>
                    <form action="{{ route('system.backup-database.import') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Pilih File SQL</label>
                            <input type="file" class="form-control" name="sql_file" accept=".sql" required>
                            @error('sql_file')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-warning">
                            <i class="ri-upload-line"></i> Import Database
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Informasi Backup</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="text-center">
                                <div class="avatar-lg bg-primary text-white rounded-circle d-flex align-items-center justify-content-center mx-auto mb-2" style="width: 80px; height: 80px; border-radius: 50%;">
                                    <i class="ri-database-2-line fs-2"></i>
                                </div>
                                <h6>Total Tables</h6>
                                <h4 id="totalTables">{{ $totalTables ?? 0 }}</h4>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center">
                                <div class="avatar-lg bg-success text-white rounded-circle d-flex align-items-center justify-content-center mx-auto mb-2" style="width: 80px; height: 80px; border-radius: 50%;">
                                    <i class="ri-hard-drive-2-line fs-2"></i>
                                </div>
                                <h6>Database Size</h6>
                                <h4 id="dbSize">{{ $dbSize ? $dbSize . ' MB' : '0 MB' }}</h4>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center">
                                <div class="avatar-lg bg-warning text-white rounded-circle d-flex align-items-center justify-content-center mx-auto mb-2" style="width: 80px; height: 80px; border-radius: 50%;">
                                    <i class="ri-time-line fs-2"></i>
                                </div>
                                <h6>Last Backup</h6>
                                <h4 id="lastBackupTime">{{ $lastBackupTime === 'Never' ? 'Never' : \Carbon\Carbon::parse($lastBackupTime)->diffForHumans() }}</h4>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center">
                                <div class="avatar-lg bg-info text-white rounded-circle d-flex align-items-center justify-content-center mx-auto mb-2" style="width: 80px; height: 80px; border-radius: 50%;">
                                    <i class="ri-shield-check-line fs-2"></i>
                                </div>
                                <h6>Status</h6>
                                <h4>
                                    <span class="badge bg-success">Ready</span>
                                </h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Auto-refresh database information every 30 seconds
document.addEventListener('DOMContentLoaded', function() {
    function refreshBackupInfo() {
        fetch('{{ route("system.backup-database") }}', {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.text())
        .then(html => {
            // This is a simple refresh - in production, you might want to use JSON API
            console.log('Backup info refreshed');
        })
        .catch(error => console.log('Error refreshing backup info:', error));
    }
    
    // Refresh every 30 seconds
    setInterval(refreshBackupInfo, 30000);
});
</script>
@endpush
