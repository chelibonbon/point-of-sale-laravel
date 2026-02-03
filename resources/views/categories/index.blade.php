@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header d-flex align-items-center">
        <h5 class="mb-0">
            <i class="ri-folder-line me-2"></i>Categories
        </h5>
        <div class="ms-auto d-flex gap-2">
        <a href="{{ route('categories.create') }}" class="btn btn-primary">
            <i class="ri-add-line"></i> Add Category
        </a>
        <a href="{{ route('categories.trash') }}" class="btn btn-danger">
            <i class="ri-delete-bin-line"></i> Trash
        </a>
</div>
    </div>
    <div class="card-body">
        <div class="table-responsive text-nowrap">
            <table class="table table-hover" id="categoriesTable">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Name</th>
                        <th>Description</th>
                  
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($categories as $index => $category)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>
                            <strong>{{ $category->name }}</strong>
                        </td>
                        <td>
                            <span class="text-muted">{{ $category->description ? Str::limit($category->description, 50) : '-' }}</span>
                        </td>
                      
                        <td>{{ $category->created_at->format('d M Y') }}</td>
                        <td>
                            <div class="dropdown">
                                <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                    <i class="ri-more-2-line"></i>
                                </button>
                                <div class="dropdown-menu">
                                    <a class="dropdown-item" href="{{ route('categories.edit', $category->id) }}">
                                        <i class="ri-pencil-line me-1"></i> Edit
                                    </a>
                                    @if(auth()->user()->role === 'superadmin')
                                    <form action="{{ route('categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this category?');">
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
    $('#categoriesTable').DataTable({
        responsive: true
    });
});
</script>
@endsection
