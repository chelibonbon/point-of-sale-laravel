@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="ri-edit-line me-2"></i>Edit Category
        </h5>
    </div>
    <div class="card-body">
        <form action="{{ route('categories.update', $category->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label" for="name">
                        <i class="ri-text"></i> Category Name
                    </label>
                    <input type="text" 
                           class="form-control" 
                           id="name" 
                           name="name" 
                           value="{{ old('name', $category->name) }}" 
                           required 
                           placeholder="Enter category name" />
                    @error('name')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-12 mb-3">
                    <label class="form-label" for="description">
                        <i class="ri-file-text-line"></i> Description
                    </label>
                    <textarea class="form-control" 
                              id="description" 
                              name="description" 
                              rows="4" 
                              placeholder="Enter category description (optional)">{{ old('description', $category->description) }}</textarea>
                    @error('description')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="ri-save-line"></i> Update Category
                </button>
                <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary">
                    <i class="ri-arrow-left-line"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
