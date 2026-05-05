<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - YomonoID</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body { 
            background-color: #f8f9fa; 
            font-family: 'Inter', sans-serif; 
            overflow-x: hidden;
        }
        
        /* Sidebar Styling */
        .sidebar { 
            height: 100vh; 
            width: 250px; 
            position: fixed; 
            top: 0;
            left: 0;
            background: #000; 
            color: #fff; 
            padding-top: 30px; 
            z-index: 1000;
            transition: all 0.3s;
        }
        
        .sidebar .nav-link { 
            color: #aaa; 
            font-weight: 600; 
            padding: 15px 25px; 
            text-transform: uppercase; 
            font-size: 0.75rem; 
            letter-spacing: 1.5px; 
            display: flex;
            align-items: center;
            transition: 0.2s;
        }
        
        .sidebar .nav-link:hover { 
            color: #fff; 
            background: #111; 
        }
        
        .sidebar .nav-link.active { 
            color: #fff; 
            background: #222; 
            border-left: 4px solid #fff;
        }

        .sidebar .nav-link i {
            width: 25px;
            font-size: 1rem;
        }
        
        /* Main Content Styling */
        .main-content { 
            margin-left: 250px; 
            padding: 40px; 
            min-height: 100vh;
        }
        
        /* Branding */
        .fw-black { font-weight: 900 !important; }
        .text-secondary { color: #6c757d !important; }

        /* Card Customization */
        .card { 
            border: 2px solid #000; 
            border-radius: 0; 
            box-shadow: 8px 8px 0px rgba(0,0,0,0.1); 
        }

        /* Utility */
        .btn-danger {
            background: #dc3545;
            border: none;
            border-radius: 0;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.7rem;
            letter-spacing: 1px;
        }

        @media (max-width: 768px) {
            .sidebar { width: 70px; }
            .sidebar span, .sidebar .px-4 h5 { display: none; }
            .main-content { margin-left: 70px; }
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="px-4 mb-5">
            <h5 class="fw-black text-white text-uppercase">
                YOMONO<span class="text-secondary">ADMIN</span>
            </h5>
        </div>
        
        <nav class="nav flex-column">
            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                <i class="fas fa-chart-line me-2"></i> <span>Dashboard</span>
            </a>
            
            <a class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}" href="{{ route('admin.products.index') }}">
                <i class="fas fa-box me-2"></i> <span>Products</span>
            </a>
            
            <a class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}">
                <i class="fas fa-list me-2"></i> <span>Categories</span>
            </a>

            <a class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}" href="{{ route('admin.orders.index') }}">
                <i class="fas fa-shopping-bag me-2"></i> <span>Orders</span>
            </a>
            
            <div class="mt-5 px-4 pt-4 border-top border-secondary">
                <a href="{{ route('home') }}" class="btn btn-outline-light btn-sm w-100 mb-3 rounded-0 fw-bold" target="_blank">
                    <i class="fas fa-external-link-alt me-1"></i> VIEW SITE
                </a>
                
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm w-100 fw-bold">
                        <i class="fas fa-sign-out-alt me-1"></i> LOGOUT
                    </button>
                </form>
            </div>
        </nav>
    </div>

    <div class="main-content">
        @if(session('success'))
            <div class="alert alert-dark alert-dismissible fade show mb-4 border-2 border-dark rounded-0 shadow-sm" role="alert">
                <strong class="text-uppercase small">Success:</strong> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>