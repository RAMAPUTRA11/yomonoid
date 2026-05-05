@extends('layouts.app')

@section('content')
<div class="container mt-5 mb-5 d-flex justify-content-center">
    <div class="card border-2 border-dark rounded-0 shadow-sm" style="max-width: 500px; width: 100%;">
        <div class="card-body p-5 text-center">
            <h4 class="fw-black text-uppercase mb-2">Finalize Payment</h4>
            <p class="text-muted small mb-4">ORDER ID: <span class="fw-bold text-dark">{{ $order_id }}</span></p>
            
            <div class="bg-light p-3 mb-4 border border-dark">
                <span class="small text-uppercase text-muted d-block">Amount to Pay</span>
                <h2 class="fw-black mb-0">IDR {{ number_format($total, 0, ',', '.') }}</h2>
            </div>

            @if($method == 'qris')
                <div class="payment-qr">
                    <p class="fw-bold small text-uppercase mb-3">Scan QRIS below to pay</p>
                    <div class="border p-2 d-inline-block bg-white mb-3 shadow-sm">
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=YOMONOID-{{ $order_id }}-{{ $total }}" 
                             alt="QRIS" class="img-fluid" style="width: 250px;">
                    </div>
                    <div class="alert alert-warning rounded-0 border-dark small py-2">
                        <i class="fa-solid fa-circle-info"></i> Valid for 15 minutes
                    </div>
                </div>
            @else
                <div class="payment-bank text-start">
                    <p class="fw-bold small text-uppercase mb-3 text-center">Transfer Information</p>
                    <div class="border p-3 border-dark bg-white mb-3">
                        <label class="small text-muted d-block text-uppercase">Bank</label>
                        <p class="fw-black mb-2">{{ strtoupper($bank) }} VIRTUAL ACCOUNT</p>
                        
                        <label class="small text-muted d-block text-uppercase">Account Number</label>
                        <div class="d-flex justify-content-between align-items-center">
                            <h4 class="fw-black mb-0 text-primary">8830{{ rand(1000, 9999) }}{{ rand(1000, 9999) }}</h4>
                            <button class="btn btn-sm btn-dark rounded-0 py-0" onclick="alert('Copied!')">COPY</button>
                        </div>
                        
                        <label class="small text-muted d-block text-uppercase mt-3">Account Name</label>
                        <p class="fw-bold mb-0">YOMONOID ARCHIVE</p>
                    </div>
                    <p class="text-center text-muted" style="font-size: 11px;">*Please upload payment proof to our support WhatsApp if needed.</p>
                </div>
            @endif

            <hr class="my-4 border-dark opacity-100">
            
            <a href="{{ route('dashboard') }}" class="btn btn-dark rounded-0 w-100 fw-black py-3 mb-2">
                I HAVE COMPLETED PAYMENT
            </a>
            <a href="{{ route('cart.index') }}" class="text-decoration-none text-dark small fw-bold">Cancel Transaction</a>
        </div>
    </div>
</div>
@endsection