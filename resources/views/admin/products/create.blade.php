@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <h2 class="fw-black text-uppercase mb-4">Add Archive Piece</h2>
    
    @if ($errors->any())
        <div class="alert alert-danger rounded-0 border-dark">
            <ul class="mb-0 small fw-bold">
                @foreach ($errors->all() as $error)
                    <li>{{ strtoupper($error) }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-0">
        <div class="card-body p-4">
            <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="small fw-bold text-uppercase">Product Name</label>
                        <input type="text" name="name" class="form-control rounded-0 border-dark" placeholder="e.g. YOMONO UTILITY JACKET" value="{{ old('name') }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="small fw-bold text-uppercase">Category</label>
                        <select name="category_id" class="form-control rounded-0 border-dark" required>
                            <option value="" disabled selected>SELECT CATEGORY</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                    {{ strtoupper($cat->name) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="small fw-bold text-uppercase">Price (IDR)</label>
                        <input type="number" name="price" class="form-control rounded-0 border-dark" placeholder="0" value="{{ old('price') }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="small fw-bold text-uppercase">Total Stock</label>
                        <input type="number" name="stock" class="form-control rounded-0 border-dark" placeholder="0" value="{{ old('stock') }}" required>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="small fw-bold text-uppercase">Available Colors</label>
                        <input type="text" name="colors" class="form-control rounded-0 border-dark" placeholder="e.g. Bone, Blue, Stripe, Black" value="{{ old('colors') }}" required>
                        <div class="form-text small italic text-muted">Separate colors with a comma (,). Admin can add more colors later.</div>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="small fw-bold text-uppercase">Product Images (Gallery)</label>
                        <input type="file" name="images[]" class="form-control rounded-0 border-dark" multiple required>
                        <div class="form-text small italic text-muted">You can select multiple images. The first image will be used as the main thumbnail.</div>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="small fw-bold text-uppercase">Description</label>
                        <textarea name="description" rows="4" class="form-control rounded-0 border-dark" placeholder="Describe the archive piece...">{{ old('description') }}</textarea>
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-dark rounded-0 px-5 fw-black">SAVE TO ARCHIVE</button>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-outline-dark rounded-0 px-4 ms-2 small fw-bold">CANCEL</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection