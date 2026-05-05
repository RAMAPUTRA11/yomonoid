<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Catalog - YOMONOID</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;700;800;900&display=swap');
        body { font-family: 'Inter', sans-serif; background: #fff; color: #000; overflow-x: hidden; }
        
        /* Header */
        .navbar { border-bottom: 1px solid #eee; padding: 15px 0; }
        .lang-selector { display: flex; align-items: center; gap: 8px; font-weight: 800; font-size: 12px; }

        /* Layout Container */
        .main-wrapper { display: flex; min-height: 80vh; }
        
        /* Sidebar Filter */
        .sidebar { width: 250px; border-right: 1px solid #eee; padding: 30px; flex-shrink: 0; }
        .filter-group { margin-bottom: 30px; border-top: 1px solid #eee; padding-top: 15px; }
        .filter-title { font-weight: 800; font-size: 11px; text-transform: uppercase; margin-bottom: 15px; display: block; }
        .filter-list { list-style: none; padding: 0; font-size: 13px; }
        .filter-list li { margin-bottom: 10px; display: flex; align-items: center; gap: 10px; }

        /* Product Grid */
        .content-area { flex-grow: 1; padding: 40px; }
        .product-card { text-decoration: none; color: #000; text-align: center; margin-bottom: 40px; display: block; }
        /* Ganti bagian ini di style lu */
        .product-card img { 
            width: 80%; /* Kecilin dari 100% ke 80% biar gak menuhin kotak */
            aspect-ratio: 1 / 1; 
            object-fit: contain; /* Pake contain biar gambar gak kepotong */
            background: #f9f9f9; 
            transition: 0.3s;
            margin: 0 auto;
            display: block;
}
        .product-card:hover img { background: #f0f0f0; }
        .product-name { font-weight: 700; font-size: 12px; text-transform: uppercase; margin-top: 15px; }
        .product-price { font-size: 12px; color: #444; margin-top: 5px; }
        .sold-out { background: #000; color: #fff; font-size: 9px; padding: 3px 10px; font-weight: 900; display: inline-block; margin-top: 10px; }

        /* Footer Mewah */
        footer { border-top: 1px solid #eee; padding: 60px 0 30px; background: #fff; }
        .footer-label { font-weight: 800; font-size: 10px; letter-spacing: 2px; text-transform: uppercase; margin-bottom: 20px; color: #000; }
        .social-links a { color: #000; text-decoration: none; transition: 0.3s; }
        .social-links a:hover { opacity: 0.6; }
        .payment-logos, .shipment-logos { display: flex; justify-content: center; align-items: center; gap: 25px; flex-wrap: wrap; }
        .payment-logos span, .shipment-logos span { font-weight: 900; font-size: 14px; letter-spacing: 1px; }
        .grayscale { filter: grayscale(100%); opacity: 0.8; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top bg-white">
    <div class="container-fluid px-5">
        <a class="navbar-brand fw-black fs-4" href="/">YOMONOID</a>
        <div class="ms-auto d-flex align-items-center gap-4">
            <div class="lang-selector">
                <img src="https://upload.wikimedia.org/wikipedia/commons/9/9f/Flag_of_Indonesia.svg" width="20">
                <span>IDR</span>
            </div>
            <a href="{{ route('cart.index') }}" class="text-dark text-decoration-none fw-bold small">CART</a>
            <a href="{{ route('login') }}" class="text-dark"><i class="fa-regular fa-user fs-5"></i></a>
        </div>
    </div>
</nav>

<div class="main-wrapper">
    <aside class="sidebar d-none d-md-block">
        <div class="filter-group">
            <span class="filter-title">Product Type</span>
            <ul class="filter-list">
                <li><input type="radio" name="t" checked> All Products</li>
                <li><input type="radio" name="t"> Featured Products</li>
            </ul>
        </div>
        <div class="filter-group">
            <span class="filter-title">Availability</span>
            <ul class="filter-list">
                <li><input type="radio" name="s" checked> All</li>
                <li><input type="radio" name="s"> In Stock</li>
            </ul>
        </div>
    </aside>

    <main class="content-area">
        <div class="row g-4">
            @foreach($products as $product)
            <div class="col-6 col-lg-4">
                <a href="{{ route('product.show', $product->slug) }}" class="product-card">
                    {{-- FIX PATH GAMBAR: Langsung ke gallery --}}
                    <img src="{{ asset('storage/products/gallery/' . $product->image) }}" alt="">
                    <div class="product-name">{{ $product->name }}</div>
                    <div class="product-price">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                    @if($product->stock <= 0)
                        <div class="sold-out">SOLD OUT</div>
                    @endif
                </a>
            </div>
            @endforeach
        </div>
    </main>
</div>

<footer>
    <div class="container text-center">
        <div class="mb-5">
            <div class="footer-label">IKUTI KAMI</div>
            <div class="social-links d-flex justify-content-center gap-4">
                <a href="https://www.tiktok.com/@yomono.official" target="_blank"><i class="fa-brands fa-tiktok fs-4"></i></a>
                <a href="https://shopee.co.id/yomonoid" target="_blank"><i class="fa-solid fa-bag-shopping fs-4"></i></a>
                <a href="https://www.instagram.com/yomonoid" target="_blank"><i class="fa-brands fa-instagram fs-4"></i></a>
            </div>
        </div>

        <div class="mb-5">
            <div class="footer-label">PAYMENT METHOD</div>
            <div class="payment-logos grayscale">
                <span>QRIS</span><span>BCA</span><span>BNI</span><span>MANDIRI</span><span>BRI</span>
                <i class="fa-brands fa-cc-visa fs-3"></i>
                <i class="fa-brands fa-cc-mastercard fs-3"></i>
            </div>
        </div>

        <div class="mb-5">
            <div class="footer-label">SHIPMENT METHOD</div>
            <div class="shipment-logos">
                <span style="font-style: italic;">JNE</span>
                <span style="font-style: italic;">J&T EXPRESS</span>
            </div>
        </div>

        <p class="mt-5 pt-4 border-top" style="font-size: 10px; color: #999;">
            &copy; 2026 YOMONOID OFFICIAL ARCHIVE. ALL RIGHTS RESERVED.
        </p>
    </div>
</footer>

</body>
</html>