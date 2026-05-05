@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <h2 class="fw-black text-uppercase mb-4" style="letter-spacing: -1px;">Order History</h2>

            @forelse($orders as $order)
                <div class="card border-2 border-dark rounded-0 mb-4 shadow-sm">
                    <div class="card-header bg-white border-bottom border-2 border-dark py-3">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <span class="small text-muted text-uppercase fw-bold">Order Date:</span>
                                <span class="small fw-black ms-1">{{ $order->created_at->format('d M Y, H:i') }}</span>
                            </div>
                            <div class="col-md-6 text-md-end">
                                <span class="badge bg-dark rounded-0 px-3 py-2 text-uppercase">
                                    {{ $order->order_number }}
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <div class="row">
                            <div class="col-md-4 mb-3 mb-md-0">
                                <h6 class="fw-black text-uppercase small text-muted mb-2">Delivery Address</h6>
                                <p class="small mb-0 fw-bold">{{ Auth::user()->name }}</p>
                                <p class="small mb-0 text-muted">{{ $order->phone }}</p>
                                <p class="small text-muted mb-0">{{ $order->address }}</p>
                            </div>
                            <div class="col-md-3 mb-3 mb-md-0">
                                <h6 class="fw-black text-uppercase small text-muted mb-2">Payment Info</h6>
                                <p class="small mb-1 fw-bold">{{ strtoupper($order->payment_method) }}</p>
                                <span class="badge rounded-0 border border-dark text-dark {{ $order->payment_status == 'paid' ? 'bg-success text-white border-0' : 'bg-warning' }}">
                                    {{ strtoupper($order->payment_status) }}
                                </span>
                                <h5 class="fw-black mt-2 mb-0">IDR {{ number_format($order->total_price, 0, ',', '.') }}</h5>
                            </div>
                            <div class="col-md-5">
                                <h6 class="fw-black text-uppercase small text-muted mb-2">Shipping Status</h6>
                                
                                <div class="d-flex align-items-center mb-3">
                                    <div class="text-center me-3">
                                        <i class="fa-solid fa-box {{ $order->shipping_status != 'un-processed' ? 'text-dark' : 'text-muted' }} fs-4"></i>
                                        <p class="mb-0" style="font-size: 9px; font-weight: 900;">PACKING</p>
                                    </div>
                                    <div class="flex-grow-1 border-bottom border-2 border-dark mb-3 mx-2"></div>
                                    <div class="text-center me-3">
                                        <i class="fa-solid fa-truck-fast {{ in_array($order->shipping_status, ['shipping', 'delivered']) ? 'text-dark' : 'text-muted' }} fs-4"></i>
                                        <p class="mb-0" style="font-size: 9px; font-weight: 900;">SHIPPING</p>
                                    </div>
                                    <div class="flex-grow-1 border-bottom border-2 border-dark mb-3 mx-2"></div>
                                    <div class="text-center">
                                        <i class="fa-solid fa-house-chimney {{ $order->shipping_status == 'delivered' ? 'text-success' : 'text-muted' }} fs-4"></i>
                                        <p class="mb-0" style="font-size: 9px; font-weight: 900;">ARRIVED</p>
                                    </div>
                                </div>

                                @if($order->tracking_number)
                                    <div class="bg-light p-3 border border-dark position-relative">
                                        <label class="d-block small fw-black text-uppercase mb-1" style="font-size: 10px;">Tracking Number ({{ $order->courier }})</label>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="fw-black text-primary">{{ $order->tracking_number }}</span>
                                            <button class="btn btn-sm btn-dark rounded-0 py-0 px-2" style="font-size: 10px;" onclick="copyToClipboard('{{ $order->tracking_number }}')">COPY</button>
                                        </div>
                                    </div>
                                @else
                                    <div class="alert alert-secondary border-dark rounded-0 py-2 px-3 m-0 small">
                                        Your package is being prepared by our team.
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="card-footer bg-white border-top border-dark text-end py-3">
                        <a href="https://wa.me/YOUR_NUMBER?text=Tanya%20Order%20{{ $order->order_number }}" target="_blank" class="btn btn-outline-dark btn-sm rounded-0 fw-black text-uppercase px-4">
                            Contact Support
                        </a>
                    </div>
                </div>
            @empty
                <div class="text-center py-5">
                    <i class="fa-solid fa-ghost fs-1 mb-3"></i>
                    <h4 class="fw-black text-uppercase">No Orders Yet</h4>
                    <p class="text-muted">Start archiving your favorite items today.</p>
                    <a href="{{ route('home') }}" class="btn btn-dark rounded-0 fw-black px-5 py-3 mt-3">SHOP NOW</a>
                </div>
            @endforelse
        </div>
    </div>
</div>

<script>
    function copyToClipboard(text) {
        navigator.clipboard.writeText(text);
        alert('Tracking number copied to clipboard!');
    }
</script>

<style>
    .fw-black { font-weight: 900; }
    .card { transition: 0.3s; }
    .card:hover { transform: translateY(-3px); }
</style>
@endsection
