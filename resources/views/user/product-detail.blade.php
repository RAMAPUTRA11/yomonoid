<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->name }} - YOMONOID</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
        
        body { font-family: 'Inter', sans-serif; background: #fff; color: #000; margin: 0; }
        
        /* Navbar Minimalist */
        .navbar { border-bottom: 1px solid #eee; padding: 15px 0; background: #fff; position: sticky; top: 0; z-index: 1000; }
        .navbar-brand { font-weight: 800; letter-spacing: -1px; text-transform: uppercase; }
        .nav-link-custom { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: #000; text-decoration: none; }

        /* Product Layout */
        .product-wrapper { display: flex; flex-wrap: wrap; min-height: 100vh; }
        
        /* Left: Media Gallery */
        .gallery-side { width: 65%; padding: 40px; }
        .main-image { width: 100%; background: #f9f9f9; padding: 20px; margin-bottom: 20px; }
        .main-image img { width: 100%; height: auto; mix-blend-mode: multiply; }
        .thumbnail-stack { display: flex; flex-direction: column; gap: 20px; }
        .thumb-item { width: 100%; background: #f9f9f9; padding: 15px; }
        .thumb-item img { width: 100%; height: auto; }

        /* Right: Product Info (Sticky) */
        .info-side { width: 35%; padding: 40px; border-left: 1px solid #eee; position: sticky; top: 80px; height: calc(100vh - 80px); overflow-y: auto; }
        .brand-name { font-size: 11px; font-weight: 700; color: #888; text-transform: uppercase; letter-spacing: 1.5px; }
        .product-name { font-size: 28px; font-weight: 800; margin: 10px 0; text-transform: uppercase; }
        .price-tag { font-size: 18px; font-weight: 600; margin-bottom: 30px; }
        
        /* Variants */
        .section-label { font-size: 11px; font-weight: 700; text-transform: uppercase; margin-bottom: 15px; display: block; border-top: 1px solid #eee; padding-top: 20px; }
        .color-chips { display: flex; gap: 10px; margin-bottom: 30px; }
        .color-circle { width: 25px; height: 25px; border-radius: 50%; border: 1px solid #ddd; cursor: pointer; }
        .size-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; margin-bottom: 30px; }
        .size-box { border: 1px solid #ddd; padding: 10px; text-align: center; font-size: 12px; font-weight: 700; cursor: pointer; transition: 0.2s; }
        .size-box:hover, .size-box.active { background: #000; color: #fff; border-color: #000; }

        /* Action */
        .btn-archive { background: #000; color: #fff; border: none; padding: 18px; width: 100%; font-weight: 800; text-transform: uppercase; letter-spacing: 1.5px; margin-top: 10px; }
        
        /* Accordion */
        .accordion-item-custom { border-bottom: 1px solid #eee; padding: 20px 0; }
        .accordion-header-custom { display: flex; justify-content: space-between; align-items: center; cursor: pointer; font-size: 12px; font-weight: 700; text-transform: uppercase; }

        /* Size Chart Table */
        .size-table { width: 100%; font-size: 11px; margin-top: 20px; border-collapse: collapse; }
        .size-table th { background: #000; color: #fff; padding: 10px; text-align: left; }
        .size-table td { padding: 10px; border-bottom: 1px solid #eee; }

        @media (max-width: 992px) {
            .gallery-side, .info-side { width: 100%; border: none; height: auto; position: relative; }
        }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="container-fluid px-5">
        <a class="navbar-brand text-dark" href="/">YOMONOID</a>
        <div class="d-none d-md-flex gap-4">
            <a href="#" class="nav-link-custom">CATALOG</a>
            <a href="#" class="nav-link-custom">COMMUNITY</a>
            <a href="#" class="nav-link-custom">ARCHIVE</a>
        </div>
        <div class="d-flex gap-4 align-items-center">
            <span class="nav-link-custom">IDR <i class="fa-solid fa-chevron-down"></i></span>
            <a href="{{ route('cart.index') }}" class="text-dark"><i class="fa-solid fa-bag-shopping"></i></a>
        </div>
    </div>
</nav>

<div class="product-wrapper">
    <div class="gallery-side">
        <div class="main-image">
            <img src="{{ asset('storage/products/gallery/' . $product->image) }}" alt="">
        </div>
        <div class="thumbnail-stack">
            {{-- Loop gallery images here --}}
            <div class="thumb-item"><img src="{{ asset('storage/products/gallery/' . $product->image) }}"></div>
        </div>
    </div>

    <div class="info-side">
        <div class="brand-name">Collection: Archive</div>
        <h1 class="product-name">{{ $product->name }}</h1>
        <div class="price-tag">IDR {{ number_format($product->price, 0, ',', '.') }}</div>

        <span class="section-label">Color</span>
        <div class="color-chips">
            <div class="color-circle" style="background: #000;"></div>
            <div class="color-circle" style="background: #ff0000;"></div>
            <div class="color-circle" style="background: #008000;"></div>
        </div>

        <span class="section-label">Size</span>
        <div class="size-grid">
            <div class="size-box">S</div>
            <div class="size-box active">M</div>
            <div class="size-box">L</div>
            <div class="size-box">XL</div>
        </div>

        <button class="btn-archive">ADD TO BAG</button>

        <div class="accordion-item-custom">
            <div class="accordion-header-custom">Information <i class="fa-solid fa-plus"></i></div>
        </div>
        <div class="accordion-item-custom">
            <div class="accordion-header-custom">Care Guide <i class="fa-solid fa-plus"></i></div>
        </div>

        <span class="section-label">Measurements (CM)</span>
        <table class="size-table">
            <thead>
                <tr><th>Size</th><th>Chest</th><th>Length</th></tr>
            </thead>
            <tbody>
                <tr><td>S</td><td>52</td><td>68</td></tr>
                <tr><td>M</td><td>55</td><td>71</td></tr>
                <tr><td>L</td><td>58</td><td>74</td></tr>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>

