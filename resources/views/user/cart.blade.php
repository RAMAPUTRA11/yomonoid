<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Archive Cart — YOMONOID</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;700;900&display=swap');
        
        body { 
            font-family: 'Inter', sans-serif; 
            background: #fff; 
            color: #000; 
        }
        .fw-black { font-weight: 900; }
        
        /* Navbar Minimalis */
        .navbar { border-bottom: 2px solid #000; padding: 20px 0; }
        .navbar-brand { font-size: 1.5rem; letter-spacing: -1px; }

        /* Tabel Produk */
        .cart-img { width: 90px; height: 110px; object-fit: cover; border: 1px solid #eee; }
        .table thead { border-bottom: 2px solid #000; }
        .table td { padding: 25px 0; border-bottom: 1px solid #eee; }

        /* Summary Box */
        .summary-box { 
            border: 2px solid #000; 
            padding: 30px; 
            position: sticky; 
            top: 100px; 
        }
        .btn-checkout { 
            background: #000; 
            color: #fff; 
            border-radius: 0; 
            padding: 15px; 
            font-weight: 900; 
            text-transform: uppercase; 
            width: 100%;
            transition: 0.3s;
            border: 1px solid #000;
            display: block;
            text-align: center;
            text-decoration: none;
        }
        .btn-checkout:hover { background: #fff; color: #000; }
        .btn-checkout.disabled { background: #ccc; border-color: #ccc; pointer-events: none; }
        
        .empty-state { padding: 100px 0; }
    </style>
</head>
<body>

<nav class="navbar navbar-light bg-white mb-5">
    <div class="container d-flex justify-content-between align-items-center">
        <a class="navbar-brand fw-black text-uppercase text-decoration-none text-dark" href="/">YOMONOID</a>
        <a href="{{ route('dashboard') }}" class="text-dark text-decoration-none small fw-bold text-uppercase">Back to Archive</a>
    </div>
</nav>

<div class="container mb-5">
    <div class="d-flex justify-content-between align-items-end mb-4">
        <h2 class="fw-black text-uppercase m-0">Your Archive Cart</h2>
        <span class="text-muted small fw-bold text-uppercase">{{ $cartItems->count() }} Items</span>
    </div>

    @if(session('success'))
        <div class="alert alert-dark rounded-0 small fw-bold mb-4">
            {{ strtoupper(session('success')) }}
        </div>
    @endif

    <div class="row g-5">
        <div class="col-md-8">
            @if($cartItems->isEmpty())
                <div class="empty-state text-center border">
                    <p class="text-muted text-uppercase small fw-bold mb-4">Your archive is currently empty</p>
                    <a href="{{ route('dashboard') }}" class="btn btn-outline-dark rounded-0 px-4 py-2 small fw-black">START SHOPPING</a>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead class="small text-uppercase fw-black">
                            <tr>
                                <th>Product Details</th>
                                <th>Price</th>
                                <th class="text-center">Qty</th>
                                <th>Subtotal</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($cartItems as $item)
                            <tr>
                                <td>
                                    <div class="d-flex">
                                        <img src="{{ asset('storage/' . $item->product->image) }}" class="cart-img me-3">
                                        <div class="d-flex flex-column justify-content-center">
                                            <h6 class="fw-black text-uppercase mb-1 small">{{ $item->product->name }}</h6>
                                            <p class="mb-0 small text-muted text-uppercase" style="font-size: 10px;">
                                                Color: <span class="text-dark fw-bold">{{ $item->color ?? 'Standard' }}</span>
                                            </p>
                                        </div>
                                    </div>
                                </td>
                                <td class="small">IDR {{ number_format($item->product->price, 0, ',', '.') }}</td>
                                <td class="text-center small">{{ $item->quantity }}</td>
                                <td class="small fw-bold">
                                    IDR {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}
                                </td>
                                <td class="text-end">
                                    <form action="{{ route('cart.destroy', $item->id) }}" method="POST">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm text-danger border-0">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <div class="col-md-4">
            <div class="summary-box shadow-sm">
                <h5 class="fw-black text-uppercase mb-4">Summary</h5>
                
                <div class="d-flex justify-content-between mb-2 small text-uppercase">
                    <span class="text-muted">Subtotal</span>
                    <span class="fw-bold">IDR {{ number_format($subtotal, 0, ',', '.') }}</span>
                </div>
                
                <div class="d-flex justify-content-between mb-4 small text-uppercase">
                    <span class="text-muted">Est. Shipping</span>
                    <span class="fw-bold {{ $shipping == 0 ? 'text-success' : '' }}">
                        {{ $shipping == 0 ? 'FREE' : 'IDR ' . number_format($shipping, 0, ',', '.') }}
                    </span>
                </div>
                
                <hr class="border-dark opacity-100">
                
                <div class="d-flex justify-content-between mb-5">
                    <span class="fw-black text-uppercase">Total</span>
                    <span class="fw-black h5 mb-0">IDR {{ number_format($total, 0, ',', '.') }}</span>
                </div>

                <a href="{{ route('checkout.index') }}" class="btn btn-checkout {{ $cartItems->isEmpty() ? 'disabled' : '' }}">
                    Proceed to Checkout
                </a>
                
                <p class="text-center small text-muted italic mt-3" style="font-size: 10px;">
                    Free shipping on archive orders over IDR 1.000.000
                </p>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>