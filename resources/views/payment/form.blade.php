@extends('layouts.app')
@section('title','Checkout — VAULT')
@section('page-title','Checkout')

@section('content')
<div class="checkout-grid">
    <!-- Form -->
    <div>
        <div class="card-preview">
            <div class="card-preview-orb1"></div>
            <div class="card-preview-orb2"></div>
            <div class="card-chip"></div>
            <div class="card-number" id="previewNum">•••• •••• •••• ••••</div>
            <div class="card-details">
                <div><div class="card-detail-lbl">Card Holder</div><div class="card-detail-val" id="previewName">YOUR NAME</div></div>
                <div><div class="card-detail-lbl">Expires</div><div class="card-detail-val" id="previewExp">MM/YY</div></div>
                <div class="card-visa">VISA</div>
            </div>
        </div>

        <div class="card">
            <form action="{{ route('payment.process') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label class="lbl">Card Holder Name</label>
                    <input class="inp" type="text" name="card_name" placeholder="John Doe"
                           oninput="document.getElementById('previewName').textContent=this.value||'YOUR NAME'">
                </div>
                <div class="form-group">
                    <label class="lbl">Card Number</label>
                    <input class="inp" type="text" name="card_number" placeholder="1234 5678 9012 3456" maxlength="19"
                           oninput="fmtCard(this)">
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:.8rem;" class="form-group">
                    <div>
                        <label class="lbl">Month</label>
                        <select class="inp" name="expiry_month" onchange="fmtExp()">
                            <option value="">MM</option>
                            @for($m=1;$m<=12;$m++)<option>{{ str_pad($m,2,'0',STR_PAD_LEFT) }}</option>@endfor
                        </select>
                    </div>
                    <div>
                        <label class="lbl">Year</label>
                        <select class="inp" name="expiry_year" onchange="fmtExp()">
                            <option value="">YY</option>
                            @for($y=date('Y');$y<=date('Y')+10;$y++)<option>{{ $y }}</option>@endfor
                        </select>
                    </div>
                    <div>
                        <label class="lbl">CVV</label>
                        <input class="inp" type="text" name="cvv" placeholder="•••" maxlength="4">
                    </div>
                </div>
                <div class="form-group">
                    <label class="lbl">Payment Method</label>
                    <select class="inp" name="payment_method">
                        <option value="visa">Visa</option>
                        <option value="mastercard">Mastercard</option>
                        <option value="paypal">PayPal</option>
                    </select>
                </div>
                <button class="btn-main btn-full" type="submit">Pay ${{ number_format($total,2) }}</button>
            </form>
        </div>
    </div>

    <!-- Summary -->
    <div class="order-summary">
        <div class="eyebrow">Order</div>
        <h5 class="serif" style="font-weight:700;margin-bottom:1rem;">Summary</h5>
        @foreach($cart as $item)
        <div class="summary-row">
            <span>{{ $item['name'] }} <span class="text-muted">×{{ $item['quantity'] }}</span></span>
            <span>${{ number_format($item['price']*$item['quantity'],2) }}</span>
        </div>
        @endforeach
        <div class="summary-total">
            <strong>Total</strong>
            <strong class="serif text-rust" style="font-size:1.2rem;">${{ number_format($total,2) }}</strong>
        </div>
        @if($authUser->address)
        <div style="margin-top:1rem;padding-top:1rem;border-top:1px solid #ddd6cc;font-size:.82rem;color:#6b5e4e;">
            <strong style="font-size:.68rem;letter-spacing:.12em;text-transform:uppercase;color:#7a6a58;">Ship to</strong><br>
            {{ $authUser->address->street }}, {{ $authUser->address->city }}<br>
            {{ $authUser->address->postal_code }}, {{ $authUser->address->country }}
        </div>
        @else
        <div style="margin-top:1rem;font-size:.8rem;color:#9a8a7a;">
            <a href="{{ route('address.show') }}" class="text-rust">+ Add shipping address</a>
        </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
function fmtCard(el){
    let v=el.value.replace(/\D/g,'').slice(0,16);
    el.value=v.match(/.{1,4}/g)?.join(' ')||'';
    let d=v.padEnd(16,'•');
    document.getElementById('previewNum').textContent=d.match(/.{1,4}/g)?.join(' ')||'•••• •••• •••• ••••';
}
function fmtExp(){
    const m=document.querySelector('[name=expiry_month]').value;
    const y=document.querySelector('[name=expiry_year]').value;
    document.getElementById('previewExp').textContent=(m||'MM')+'/'+(y?y.slice(-2):'YY');
}
</script>
@endpush
@endsection
