@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row g-5">
        <!-- Bagian Galeri Gambar -->
        <div class="col-md-7">
            <div class="row g-2">
                <!-- Gambar Utama -->
                <div class="col-12 mb-2">
                    <div class="border border-dark p-1 shadow-sm">
                        <img src="{{ asset('storage/' . $product->image) }}" id="mainView" class="img-fluid w-100 rounded-0" alt="{{ $product->name }}">
                    </div>
                </div>
                
                <!-- Galeri Foto (Jika ada banyak foto) -->
                @if($product->images->count() > 0)
                    @foreach($product->images as $img)
                    <div class="col-3">
                        <div class="border border-dark p-1 cursor-pointer thumb-box">
                            <img src="{{ asset('storage/' . $img->image) }}" class="img-fluid w-100 shadow-sm" 
                                 onclick="document.getElementById('mainView').src=this.src" style="cursor: pointer;">
                        </div>
                    </div>
                    @endforeach
                @endif
            </div>
        </div>

        <!-- Bagian Info Produk -->
        <div class="col-md-5">
            <div class="sticky-top" style="top: 100px;">
                <nav aria-label="breadcrumb" class="mb-4">
                    <ol class="breadcrumb small text-uppercase fw-bold mb-0">
                        <li class="breadcrumb-item"><a href="/" class="text-dark text-decoration-none">Archive</a></li>
                        <li class="breadcrumb-item active">{{ $product->category->name }}</li>
                    </ol>
                </nav>

                <h1 class="fw-black text-uppercase mb-2" style="font-size: 2.8rem; letter-spacing: -2px; line-height: 1;">
                    {{ $product->name }}
                </h1>
                
                <h3 class="fw-bold mb-4">
                    IDR {{ number_format($product->price, 0, ',', '.') }}
                </h3>

                <hr class="border-2 border-dark opacity-100">

                <div class="my-4">
                    <h6 class="fw-black text-uppercase small mb-2 text-muted">Description</h6>
                    <p class="small leading-relaxed">
                        {{ $product->description ?? 'No specific description provided for this archive item.' }}
                    </p>
                </div>

                <!-- Bagian Warna -->
                <div class="my-4">
                    <h6 class="fw-black text-uppercase small mb-3 text-muted">Available Colors</h6>
                    <div class="d-flex gap-2">
                        @php $colors = is_array($product->colors) ? $product->colors : explode(',', $product->colors); @endphp
                        @foreach($colors as $color)
                            <span class="badge border border-dark text-dark rounded-0 px-3 py-2 fw-bold text-uppercase" style="font-size: 10px;">
                                {{ trim($color) }}
                            </span>
                        @endforeach
                    </div>
                </div>

                <div class="my-4">
                    <h6 class="fw-black text-uppercase small mb-3">
                        Status: <span class="badge {{ $product->stock > 0 ? 'bg-dark' : 'bg-danger' }} rounded-0">{{ $product->stock > 0 ? 'IN STOCK' : 'OUT OF STOCK' }}</span>
                    </h6>
                </div>

                <!-- Form Add to Cart -->
                <form action="{{ route('cart.add') }}" method="POST" class="mt-5">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <div class="row g-2">
                        <div class="col-3">
                            <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" 
                                   class="form-control border-2 border-dark rounded-0 h-100 fw-black text-center shadow-none">
                        </div>
                        <div class="col-9">
                            <button type="submit" class="btn btn-dark rounded-0 w-100 fw-black text-uppercase py-3 shadow-none hover-invert" 
                                    {{ $product->stock <= 0 ? 'disabled' : '' }}>
                                {{ $product->stock > 0 ? 'Add to Archive' : 'Sold Out' }}
                            </button>
                        </div>
                    </div>
                </form>

                <div class="mt-5 pt-3 border-top border-dark small text-muted italic">
                    <i class="fas fa-info-circle me-1"></i> Authentic curated goods. Limited stock available.
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .fw-black { font-weight: 900; }
    .cursor-pointer { cursor: pointer; }
    .thumb-box:hover { background: #eee; transition: 0.2s; }
    .hover-invert:hover { background: #333; color: #fff; }
    .breadcrumb-item + .breadcrumb-item::before { content: "/"; color: #000; }
</style>
@endsection