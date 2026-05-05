@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <h2 class="fw-bold mb-4">Dashboard</h2>
        </div>
    </div>
    <div class="row g-3">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3">
                <div class="d-flex align-items-center">
                    <div class="bg-primary text-white p-3 rounded-3 me-3">
                        <i class="fas fa-box fa-2x"></i>
                    </div>
                    <div>
                        <p class="text-muted mb-0">Total Produk</p>
                        <h4 class="fw-bold mb-0">{{ \App\Models\Product::count() }}</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3">
                <div class="d-flex align-items-center">
                    <div class="bg-success text-white p-3 rounded-3 me-3">
                        <i class="fas fa-list fa-2x"></i>
                    </div>
                    <div>
                        <p class="text-muted mb-0">Total Kategori</p>
                        <h4 class="fw-bold mb-0">{{ \App\Models\Category::count() }}</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection