<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>YomonoID</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;700;900&display=swap');
        body { font-family: 'Inter', sans-serif; }
        .navbar { border-bottom: 1px solid #eee; padding: 15px 0; background: #fff !important; }
        .nav-link { font-size: 12px; font-weight: 700; text-transform: uppercase; color: #000 !important; }
        
        /* TOMBOL SHOP NOW SESUAI GAMBAR */
        .hero-section {
            height: 90vh;
            background: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url('https://images.unsplash.com/photo-1550684848-fac1c5b4e853?q=80&w=2070') center/cover;
            display: flex; align-items: center; justify-content: center;
        }
        .hero-btn {
            background: transparent; color: #fff; padding: 12px 35px; 
            font-weight: 900; border: 2px solid #fff; border-radius: 50px;
            text-decoration: none; text-transform: uppercase; transition: 0.3s;
        }
        .hero-btn:hover { background: #fff; color: #000; }

        /* HEADER BENDERA IDR */
        .lang-selector { display: flex; align-items: center; gap: 8px; font-weight: 800; font-size: 13px; cursor: pointer; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand fw-black fs-3" href="/">YOMONOID</a>
        
        <div class="navbar-nav ms-auto align-items-center gap-4">
            <div class="lang-selector">
                <img src="https://upload.wikimedia.org/wikipedia/commons/9/9f/Flag_of_Indonesia.svg" width="22" style="border: 1px solid #ddd">
                <span>IDR</span>
            </div>
            
            <a href="{{ route('cart.index') }}" class="nav-link">CART</a>
            
            @auth
                <a href="{{ route('dashboard') }}" class="nav-link"><i class="fa-solid fa-user-circle fs-4"></i></a>
            @else
                <a href="{{ route('login') }}" class="nav-link"><i class="fa-regular fa-user fs-5"></i></a>
            @endauth
        </div>
    </div>
</nav>

<section class="hero-section">
    <a href="{{ route('product.index') }}" class="hero-btn">Shop Now</a>
</section>

@if(isset($products) && $products->count() > 0)
<div class="container py-5" id="catalog">
    <div class="row g-4">
        @foreach($products as $product)
        <div class="col-6 col-md-4 col-lg-3">
            <div class="product-card text-center">
                <a href="{{ route('product.show', $product->slug) }}" class="text-decoration-none text-dark">
                    <img src="{{ asset('storage/' . $product->image) }}" class="img-fluid mb-2">
                    <div class="fw-bold text-uppercase" style="font-size: 12px;">{{ $product->name }}</div>
                    <div class="text-muted" style="font-size: 12px;">IDR {{ number_format($product->price, 0, ',', '.') }}</div>
                </a>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endif

</body>
</html>