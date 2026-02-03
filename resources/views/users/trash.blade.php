@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            <i class="ri-delete-bin-line me-2"></i>Deleted Users
        </h5>
        <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">
            <i class="ri-arrow-left-line"></i> Back to Users
        </a>
    </div>
    <div class="card-body">
        @if($users->count() > 0)
        <div class="table-responsive text-nowrap">
            <table class="table table-hover" id="trashTable">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Foto</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Deleted At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $index => $user)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>
                            @if($user->photo)
                                <img src="{{ asset($user->photo) }}" alt="{{ $user->name }}" class="rounded-circle" width="50" height="50">
                            @else
                                <div class="avatar bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                            @endif
                        </td>
                        <td>
                            <div>
                                <strong>{{ $user->name }}</strong>
                                @if($user->id === auth()->id())
                                    <span class="badge bg-info ms-1">You</span>
                                @endif
                            </div>
                        </td>
                        <td>{{ $user->email }}</td>
                        <td>
                            <span class="badge 
                                @if($user->role === 'superadmin') bg-primary
                                @elseif($user->role === 'admin') bg-danger
                                @elseif($user->role === 'manajer') bg-success
                                @elseif($user->role === 'leader_kasir') bg-warning
                                @else bg-secondary @endif">
                                {{ ucfirst(str_replace('_', ' ', $user->role)) }}
                            </span>
                        </td>
                        <td>{{ $user->deleted_at->format('d M Y H:i') }}</td>
                        <td>
                            <div class="dropdown">
                                <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                    <i class="ri-more-2-line"></i>
                                </button>
                                <div class="dropdown-menu">
                                    <form action="{{ route('users.restore', $user->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item">
                                            <i class="ri-refresh-line me-1"></i> Restore
                                        </button>
                                    </form>
                                    @if(auth()->user()->role === 'superadmin')
                                    <form action="{{ route('users.force-delete', $user->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to permanently delete this user? This action cannot be undone.');">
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
            <h5 class="mt-3 text-muted">No deleted users found</h5>
            <a href="{{ route('users.index') }}" class="btn btn-primary mt-2">
                <i class="ri-arrow-left-line"></i> Back to Users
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
