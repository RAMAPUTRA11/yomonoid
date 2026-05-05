@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">
    <div class="row">
        <div class="col-md-2 border-end border-dark min-vh-100 pt-2">
            <div class="sticky-top" style="top: 100px;">
                <h6 class="fw-black text-uppercase small mb-4 opacity-50">Menu</h6>
                <ul class="list-unstyled">
                    <li class="mb-3">
                        <a href="{{ route('dashboard') }}" class="text-dark text-decoration-none fw-black small text-uppercase">
                            <i class="fa-solid fa-square me-2"></i> All Archive
                        </a>
                    </li>
                    <li class="mb-3">
                        <a href="{{ route('cart.index') }}" class="text-secondary text-decoration-none small text-uppercase fw-bold hover-dark">
                            <i class="fa-solid fa-bag-shopping me-2"></i> My Cart
                        </a>
                    </li>
                    <li class="mb-3">
                        <a href="{{ route('profile.edit') }}" class="text-secondary text-decoration-none small text-uppercase fw-bold hover-dark">
                            <i class="fa-solid fa-user me-2"></i> Settings
                        </a>
                    </li>
                    <li class="mt-5">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-link p-0 text-danger text-decoration-none small fw-black text-uppercase">
                                Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>

        <div class="col-md-10 ps-md-5">
            <div class="d-flex justify-content-between align-items-center mb-5">
                <h4 class="fw-black text-uppercase m-0" style="letter-spacing: -1px;">User Archive</h4>
                {{-- Bagian Items ini yang tadi bikin error karena $products kosong --}}
                <span class="small text-muted text-uppercase fw-bold">Items: {{ $products->count() }}</span>
            </div>

            <div class="row g-4">
                @forelse($products as $product)
                <div class="col-6 col-md-4 col-lg-3">
                    <a href="{{ route('product.detail', $product->slug) }}" class="text-decoration-none text-dark group">
                        <div class="card border-0 rounded-0 bg-transparent">
                            <div class="position-relative overflow-hidden border" style="background: #f9f9f9;">
                                {{-- PERBAIKAN: Path gambar disesuaikan dengan folder storage lu --}}
                                @if($product->image)
                                    <img src="{{ asset('storage/products/' . $product->image) }}" 
                                         class="card-img-top rounded-0 img-hover-zoom" 
                                         alt="{{ $product->name }}"
                                         style="mix-blend-mode: multiply;">
                                @else
                                    <div class="py-5 text-center small text-muted">NO IMAGE</div>
                                @endif

                                @if($product->stock <= 0)
                                    <div class="position-absolute top-0 end-0 bg-danger text-white small px-2 py-1 fw-bold">SOLD</div>
                                @endif
                            </div>
                            <div class="card-body px-0 pt-3">
                                <p class="text-muted small text-uppercase mb-1" style="font-size: 10px;">
                                    {{ $product->category->name ?? 'Collection' }}
                                </p>
                                <h6 class="fw-black text-uppercase mb-1 small" style="letter-spacing: 0.5px;">{{ $product->name }}</h6>
                                <p class="small fw-bold mb-0">IDR {{ number_format($product->price, 0, ',', '.') }}</p>
                            </div>
                        </div>
                    </a>
                </div>
                @empty
                <div class="col-12 text-center py-5 border">
                    <p class="text-muted text-uppercase small">No products found in archive.</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<style>
    .img-hover-zoom { transition: transform .5s ease; }
    .group:hover .img-hover-zoom { transform: scale(1.05); }
    .hover-dark:hover { color: #000 !important; }
    .fw-black { font-weight: 900; }
    /* Memastikan gambar produk punya tinggi yang konsisten */
    .card-img-top { height: 350px; object-fit: contain; padding: 20px; }
</style>
@endsection