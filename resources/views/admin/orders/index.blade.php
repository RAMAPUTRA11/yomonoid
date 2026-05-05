@extends('layouts.admin')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-black text-uppercase m-0" style="letter-spacing: -1px;">Order Management</h2>
        <span class="badge bg-dark rounded-0 px-3 py-2">{{ $orders->count() }} TOTAL ORDERS</span>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-2 border-dark rounded-0 fw-bold mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered border-dark align-middle">
            <thead class="table-dark">
                <tr class="text-uppercase small">
                    <th class="py-3 px-3">Date</th>
                    <th class="py-3 px-3">Order ID / Customer</th>
                    <th class="py-3 px-3">Total Amount</th>
                    <th class="py-3 px-3">Payment & Shipping</th>
                    <th class="py-3 px-3 text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                <tr>
                    <td class="small px-3">
                        {{ $order->created_at->format('d/m/Y') }}<br>
                        <span class="text-muted">{{ $order->created_at->format('H:i') }}</span>
                    </td>
                    <td class="px-3">
                        <div class="fw-black">{{ $order->order_number }}</div>
                        <div class="small text-uppercase">{{ $order->user->name }}</div>
                        <div class="small text-muted">{{ $order->phone }}</div>
                    </td>
                    <td class="px-3 fw-bold">
                        IDR {{ number_format($order->total_price, 0, ',', '.') }}
                    </td>
                    <td class="px-3">
                        <div class="mb-2">
                            <span class="badge rounded-0 border border-dark text-dark {{ $order->payment_status == 'paid' ? 'bg-success text-white border-0' : '' }}">
                                {{ strtoupper($order->payment_status) }}
                            </span>
                            <span class="badge bg-dark rounded-0">
                                {{ strtoupper($order->shipping_status) }}
                            </span>
                        </div>
                        @if($order->tracking_number)
                            <div class="small fw-bold text-primary">
                                <i class="fa-solid fa-truck-fast me-1"></i> {{ $order->tracking_number }}
                            </div>
                        @endif
                    </td>
                    <td class="px-3">
                        <form action="{{ route('admin.orders.update', $order->id) }}" method="POST" class="row g-2">
                            @csrf
                            @method('PATCH')
                            <div class="col-12 col-md-4">
                                <select name="payment_status" class="form-select form-select-sm border-dark rounded-0 shadow-sm">
                                    <option value="pending" {{ $order->payment_status == 'pending' ? 'selected' : '' }}>PENDING</option>
                                    <option value="paid" {{ $order->payment_status == 'paid' ? 'selected' : '' }}>PAID</option>
                                </select>
                            </div>
                            <div class="col-12 col-md-4">
                                <select name="shipping_status" class="form-select form-select-sm border-dark rounded-0 shadow-sm">
                                    <option value="un-processed" {{ $order->shipping_status == 'un-processed' ? 'selected' : '' }}>UN-PROCESSED</option>
                                    <option value="packing" {{ $order->shipping_status == 'packing' ? 'selected' : '' }}>PACKING</option>
                                    <option value="shipping" {{ $order->shipping_status == 'shipping' ? 'selected' : '' }}>SHIPPING</option>
                                    <option value="delivered" {{ $order->shipping_status == 'delivered' ? 'selected' : '' }}>DELIVERED</option>
                                </select>
                            </div>
                            <div class="col-12 col-md-4">
                                <input type="text" name="tracking_number" class="form-control form-control-sm border-dark rounded-0 shadow-sm" 
                                       placeholder="Input Resi" value="{{ $order->tracking_number }}">
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-dark btn-sm rounded-0 w-100 fw-black text-uppercase">
                                    Update Order
                                </button>
                            </div>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-5">
                        <p class="text-muted m-0">No orders found.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<style>
    .table thead th {
        letter-spacing: 1px;
    }
    .form-select, .form-control {
        font-size: 0.75rem;
        font-weight: 600;
    }
    .btn-dark:hover {
        background-color: #333;
    }
</style>
@endsection