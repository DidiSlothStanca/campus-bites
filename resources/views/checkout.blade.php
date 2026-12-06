@extends('layouts.app')

@section('title', 'Checkout — CampusBites')

@push('styles')
<style>
    .back-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin-bottom: 14px;
        color: var(--accent);
        font-size: 12.5px;
        font-weight: 600;
        text-decoration: none;
    }

    .back-link:hover { text-decoration: underline; }
    .back-link i { font-size: 10px; }

    .page-intro { margin-bottom: 18px; }
    .page-intro h1 { color: var(--heading); font-size: clamp(22px, 3vw, 26px); font-weight: 700; letter-spacing: -0.02em; }
    .page-intro p { margin-top: 3px; color: var(--muted); font-size: 13px; }

    .checkout-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.3fr) minmax(0, 1fr);
        gap: 18px;
        align-items: start;
    }

    .checkout-card { padding: clamp(17px, 3vw, 22px); min-width: 0; }
    .checkout-card h2 {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 14px;
        color: var(--heading);
        font-size: 17px;
        font-weight: 700;
    }

    .checkout-card h2 i { color: var(--accent-strong); font-size: 14px; }

    .option-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 7px; }

    .option-card {
        display: flex;
        align-items: flex-start;
        gap: 7px;
        padding: 9px;
        border: 1px solid var(--border);
        border-radius: 6px;
        background: var(--surface);
        cursor: pointer;
        font-size: 12px;
    }

    .option-card:hover { border-color: var(--border-strong); }
    .option-card:has(input:checked) { border-color: var(--accent-strong); background: var(--tint-rose-strong); }

    .option-card input {
        width: auto;
        margin: 3px 0 0;
        accent-color: var(--accent-strong);
        flex-shrink: 0;
    }

    .option-card > i { margin-top: 2px; color: var(--accent); font-size: 13px; }
    .option-card strong { display: block; color: var(--heading); font-size: 12px; font-weight: 600; line-height: 1.35; }
    .option-card small { display: block; color: var(--muted); font-size: 10.5px; line-height: 1.3; margin-top: 1px; }

    .item-row {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        padding: 10px 0;
        border-bottom: 1px solid var(--line-soft);
        font-size: 13px;
    }

    .item-name { color: var(--heading); font-weight: 600; line-height: 1.35; }
    .item-canteen { margin-top: 1px; color: var(--accent-strong); font-size: 11px; }
    .item-stock { display: block; margin-top: 2px; color: var(--muted); font-size: 10.5px; }
    .item-stock.is-low { color: var(--gold); font-weight: 600; }
    .item-stock.is-empty { color: var(--danger-fg); font-weight: 600; }
    .item-price { flex-shrink: 0; font-size: 12.5px; font-weight: 600; }

    .summary-total {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-top: 16px;
        color: var(--heading);
        font-size: 15px;
        font-weight: 700;
    }

    .summary-total .mono { color: var(--accent); font-size: 15px; }

    .summary-note {
        display: flex;
        align-items: flex-start;
        gap: 7px;
        margin-top: 16px;
        padding: 9px 10px;
        border: 1px solid var(--border);
        border-radius: 5px;
        background: var(--surface-soft);
        color: var(--muted);
        font-size: 11.5px;
        line-height: 1.45;
    }

    .summary-note i { margin-top: 2px; color: var(--gold); font-size: 11px; }

    .summary-note a { color: var(--accent); font-weight: 600; }

    .place-order-btn { margin-top: 18px; }
    .place-order-btn:disabled { opacity: 0.55; cursor: not-allowed; }

    .stock-alert {
        display: flex;
        align-items: flex-start;
        gap: 7px;
        margin-bottom: 12px;
        padding: 9px 10px;
        border: 1px solid var(--danger-border);
        border-radius: 6px;
        background: var(--danger-bg);
        color: var(--danger-fg);
        font-size: 11.5px;
        line-height: 1.45;
    }

    .stock-alert i { margin-top: 2px; font-size: 11px; }
    .stock-alert a { color: inherit; font-weight: 700; }

    .account-strip {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 14px;
        padding: 10px 11px;
        border: 1px solid var(--border);
        border-radius: 6px;
        background: var(--surface-soft);
    }

    .account-strip > i { color: var(--accent); font-size: 16px; }
    .account-strip strong { display: block; color: var(--heading); font-size: 12.5px; }
    .account-strip span { display: block; margin-top: 1px; color: var(--muted); font-size: 10.5px; }

    .slot-select {
        width: 100%;
        height: 40px;
        padding: 0 10px;
        border: 1px solid var(--border);
        border-radius: 6px;
        background: var(--surface);
        color: var(--heading);
        font-size: 12.5px;
    }

    .slot-select:focus { outline: none; border-color: var(--accent); box-shadow: 0 0 0 2px var(--focus-ring); }

    @media (max-width: 860px) {
        .checkout-grid { grid-template-columns: 1fr; }
    }

    @media (max-width: 520px) {
        .option-grid { grid-template-columns: 1fr; }
        .page-intro h1 { font-size: 22px; }
        .item-row { font-size: 12.5px; }
    }
</style>
@endpush

@section('content')
    @php
        $selectedType = old('order_type', $orderType);
        $selectedPayment = old('payment_method', 'qris');
    @endphp

    <div class="container container-narrow">
        <a href="{{ route('home') }}" class="back-link">
            <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
            Back to menu
        </a>

        <div class="page-intro">
            <h1>Checkout</h1>
            <p>Tell us who the order is for and when you want it ready.</p>
        </div>

        <div class="checkout-grid">
            <div class="card checkout-card">
                <h2><i class="fa-solid fa-clipboard-list" aria-hidden="true"></i> Order details</h2>

                <form action="{{ route('checkout.place') }}" method="POST">
                    @csrf

                    <div class="account-strip">
                        <i class="fa-solid fa-graduation-cap" aria-hidden="true"></i>
                        <div>
                            <strong>{{ $student->name }}</strong>
                            <span>NIM {{ $student->nim }} &middot; orders are linked to this account</span>
                        </div>
                    </div>

                    <div class="form-field">
                        <label>
                            <i class="fa-solid fa-utensils" aria-hidden="true"></i>
                            Dining option
                        </label>
                        <div class="option-grid">
                            <label class="option-card">
                                <input type="radio" name="order_type" value="dine_in"
                                       {{ $selectedType === 'dine_in' ? 'checked' : '' }}
                                       onchange="toggleLocationField()">
                                <i class="fa-solid fa-utensils" aria-hidden="true"></i>
                                <span>
                                    <strong>Dine in</strong>
                                    <small>Eat at the canteen</small>
                                </span>
                            </label>
                            <label class="option-card">
                                <input type="radio" name="order_type" value="take_away"
                                       {{ $selectedType === 'take_away' ? 'checked' : '' }}
                                       onchange="toggleLocationField()">
                                <i class="fa-solid fa-bag-shopping" aria-hidden="true"></i>
                                <span>
                                    <strong>Take away</strong>
                                    <small>Pick up at the stall</small>
                                </span>
                            </label>
                            <label class="option-card">
                                <input type="radio" name="order_type" value="delivery"
                                       {{ $selectedType === 'delivery' ? 'checked' : '' }}
                                       onchange="toggleLocationField()">
                                <i class="fa-solid fa-motorcycle" aria-hidden="true"></i>
                                <span>
                                    <strong>Delivery</strong>
                                    <small>To a campus room</small>
                                </span>
                            </label>
                        </div>
                    </div>

                    <div class="form-field">
                        <label for="pickup_slot_id">
                            <i class="fa-regular fa-clock" aria-hidden="true"></i>
                            Pickup time slot
                        </label>
                        <select id="pickup_slot_id" name="pickup_slot_id" class="slot-select" required>
                            <option value="">Choose a pickup slot</option>
                            @foreach ($pickupSlots as $slot)
                                <option value="{{ $slot->id }}"
                                        {{ (string) old('pickup_slot_id') === (string) $slot->id ? 'selected' : '' }}
                                        {{ $slot->remaining <= 0 ? 'disabled' : '' }}>
                                    {{ $slot->label }} &middot; {{ $slot->remaining }} slot{{ $slot->remaining === 1 ? '' : 's' }} left
                                </option>
                            @endforeach
                        </select>
                        <span class="form-hint">Slots have limited capacity so the kitchen can keep up.</span>
                    </div>

                    <div class="form-field" id="locationField">
                        <label for="delivery_location">
                            <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                            Delivery location
                        </label>
                        <input id="delivery_location" type="text" name="delivery_location"
                               value="{{ old('delivery_location') }}"
                               placeholder="e.g. Engineering Building, Room 204">
                    </div>

                    <div class="form-field">
                        <label>
                            <i class="fa-solid fa-wallet" aria-hidden="true"></i>
                            Payment method
                        </label>
                        <div class="option-grid">
                            <label class="option-card">
                                <input type="radio" name="payment_method" value="qris"
                                       {{ $selectedPayment === 'qris' ? 'checked' : '' }}>
                                <i class="fa-solid fa-qrcode" aria-hidden="true"></i>
                                <span>
                                    <strong>QRIS</strong>
                                    <small>Scan at the counter</small>
                                </span>
                            </label>
                            <label class="option-card">
                                <input type="radio" name="payment_method" value="e_wallet"
                                       {{ $selectedPayment === 'e_wallet' ? 'checked' : '' }}>
                                <i class="fa-solid fa-wallet" aria-hidden="true"></i>
                                <span>
                                    <strong>E-wallet</strong>
                                    <small>Transfer before pickup</small>
                                </span>
                            </label>
                            <label class="option-card">
                                <input type="radio" name="payment_method" value="cash_counter"
                                       {{ $selectedPayment === 'cash_counter' ? 'checked' : '' }}>
                                <i class="fa-solid fa-money-bill-wave" aria-hidden="true"></i>
                                <span>
                                    <strong>Cash</strong>
                                    <small>Pay at the stall</small>
                                </span>
                            </label>
                        </div>
                        <span class="form-hint">For QRIS or e-wallet, upload a payment proof from your order history after checkout so the owner can verify it.</span>
                    </div>

                    <div class="form-field">
                        <label for="notes">
                            <i class="fa-regular fa-note-sticky" aria-hidden="true"></i>
                            Notes for the kitchen <span class="muted" style="font-weight: 400;">(optional)</span>
                        </label>
                        <textarea id="notes" name="notes" rows="2"
                                  placeholder="Extra sambal, less ice, no crackers...">{{ old('notes') }}</textarea>
                    </div>

                    @if ($hasClosedCanteen)
                        <div class="stock-alert">
                            <i class="fa-solid fa-store-slash" aria-hidden="true"></i>
                            <span>{{ $closedCanteens->implode(', ') }} is currently closed. <a href="{{ route('home') }}#cart">Remove those items</a> or come back when the stall reopens.</span>
                        </div>
                    @endif

                    @if ($hasStockIssue)
                        <div class="stock-alert">
                            <i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i>
                            <span>Stock changed since you added these items. <a href="{{ route('home') }}#cart">Review your cart</a> before placing the order.</span>
                        </div>
                    @endif

                    <button type="submit" class="btn btn-primary btn-block place-order-btn" {{ $hasStockIssue || $hasClosedCanteen ? 'disabled' : '' }}>
                        Place order
                        <i class="fa-solid fa-check" aria-hidden="true"></i>
                    </button>
                </form>
            </div>

            <div class="card checkout-card">
                <h2><i class="fa-solid fa-receipt" aria-hidden="true"></i> Order summary</h2>

                @foreach ($cart as $item)
                    @php
                        $stock = $cartStock[$item['menu_id']] ?? null;
                        $stockTone = $stock === null || $stock <= 0 ? 'is-empty' : ($stock <= 5 ? 'is-low' : '');
                    @endphp
                    <div class="item-row">
                        <div>
                            <div class="item-name">{{ $item['name'] }} &times; {{ $item['qty'] }}</div>
                            <div class="item-canteen">{{ $item['canteen_name'] }}</div>
                            <span class="item-stock {{ $stockTone }}">
                                @if ($stock === null)
                                    Menu unavailable
                                @elseif ($stock <= 0)
                                    Sold out — remove this item
                                @else
                                    {{ $stock }} porsi left
                                @endif
                            </span>
                        </div>
                        <div class="item-price mono">Rp {{ number_format($item['price'] * $item['qty'], 0, ',', '.') }}</div>
                    </div>
                @endforeach

                <div class="summary-total">
                    <span>Total</span>
                    <span class="mono">Rp {{ number_format($totalAmount, 0, ',', '.') }}</span>
                </div>

                <div class="summary-note">
                    <i class="fa-solid fa-circle-info" aria-hidden="true"></i>
                    <span>Payment is settled directly at the canteen. Keep your order code when you pick up.</span>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function toggleLocationField() {
        const selected = document.querySelector('input[name="order_type"]:checked');
        const field = document.getElementById('locationField');

        if (!selected || !field) {
            return;
        }

        field.style.display = selected.value === 'delivery' ? 'block' : 'none';
    }

    document.addEventListener('DOMContentLoaded', toggleLocationField);
</script>
@endpush
