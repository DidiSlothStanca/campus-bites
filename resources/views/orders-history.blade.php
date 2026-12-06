@extends('layouts.app')

@section('title', 'Your Orders — CampusBites')

@push('styles')
<style>
    .notif-item {
        display: flex;
        gap: 9px;
        padding: 10px 12px;
        margin-bottom: 8px;
        border-left: 3px solid var(--accent);
        border-radius: 0 5px 5px 0;
        background: var(--tint-rose-strong);
        color: var(--heading);
        font-size: 12.5px;
        line-height: 1.5;
    }

    .notif-item:last-child { margin-bottom: 0; }
    .notif-item > i { margin-top: 3px; color: var(--accent); font-size: 11px; }
    .notif-code { color: var(--accent); font-size: 10.5px; font-weight: 600; display: block; margin-bottom: 1px; }

    .section-title {
        display: flex;
        align-items: center;
        gap: 8px;
        margin: 22px 0 12px;
        color: var(--heading);
        font-size: 17px;
        font-weight: 700;
    }

    .section-title i { color: var(--accent-strong); font-size: 14px; }

    .order-card { padding: 18px; margin-bottom: 12px; }

    .order-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 12px;
        flex-wrap: wrap;
    }

    .order-code { color: var(--heading); font-size: 13px; font-weight: 600; }
    .order-canteen { margin-top: 2px; color: var(--accent); font-size: 15px; font-weight: 700; }

    .order-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 3px 12px;
        margin-top: 6px;
        color: var(--muted);
        font-size: 11.5px;
    }

    .order-meta span { display: inline-flex; align-items: flex-start; gap: 4px; }
    .order-meta i { margin-top: 2px; color: var(--icon-muted); font-size: 10px; }
    .order-meta strong { color: var(--heading); font-weight: 600; }

    .order-items {
        list-style: none;
        margin: 11px 0 0;
        padding: 0;
        border-top: 1px solid var(--line-soft);
    }

    .order-items li {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        padding: 7px 0;
        border-bottom: 1px solid var(--line-soft);
        color: var(--ink);
        font-size: 12.5px;
    }

    .order-items .item-name { flex: 1; }
    .order-items .item-price { flex-shrink: 0; font-size: 12px; font-weight: 600; }

    .order-note {
        display: flex;
        align-items: flex-start;
        gap: 6px;
        margin-top: 9px;
        color: var(--accent-strong);
        font-size: 11.5px;
        font-weight: 600;
    }

    .order-note i { margin-top: 2px; font-size: 10px; }

    .order-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-top: 10px;
        padding-top: 10px;
        border-top: 1px solid var(--border);
        color: var(--heading);
        font-size: 13px;
        font-weight: 700;
    }

    .order-footer .mono { color: var(--accent); font-size: 13px; }

    .badge-completed { background: var(--success-bg); color: var(--success-fg); }
    .badge-cancelled { background: var(--danger-bg); color: var(--danger-fg); }

    .order-badges { display: flex; align-items: center; gap: 5px; flex-wrap: wrap; justify-content: flex-end; }

    .payment-pill {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px 8px;
        border-radius: 999px;
        font-size: 9.5px;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
    }

    .payment-pill.is-unpaid { background: var(--badge-pending-bg); color: var(--badge-pending-fg); }
    .payment-pill.is-pending_verification { background: var(--badge-preparing-bg); color: var(--badge-preparing-fg); }
    .payment-pill.is-paid { background: var(--badge-ready-bg); color: var(--badge-ready-fg); }
    .payment-pill.is-refunded { background: var(--danger-bg); color: var(--danger-fg); }

    .order-timeline { display: flex; flex-direction: column; gap: 0; margin-top: 12px; padding-top: 10px; border-top: 1px solid var(--line-soft); }
    .timeline-row { position: relative; display: flex; gap: 8px; padding-bottom: 8px; }
    .timeline-row:last-child { padding-bottom: 0; }
    .timeline-row::before { content: ''; position: absolute; top: 14px; left: 5px; bottom: 0; width: 1px; background: var(--border); }
    .timeline-row:last-child::before { display: none; }
    .timeline-dot { position: relative; z-index: 1; width: 11px; height: 11px; flex-shrink: 0; margin-top: 2px; border: 2px solid var(--accent); border-radius: 50%; background: var(--surface); }
    .timeline-row.is-done .timeline-dot { background: var(--accent); }
    .timeline-body { min-width: 0; }
    .timeline-body strong { display: block; color: var(--heading); font-size: 10.5px; }
    .timeline-body span { display: block; color: var(--muted); font-size: 9.5px; line-height: 1.4; }

    .order-extras { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; margin-top: 10px; }
    .order-extras form { margin: 0; }
    .proof-thumb { display: block; width: 62px; height: 46px; border: 1px solid var(--border); border-radius: 4px; object-fit: cover; }
    .proof-note { color: var(--muted); font-size: 10px; }
    .proof-form { display: flex; align-items: center; gap: 5px; flex-wrap: wrap; padding: 7px; border: 1px dashed var(--border); border-radius: 5px; background: var(--surface-soft); }
    .proof-form input[type="file"] { max-width: 180px; font-size: 9.5px; color: var(--muted); }
    .cancel-reason { display: flex; align-items: flex-start; gap: 5px; margin-top: 8px; padding: 6px 8px; border-left: 2px solid var(--danger-fg); background: var(--danger-bg); color: var(--danger-fg); font-size: 10.5px; font-weight: 600; }
    .cancel-reason i { margin-top: 2px; font-size: 9px; }

    @media (max-width: 600px) {
        .order-card { padding: 15px; }
        .order-top { flex-direction: column; }
        .order-meta { gap: 4px 10px; }
        .order-badges { justify-content: flex-start; }
    }
</style>
@endpush

@section('content')
    <div class="container container-narrow">
        <div class="topbar">
            <div>
                <span class="eyebrow"><i class="fa-solid fa-receipt" aria-hidden="true"></i> Order history</span>
                <h1>Your pre-orders</h1>
                <p>
                    @if ($student && !empty($student['name']))
                        Signed in as <strong style="color: var(--header-text);">{{ $student['name'] }}</strong>. Updates from all four canteens.
                    @else
                        Status updates from all four canteens.
                    @endif
                </p>
            </div>
            <div class="topbar-actions">
                <a href="{{ route('owner.login') }}" class="btn btn-on-dark">
                    <i class="fa-solid fa-store" aria-hidden="true"></i> Owner sign-in
                </a>
                <a href="{{ route('home') }}" class="btn btn-gold">
                    <i class="fa-solid fa-plus" aria-hidden="true"></i> Order again
                </a>
            </div>
        </div>

        <section class="card">
            <div class="section-head">
                <div>
                    <h2><i class="fa-solid fa-bell" aria-hidden="true"></i> Notifications</h2>
                    <p>Updates appear here as the kitchen moves your order along.</p>
                </div>
                <span class="section-note">
                    {{ $notifications->count() ? $notifications->count() . ' ' . Str::plural('update', $notifications->count()) : 'Nothing new' }}
                </span>
            </div>

            @forelse ($notifications as $notif)
                @php
                    $notifIcon = match ($notif['status']) {
                        'Preparing' => 'fa-fire-burner',
                        'Ready' => 'fa-circle-check',
                        'Completed' => 'fa-circle-check',
                        'Cancelled' => 'fa-ban',
                        default => 'fa-hourglass-half',
                    };
                @endphp
                <div class="notif-item">
                    <i class="fa-solid {{ $notifIcon }}" aria-hidden="true"></i>
                    <div>
                        <span class="notif-code mono">{{ $notif['code'] }} &middot; {{ $notif['canteen'] }}</span>
                        {{ $notif['message'] }}
                    </div>
                </div>
            @empty
                <div class="empty-state">
                    <i class="fa-regular fa-bell" aria-hidden="true"></i>
                    <strong>No notifications yet</strong>
                    Place a pre-order to start receiving updates.
                </div>
            @endforelse
        </section>

        <h2 class="section-title"><i class="fa-solid fa-clipboard-list" aria-hidden="true"></i> Your orders</h2>

        @forelse ($orders as $order)
            @php
                $badgeClass = match ($order->status) {
                    'Preparing' => 'badge-preparing',
                    'Ready' => 'badge-ready',
                    'Completed' => 'badge-completed',
                    'Cancelled' => 'badge-cancelled',
                    default => 'badge-pending',
                };
                $statusIcon = match ($order->status) {
                    'Preparing' => 'fa-fire-burner',
                    'Ready' => 'fa-circle-check',
                    'Completed' => 'fa-circle-check',
                    'Cancelled' => 'fa-ban',
                    default => 'fa-hourglass-half',
                };
                $paymentLabel = ucfirst(str_replace('_', ' ', $order->payment_status));
                $proofUrl = $order->payment_proof
                    ? (\Illuminate\Support\Str::startsWith($order->payment_proof, ['http://', 'https://'])
                        ? $order->payment_proof
                        : '/' . ltrim($order->payment_proof, '/'))
                    : null;
                $canUploadProof = !in_array($order->payment_status, ['paid', 'refunded'], true) && $order->status !== 'Cancelled';
                $timeline = $order->statusEvents->sortBy('created_at');
                $typeIcon = match ($order->order_type) {
                    'take_away' => 'fa-bag-shopping',
                    'delivery' => 'fa-motorcycle',
                    default => 'fa-utensils',
                };
                $paymentIcon = match ($order->payment_method) {
                    'qris' => 'fa-qrcode',
                    'e_wallet' => 'fa-wallet',
                    default => 'fa-money-bill-wave',
                };
            @endphp

            <article class="card order-card">
                <div class="order-top">
                    <div>
                        <div class="order-code mono">{{ $order->order_code }}</div>
                        <div class="order-canteen">{{ $order->canteen->name }}</div>
                        <div class="order-meta">
                            <span><i class="fa-regular fa-user" aria-hidden="true"></i> <strong>{{ $order->student_name }}</strong></span>
                            @if ($order->student_id_number)
                                <span><i class="fa-regular fa-id-card" aria-hidden="true"></i> {{ $order->student_id_number }}</span>
                            @endif
                            <span><i class="fa-solid {{ $typeIcon }}" aria-hidden="true"></i> <strong>{{ ucfirst(str_replace('_', ' ', $order->order_type)) }}</strong></span>
                            <span><i class="fa-regular fa-clock" aria-hidden="true"></i> <strong>{{ $order->pickup_time }}</strong></span>
                            <span><i class="fa-solid {{ $paymentIcon }}" aria-hidden="true"></i> <strong>{{ strtoupper(str_replace('_', ' ', $order->payment_method)) }}</strong></span>
                            @if ($order->delivery_location)
                                <span><i class="fa-solid fa-location-dot" aria-hidden="true"></i> {{ $order->delivery_location }}</span>
                            @endif
                        </div>
                    </div>
                    <div class="order-badges">
                        <span class="badge {{ $badgeClass }}">
                            <i class="fa-solid {{ $statusIcon }}" aria-hidden="true"></i>
                            {{ $order->status }}
                        </span>
                        <span class="payment-pill is-{{ $order->payment_status }}">
                            <i class="fa-solid fa-wallet" aria-hidden="true"></i>
                            {{ $paymentLabel }}
                        </span>
                    </div>
                </div>

                <ul class="order-items">
                    @foreach ($order->items as $item)
                        <li>
                            <span class="item-name">{{ $item->menu_name }} <span class="muted">&times; {{ $item->qty }}</span></span>
                            <span class="item-price mono">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                        </li>
                    @endforeach
                </ul>

                @if ($order->notes)
                    <div class="order-note">
                        <i class="fa-regular fa-note-sticky" aria-hidden="true"></i>
                        <span>{{ $order->notes }}</span>
                    </div>
                @endif

                @if ($order->status === 'Cancelled' && $order->cancelled_reason)
                    <div class="cancel-reason">
                        <i class="fa-solid fa-ban" aria-hidden="true"></i>
                        <span>Cancelled: {{ $order->cancelled_reason }}@if ($order->cancelled_at) &middot; {{ $order->cancelled_at->format('d M Y, H:i') }}@endif</span>
                    </div>
                @endif

                @if ($timeline->isNotEmpty())
                    <div class="order-timeline" aria-label="Order status history">
                        @foreach ($timeline as $event)
                            <div class="timeline-row is-done">
                                <span class="timeline-dot" aria-hidden="true"></span>
                                <div class="timeline-body">
                                    <strong>{{ $event->status }}</strong>
                                    <span>{{ $event->note ?: 'Status updated.' }} &middot; {{ $event->created_at->format('d M Y, H:i') }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                <div class="order-extras">
                    @if ($proofUrl)
                        <a href="{{ $proofUrl }}" target="_blank" rel="noopener" title="Open payment proof">
                            <img src="{{ $proofUrl }}" alt="Payment proof for {{ $order->order_code }}" class="proof-thumb" loading="lazy">
                        </a>
                    @endif

                    @if ($order->payment_status === 'paid')
                        <span class="proof-note"><i class="fa-solid fa-circle-check" aria-hidden="true"></i> Payment verified{{ $order->paid_at ? ' on ' . $order->paid_at->format('d M Y, H:i') : '' }}.</span>
                    @elseif ($order->payment_status === 'refunded')
                        <span class="proof-note"><i class="fa-solid fa-rotate-left" aria-hidden="true"></i> Payment refunded.</span>
                    @elseif ($order->payment_status === 'pending_verification')
                        <span class="proof-note"><i class="fa-solid fa-hourglass-half" aria-hidden="true"></i> Proof uploaded &mdash; waiting for the canteen owner to verify.</span>
                    @elseif ($canUploadProof)
                        <form action="{{ route('orders.payment-proof', $order) }}" method="POST" enctype="multipart/form-data" class="proof-form">
                            @csrf
                            <input type="file" name="payment_proof" accept="image/jpeg,image/png,image/webp" required aria-label="Payment proof image">
                            <button type="submit" class="btn btn-outline btn-sm">
                                <i class="fa-solid fa-cloud-arrow-up" aria-hidden="true"></i> Upload proof
                            </button>
                        </form>
                    @endif

                    <form action="{{ route('orders.reorder', $order) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-outline btn-sm">
                            <i class="fa-solid fa-rotate-right" aria-hidden="true"></i> Reorder
                        </button>
                    </form>
                </div>

                <div class="order-footer">
                    <span>Total</span>
                    <span class="mono">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                </div>
            </article>
        @empty
            <div class="card">
                <div class="empty-state">
                    <i class="fa-solid fa-receipt" aria-hidden="true"></i>
                    <strong>No pre-orders yet</strong>
                    Pick a canteen and build your first order.
                </div>
            </div>
        @endforelse
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const feedUrl = @json(route('orders.feed'));
        let lastSignature = null;

        async function pollOrderFeed() {
            try {
                const response = await fetch(feedUrl, {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                    credentials: 'same-origin'
                });
                const data = await response.json();

                if (!data.authenticated) {
                    return;
                }

                if (lastSignature !== null && lastSignature !== data.signature) {
                    window.location.reload();
                    return;
                }

                lastSignature = data.signature;
            } catch (error) {
                // Keep the page usable when a poll briefly fails.
            }
        }

        if (feedUrl) {
            pollOrderFeed();
            window.setInterval(pollOrderFeed, 15000);
            document.addEventListener('visibilitychange', function () {
                if (!document.hidden) {
                    pollOrderFeed();
                }
            });
        }
    });
</script>
@endpush
