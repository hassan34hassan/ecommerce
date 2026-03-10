@extends('layouts.app')
@section('title','My Profile — VAULT')
@section('page-title','My Profile')

@section('content')
<div style="max-width:620px;display:flex;flex-direction:column;gap:1.2rem;">

    {{-- ── PROFILE CARD ── --}}
    <div class="card" style="display:flex;align-items:center;gap:1.5rem;padding:1.6rem;">
        {{-- Avatar --}}
        <div style="width:68px;height:68px;border-radius:50%;background:var(--ink);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
            <span style="font-family:'Playfair Display',serif;font-size:1.6rem;font-weight:900;color:var(--gold);">
                {{ strtoupper(substr($authUser->name,0,1)) }}
            </span>
        </div>
        <div style="flex:1;">
            <div class="eyebrow">Account</div>
            <h2 class="serif" style="font-size:1.4rem;font-weight:700;margin:0 0 .2rem;">{{ $authUser->name }}</h2>
            <div class="text-muted" style="font-size:.86rem;">{{ $authUser->email }}</div>
        </div>
        <div>
            @foreach($authUser->roles as $role)
                <span class="badge {{ $role->name==='admin'?'badge-orange':'badge-gray' }}">{{ ucfirst($role->name) }}</span>
            @endforeach
        </div>
    </div>

    {{-- ── ADDRESS CARD ── --}}
    <div class="card" style="padding:1.6rem;">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:1.2rem;">
            <div>
                <div class="eyebrow">Shipping</div>
                <h5 class="serif" style="font-weight:700;margin:0;">Delivery Address</h5>
            </div>
            @if($authUser->address)
            <button class="btn-outline btn-sm" id="editBtn" onclick="toggleEdit()">Edit</button>
            @endif
        </div>

        {{-- Display mode --}}
        @if($authUser->address)
        <div id="addressDisplay">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:.6rem 1.5rem;">
                <div>
                    <div class="lbl" style="margin-bottom:.2rem;">Street</div>
                    <div style="font-size:.92rem;font-weight:500;">{{ $authUser->address->street }}</div>
                </div>
                <div>
                    <div class="lbl" style="margin-bottom:.2rem;">City</div>
                    <div style="font-size:.92rem;font-weight:500;">{{ $authUser->address->city }}</div>
                </div>
                <div>
                    <div class="lbl" style="margin-bottom:.2rem;">Postal Code</div>
                    <div style="font-size:.92rem;font-weight:500;">{{ $authUser->address->postal_code }}</div>
                </div>
                <div>
                    <div class="lbl" style="margin-bottom:.2rem;">Country</div>
                    <div style="font-size:.92rem;font-weight:500;">{{ $authUser->address->country }}</div>
                </div>
            </div>
        </div>
        @endif

        {{-- Edit / Add form --}}
        <div id="addressForm" style="{{ $authUser->address ? 'display:none;' : '' }}">
            <form action="{{ route('address.save') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label class="lbl">Street</label>
                    <input class="inp" type="text" name="street" value="{{ $authUser->address?->street }}" placeholder="123 Main St">
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:.8rem;">
                    <div class="form-group">
                        <label class="lbl">City</label>
                        <input class="inp" type="text" name="city" value="{{ $authUser->address?->city }}" placeholder="Casablanca">
                    </div>
                    <div class="form-group">
                        <label class="lbl">Postal Code</label>
                        <input class="inp" type="text" name="postal_code" value="{{ $authUser->address?->postal_code }}" placeholder="20000">
                    </div>
                </div>
                <div class="form-group">
                    <label class="lbl">Country</label>
                    <input class="inp" type="text" name="country" value="{{ $authUser->address?->country }}" placeholder="Morocco">
                </div>
                <div class="gap-sm mt-2">
                    <button class="btn-main" type="submit">Save Address</button>
                    @if($authUser->address)
                    <button class="btn-outline" type="button" onclick="toggleEdit()">Cancel</button>
                    @endif
                </div>
            </form>
        </div>

        @if(!$authUser->address)
        <p class="text-muted" style="font-size:.84rem;margin-bottom:1rem;">No address saved yet. Add one to speed up checkout.</p>
        @endif
    </div>

    {{-- ── ORDER STATS ── --}}
    @php $orderCount = $authUser->orders()->count(); $totalSpent = $authUser->orders()->whereHas('payment')->join('payments','orders.id','=','payments.order_id')->sum('payments.amount'); @endphp
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
        <div class="stat-card">
            <div class="stat-num">{{ $orderCount }}</div>
            <div class="stat-lbl">Total Orders</div>
        </div>
        <div class="stat-card">
            <div class="stat-num">${{ number_format($totalSpent,2) }}</div>
            <div class="stat-lbl">Total Spent</div>
        </div>
    </div>

</div>

@push('scripts')
<script>
function toggleEdit() {
    const form    = document.getElementById('addressForm');
    const display = document.getElementById('addressDisplay');
    const btn     = document.getElementById('editBtn');
    const showing = form.style.display !== 'none';
    form.style.display    = showing ? 'none'  : 'block';
    display.style.display = showing ? 'block' : 'none';
    if (btn) btn.textContent = showing ? 'Edit' : 'Cancel';
}
</script>
@endpush
@endsection
