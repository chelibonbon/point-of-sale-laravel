@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Trash (Deleted Products)</h5>
        <a href="{{ route('products.index') }}" class="btn btn-secondary">
            <i class="ri-arrow-go-back-line"></i> Back to List
        </a>
    </div>
    <div class="table-responsive text-nowrap p-4">
        <table class="table table-hover" id="trashTable">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Deleted At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                <tr>
                    <td>
                        @if($product->image)
                            <img src="{{ asset($product->image) }}" alt="img" width="50" class="rounded">
                        @else
                            <span class="badge bg-label-secondary">No Image</span>
                        @endif
                    </td>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->deleted_at->format('d M Y H:i') }}</td>
                    <td>
                        <div class="d-flex gap-2">
                            <form action="{{ route('products.restore', $product->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-success">
                                    <i class="ri-refresh-line"></i> Restore
                                </button>
                            </form>
                            <form action="{{ route('products.force-delete', $product->id) }}" method="POST" onsubmit="return confirm('Permanently delete this product? This cannot be undone.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="ri-delete-bin-2-line"></i> Force Delete
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        $('#trashTable').DataTable();
    });
</script>
@endsection
