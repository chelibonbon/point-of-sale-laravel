@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            <i class="ri-user-line me-2"></i>Users
        </h5>
        @if(auth()->user()->role === 'superadmin')
        <div class="ms-auto d-flex gap-2">
        <a href="{{ route('users.create') }}" class="btn btn-primary">
            <i class="ri-add-line"></i> Add User
        </a>
        <a href="{{ route('users.trash') }}" class="btn btn-danger">
                    <i class="ri-delete-bin-line"></i> Trash
                </a>
</div>
        @endif
    </div>
    <div class="card-body">
        <div class="table-responsive text-nowrap">
            <table class="table table-hover" id="usersTable">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Foto</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Created At</th>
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
                                <div class="avatar bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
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
                        <td>{{ $user->created_at->format('d M Y') }}</td>
                        <td>
                            <div class="dropdown">
                                <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                    <i class="ri-more-2-line"></i>
                                </button>
                                <div class="dropdown-menu">
                                    @if(auth()->user()->role === 'superadmin')
                                    <a class="dropdown-item" href="{{ route('users.edit', $user->id) }}">
                                        <i class="ri-pencil-line me-1"></i> 
                                        Edit
                                        @if($user->id === auth()->id())
                                            (Your Account)
                                        @endif
                                    </a>
                                    @if($user->id !== auth()->id())
                                    <form action="{{ route('users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this user?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="ri-delete-bin-line me-1"></i> Delete
                                        </button>
                                    </form>
                                    @endif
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
    $('#usersTable').DataTable({
        responsive: true
    });
});
</script>
@endsection
