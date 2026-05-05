@extends('layouts.app')

@section('content')
<style>
    .checkout-container { font-family: 'Inter', sans-serif; }
    .form-section { border: 2px solid #000; padding: 25px; margin-bottom: 20px; }
    .section-title { font-weight: 900; text-transform: uppercase; font-size: 14px; margin-bottom: 20px; display: block; border-bottom: 2px solid #000; padding-bottom: 10px; }
    .btn-place-order { background: #000; color: #fff; border-radius: 0; width: 100%; padding: 15px; font-weight: 900; text-transform: uppercase; border: 1px solid #000; }
    .btn-place-order:hover { background: #fff; color: #000; }
    input, select, textarea { border-radius: 0 !important; border: 1px solid #000 !important; }
</style>

<div class="container checkout-container mt-5 mb-5">
    <h2 class="fw-black text-uppercase mb-5">Checkout Archive</h2>

    <form action="{{ route('checkout.process') }}" method="POST">
        @csrf
        <div class="row g-5">
            <div class="col-md-7">
                <div class="form-section">
                    <span class="section-title">1. Shipping Information</span>
                    <div class="mb-3">
                        <label class="small fw-bold">FULL NAME</label>
                        <input type="text" name="name" class="form-control" value="{{ Auth::user()->name }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="small fw-bold">PHONE NUMBER</label>
                        <input type="text" name="phone" class="form-control" placeholder="08..." required>
                    </div>
                    <div class="mb-3">
                        <label class="small fw-bold">SHIPPING ADDRESS</label>
                        <textarea name="address" class="form-control" rows="3" placeholder="Alamat lengkap..." required></textarea>
                    </div>
                </div>

                <div class="form-section">
                    <span class="section-title">2. Delivery Service</span>
                    <div class="d-flex gap-3">
                        <div class="form-check border p-3 w-50">
                            <input class="form-check-input ms-0 me-2" type="radio" name="courier" id="jne" value="JNE" required>
                            <label class="form-check-label fw-bold" for="jne">JNE Express</label>
                        </div>
                        <div class="form-check border p-3 w-50">
                            <input class="form-check-input ms-0 me-2" type="radio" name="courier" id="jnt" value="J&T" required>
                            <label class="form-check-label fw-bold" for="jnt">J&T Regular</label>
                        </div>
                    </div>
                </div>

                <div class="form-section">
                    <span class="section-title">3. Payment Method</span>
                    <select name="payment_method" id="paymentMethod" class="form-select mb-3" required onchange="toggleBank()">
                        <option value="">Select Payment</option>
                        <option value="qris">QRIS (Automated)</option>
                        <option value="transfer">Bank Transfer (Manual)</option>
                    </select>

                    <div id="bankSelection" style="display:none;">
                        <label class="small fw-bold">SELECT BANK</label>
                        <select name="bank_name" class="form-select">
                            <option value="BCA">BCA - 8830xxxx (A/N YOMONOID)</option>
                            <option value="MANDIRI">MANDIRI - 1230xxxx (A/N YOMONOID)</option>
                            <option value="BNI">BNI - 009xxxx (A/N YOMONOID)</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="col-md-5">
                <div class="form-section bg-light">
                    <span class="section-title">Order Summary</span>
                    @foreach($cartItems as $item)
                    <div class="d-flex justify-content-between mb-2 small">
                        <span>{{ $item->product->name }} (x{{ $item->quantity }})</span>
                        <span class="fw-bold">IDR {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}</span>
                    </div>
                    @endforeach
                    <hr>
                    <div class="d-flex justify-content-between small">
                        <span>Subtotal</span>
                        <span>IDR {{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="d-flex justify-content-between small">
                        <span>Shipping Cost</span>
                        <span>IDR {{ number_format($shipping, 0, ',', '.') }}</span>
                    </div>
                    <hr class="border-dark">
                    <div class="d-flex justify-content-between h5 fw-black">
                        <span>TOTAL</span>
                        <span>IDR {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                    <button type="submit" class="btn btn-place-order mt-4">Place Order Now</button>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    function toggleBank() {
        var method = document.getElementById('paymentMethod').value;
        var bankDiv = document.getElementById('bankSelection');
        bankDiv.style.display = (method === 'transfer') ? 'block' : 'none';
    }
</script>
@endsection