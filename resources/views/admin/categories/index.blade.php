@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-black text-uppercase m-0">Categories</h2>
        
        <form action="{{ route('admin.categories.store') }}" method="POST" class="d-flex gap-2">
            @csrf
            <input type="text" name="name" class="form-control rounded-0 border-dark" placeholder="New Category (e.g. HOODIE)" required>
            <button type="submit" class="btn btn-dark rounded-0 fw-bold">ADD</button>
        </form>
    </div>

    <div class="row">
        @forelse($categories as $cat)
        <div class="col-md-3 mb-3">
            <div class="card rounded-0 border-dark shadow-sm">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <span class="fw-bold text-uppercase small">{{ $cat->name }}</span>
                    <form action="{{ route('admin.categories.destroy', $cat->id) }}" method="POST">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm text-danger border-0 p-0" onclick="return confirm('Delete category?')">
                            <i class="fas fa-times"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12"><p class="text-muted">No categories yet.</p></div>
        @endforelse
    </div>
</div>
@endsection