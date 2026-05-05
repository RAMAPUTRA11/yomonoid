@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h2 class="fw-black text-uppercase m-0">Dashboard Overview</h2>
            <p class="text-secondary small text-uppercase">Welcome back, {{ auth()->user()->name }}</p>
        </div>
        <div>
            <span class="badge bg-dark rounded-0 px-3 py-2 text-uppercase">
                {{ now()->format('D, d M Y') }}
            </span>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card shadow-sm border-0 rounded-0 p-4">
                <div class="d-flex align-items-center">
                    <div class="bg-light p-3 me-3">
                        <i class="fas fa-box fa-2x"></i>
                    </div>
                    <div>
                        <h6 class="text-secondary small text-uppercase fw-bold m-0">Total Products</h6>
                        <h2 class="fw-black m-0">{{ \App\Models\Product::count() }}</h2>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card shadow-sm border-0 rounded-0 p-4">
                <div class="d-flex align-items-center">
                    <div class="bg-light p-3 me-3">
                        <i class="fas fa-list fa-2x"></i>
                    </div>
                    <div>
                        <h6 class="text-secondary small text-uppercase fw-bold m-0">Categories</h6>
                        <h2 class="fw-black m-0">{{ \App\Models\Category::count() }}</h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0 rounded-0 p-4 bg-dark text-white">
                <div class="d-flex align-items-center">
                    <div class="bg-secondary p-3 me-3">
                        <i class="fas fa-users fa-2x"></i>
                    </div>
                    <div>
                        <h6 class="text-secondary-light small text-uppercase fw-bold m-0" style="color: #aaa;">Registered Users</h6>
                        <h2 class="fw-black m-0">{{ \App\Models\User::count() }}</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card shadow-sm border-0 rounded-0">
                <div class="card-header bg-white border-bottom-0 pt-4 px-4">
                    <h6 class="fw-black text-uppercase">Recent Activities</h6>
                </div>
                <div class="card-body px-4 pb-4">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr class="small text-uppercase fw-bold">
                                    <th>Action</th>
                                    <th>User</th>
                                    <th>Status</th>
                                    <th>Time</th>
                                </tr>
                            </thead>
                            <tbody class="small">
                                <tr>
                                    <td>System Login</td>
                                    <td>{{ auth()->user()->email }}</td>
                                    <td><span class="badge bg-success rounded-0">SUCCESS</span></td>
                                    <td>Just now</td>
                                </tr>
                                </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0 rounded-0">
                <div class="card-header bg-white border-bottom-0 pt-4 px-4">
                    <h6 class="fw-black text-uppercase">Shortcut</h6>
                </div>
                <div class="card-body px-4 pb-4">
                    <a href="{{ route('admin.products.create') }}" class="btn btn-dark w-100 rounded-0 text-uppercase fw-bold mb-2">
                        Add New Product
                    </a>
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-dark w-100 rounded-0 text-uppercase fw-bold">
                        Manage Categories
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection