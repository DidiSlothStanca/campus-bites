@extends('layouts.app')

@section('title', $canteen->name . ' — CampusBites')

@push('styles')
<style>
    .detail-shell { padding-top: 26px; padding-bottom: 40px; }
    .detail-back { display: inline-flex; align-items: center; gap: 6px; margin-bottom: 14px; color: var(--accent); font-size: 12.5px; font-weight: 600; text-decoration: none; }
    .detail-back:hover { text-decoration: underline; }
    .detail-hero { display: grid; grid-template-columns: minmax(0, 1.15fr) minmax(0, 1fr); gap: 18px; align-items: stretch; margin-bottom: 18px; }
    .detail-copy { padding: clamp(18px, 3vw, 26px); }
    .detail-copy h1 { margin-top: 4px; color: var(--heading); font-size: clamp(24px, 4vw, 33px); font-weight: 700; letter-spacing: -0.025em; }
    .detail-copy p { margin-top: 6px; color: var(--muted); font-size: 13px; line-height: 1.55; }
    .detail-meta { display: flex; flex-wrap: wrap; gap: 5px 14px; margin-top: 11px; color: var(--muted); font-size: 11.5px; }
    .detail-meta span { display: inline-flex; align-items: center; gap: 4px; }
    .detail-meta i { color: var(--icon-muted); font-size: 10px; }
    .detail-status { display: inline-flex; align-items: center; gap: 5px; margin-top: 10px; padding: 3px 9px; border-radius: 999px; font-size: 10px; font-weight: 700; letter-spacing: 0.04em; text-transform: uppercase; }
    .detail-status.is-open { background: var(--badge-ready-bg); color: var(--badge-ready-fg); }
    .detail-status.is-closed { background: var(--danger-bg); color: var(--danger-fg); }
    .detail-actions { display: flex; flex-wrap: wrap; gap: 7px; margin-top: 15px; }
    .detail-media { position: relative; min-height: 240px; border: 1px solid var(--border); border-radius: 8px; overflow: hidden; background: var(--surface-soft); }
    .detail-media img { width: 100%; height: 100%; min-height: 240px; object-fit: cover; }
    .detail-media-placeholder { display: grid; place-items: center; height: 100%; min-height: 240px; color: var(--icon-soft); font-size: 56px; background: var(--gradient-rose, var(--surface-soft)); }
    .detail-badge { position: absolute; top: 12px; left: 12px; padding: 3px 8px; border-radius: 4px; background: rgba(43, 6, 11, 0.82); color: var(--gold-bright); font-size: 9.5px; font-weight: 700; letter-spacing: 0.05em; text-transform: uppercase; }
    .detail-section { margin-top: 18px; }
    .detail-section .section-head { margin-bottom: 12px; }
    .detail-menu-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 11px; }
    .detail-menu-card { display: flex; flex-direction: column; gap: 7px; padding: 11px; border: 1px solid var(--border); border-radius: 6px; background: var(--surface); min-width: 0; }
    .detail-menu-card:hover { border-color: var(--border-strong); background: var(--surface-raised); }
    .detail-menu-thumb { display: block; width: 100%; aspect-ratio: 16 / 10; border-radius: 4px; object-fit: cover; background: var(--surface-soft); }
    .detail-menu-head { display: flex; align-items: flex-start; justify-content: space-between; gap: 6px; }
    .detail-menu-card h3 { color: var(--heading); font-size: 13px; font-weight: 700; line-height: 1.35; }
    .detail-menu-cat { display: block; color: var(--accent-strong); font-size: 8.5px; font-weight: 700; letter-spacing: 0.06em; text-transform: uppercase; }
    .detail-menu-card p { color: var(--muted); font-size: 10.5px; line-height: 1.45; }
    .detail-menu-foot { display: flex; align-items: center; justify-content: space-between; gap: 6px; margin-top: auto; padding-top: 7px; border-top: 1px solid var(--line-soft); }
    .detail-menu-foot form { margin: 0; }
    .detail-toast { position: fixed; right: 18px; bottom: 18px; z-index: 9999; display: flex; align-items: flex-start; gap: 8px; width: min(320px, calc(100vw - 36px)); padding: 10px 12px; border: 1px solid var(--border); border-left: 3px solid var(--accent); border-radius: 6px; background: var(--surface-raised); color: var(--ink); box-shadow: 0 10px 24px rgba(43, 6, 11, 0.18); font-size: 11.5px; line-height: 1.45; opacity: 0; transform: translateY(8px); pointer-events: none; transition: opacity 160ms ease, transform 160ms ease; }
    .detail-toast.is-visible { opacity: 1; transform: translateY(0); }
    .detail-toast.is-error { border-left-color: var(--danger-fg); }
    .detail-toast i { margin-top: 2px; color: var(--accent); font-size: 11px; }
    .detail-toast.is-error i { color: var(--danger-fg); }
    .detail-price { color: var(--gold); font-size: 11.5px; font-weight: 700; white-space: nowrap; }
    .detail-stock { color: var(--muted); font-size: 9px; }
    .detail-stock.is-low { color: var(--gold); }
    .detail-stock.is-empty { color: var(--danger-fg); }
    .detail-reviews { margin-top: 5px; padding-top: 5px; border-top: 1px dashed var(--line-soft); }
    .detail-reviews summary { color: var(--accent-strong); font-size: 9.5px; font-weight: 700; cursor: pointer; list-style: none; }
    .detail-reviews summary::-webkit-details-marker { display: none; }
    .detail-review { margin-top: 5px; padding: 5px 6px; border-radius: 4px; background: var(--surface-soft); color: var(--ink); font-size: 9.5px; line-height: 1.45; }
    .detail-review strong { color: var(--heading); }
    .detail-review .fa-star { color: var(--gold); font-size: 7.5px; }
    .detail-empty { padding: 24px; color: var(--muted); font-size: 12px; text-align: center; }
    @media (max-width: 900px) {
        .detail-hero { grid-template-columns: 1fr; }
        .detail-media { min-height: 190px; }
        .detail-media img, .detail-media-placeholder { min-height: 190px; }
        .detail-menu-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 560px) {
        .detail-menu-grid { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')
    @php
        $imageUrl = fn ($path) => \Illuminate\Support\Str::startsWith($path, ['http://', 'https://'])
            ? $path
            : '/' . ltrim($path, '/');
        $firstMenu = $menus->first();
        $fallbackImage = $firstMenu?->images->first()?->path ?? $firstMenu?->image_url;
        $canteenImage = $canteen->image_url
            ? $imageUrl($canteen->image_url)
            : ($fallbackImage ? $imageUrl($fallbackImage) : null);
    @endphp

    <div class="container detail-shell">
        <a href="{{ route('home', ['canteen' => $canteen->slug]) }}" class="detail-back">
            <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
            Back to {{ $canteen->name }} menu
        </a>

        <section class="detail-hero">
            <div class="card detail-copy">
                <span class="eyebrow"><i class="fa-solid fa-store" aria-hidden="true"></i> {{ $canteen->badge_label }}</span>
                <h1>{{ $canteen->name }}</h1>
                <p>{{ $canteen->description }}</p>

                <div class="detail-meta">
                    <span><i class="fa-solid fa-location-dot" aria-hidden="true"></i> {{ $canteen->location }}</span>
                    <span><i class="fa-regular fa-clock" aria-hidden="true"></i> {{ $canteen->open_hours }}</span>
                    <span><i class="fa-solid fa-star" aria-hidden="true"></i> {{ $ratingAverage > 0 ? number_format($ratingAverage, 1) : 'New' }} ({{ $ratingCount }} ratings)</span>
                    <span><i class="fa-solid fa-utensils" aria-hidden="true"></i> {{ $menus->total() }} menus</span>
                </div>

                <span class="detail-status {{ $canteen->is_open ? 'is-open' : 'is-closed' }}">
                    <i class="fa-solid {{ $canteen->is_open ? 'fa-door-open' : 'fa-door-closed' }}" aria-hidden="true"></i>
                    {{ $canteen->is_open ? 'Open for orders' : 'Currently closed' }}
                </span>

                <div class="detail-actions">
                    <a href="{{ route('home', ['canteen' => $canteen->slug]) }}" class="btn btn-primary btn-sm">
                        <i class="fa-solid fa-utensils" aria-hidden="true"></i> Order from this stall
                    </a>
                    <a href="{{ route('home', ['canteen' => $canteen->slug, 'favorites' => 1]) }}" class="btn btn-outline btn-sm">
                        <i class="fa-solid fa-heart" aria-hidden="true"></i> Your favorites
                    </a>
                </div>
            </div>

            <div class="detail-media">
                @if ($canteenImage)
                    <img src="{{ $canteenImage }}" alt="{{ $canteen->name }} stall" loading="eager">
                @else
                    <div class="detail-media-placeholder">
                        <i class="fa-solid fa-bowl-food" aria-hidden="true"></i>
                    </div>
                @endif
                <span class="detail-badge">{{ $canteen->is_open ? 'Open now' : 'Closed' }}</span>
            </div>
        </section>

        <section class="card detail-section">
            <div class="section-head">
                <div>
                    <h2><i class="fa-solid fa-bowl-food" aria-hidden="true"></i> Menu highlights</h2>
                    <p>Every dish and drink available at {{ $canteen->name }}. Open a menu to add it to your cart.</p>
                </div>
                <span class="section-note">{{ $menus->total() }} items</span>
            </div>

            @if ($menus->isEmpty())
                <div class="detail-empty">This stall has no menus yet. Check back soon.</div>
            @else
                <div class="detail-menu-grid">
                    @foreach ($menus as $menu)
                        @php
                            $soldOut = $menu->stock <= 0;
                            $gallery = $menu->images->pluck('path')->map($imageUrl)->take(3)->values();
                            if ($gallery->isEmpty() && $menu->image_url) {
                                $gallery = collect([$imageUrl($menu->image_url)]);
                            }
                            $primaryImage = $gallery->first();
                            $primaryPath = $menu->images->first()?->path ?? $menu->image_url;
                            $thumbImage = $primaryPath
                                ? $imageUrl(\App\Support\ImageUploader::thumb($primaryPath))
                                : null;
                            $averageRating = $menu->ratings_count > 0 ? round((float) $menu->average_rating, 1) : null;
                            $reviews = $reviewsByMenu[$menu->id] ?? collect();
                        @endphp

                        <article class="detail-menu-card">
                            @if ($primaryImage)
                                <img class="detail-menu-thumb" src="{{ $thumbImage }}" alt="{{ $menu->name }}" loading="lazy">
                            @endif
                            <div class="detail-menu-head">
                                <div>
                                    <span class="detail-menu-cat">{{ $menu->category }}</span>
                                    <h3>{{ $menu->name }}</h3>
                                </div>
                                @if ($averageRating !== null)
                                    <span class="detail-price" title="{{ $menu->ratings_count }} ratings">
                                        <i class="fa-solid fa-star" aria-hidden="true"></i> {{ number_format($averageRating, 1) }}
                                    </span>
                                @endif
                            </div>
                            <p>{{ $menu->description }}</p>

                            @if ($reviews->isNotEmpty())
                                <details class="detail-reviews">
                                    <summary><i class="fa-solid fa-comment-dots" aria-hidden="true"></i> {{ $reviews->count() }} student review{{ $reviews->count() === 1 ? '' : 's' }}</summary>
                                    @foreach ($reviews->take(2) as $review)
                                        <div class="detail-review">
                                            <strong>{{ $review->reviewer_name ?: 'Student' }}</strong>
                                            <span class="fa-solid fa-star" aria-hidden="true"></span>
                                            {{ $review->rating }}/5
                                            @if ($review->comment)
                                                &middot; {{ $review->comment }}
                                            @endif
                                        </div>
                                    @endforeach
                                </details>
                            @endif

                            <div class="detail-menu-foot">
                                <div>
                                    <span class="detail-price">Rp {{ number_format((float) $menu->price, 0, ',', '.') }}</span>
                                    <span class="detail-stock {{ $soldOut ? 'is-empty' : ($menu->stock <= 5 ? 'is-low' : '') }}">
                                        {{ $soldOut ? 'Sold out' : $menu->stock . ' left' }}
                                    </span>
                                </div>

                                @if (!$canteen->is_open || $soldOut)
                                    <button type="button" class="btn btn-outline btn-sm" disabled>
                                        <i class="fa-solid fa-ban" aria-hidden="true"></i>
                                        {{ $canteen->is_open ? 'Sold out' : 'Closed' }}
                                    </button>
                                @else
                                    <form action="{{ route('cart.add') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="menu_id" value="{{ $menu->id }}">
                                        <button type="submit" class="btn btn-primary btn-sm">
                                            <i class="fa-solid fa-plus" aria-hidden="true"></i> Add
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="menu-pager" style="margin-top:14px;">
                    <span class="pager-info">
                        @if ($menus->total())
                            Page {{ $menus->currentPage() }} of {{ $menus->lastPage() }} &middot; 9 menus per page
                        @endif
                    </span>
                    {{ $menus->links('vendor.pagination.flat') }}
                </div>
            @endif
        </section>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const forms = document.querySelectorAll('.detail-menu-card form[action*="/cart/add"]');

        if (!forms.length) {
            return;
        }

        let toastTimer = null;
        let toastElement = null;

        function showToast(message, type) {
            if (!toastElement) {
                toastElement = document.createElement('div');
                toastElement.className = 'detail-toast';
                toastElement.setAttribute('role', 'status');
                document.body.appendChild(toastElement);
            }

            toastElement.className = 'detail-toast is-visible' + (type === 'error' ? ' is-error' : '');
            toastElement.innerHTML = '<i class="fa-solid ' + (type === 'error' ? 'fa-circle-exclamation' : 'fa-circle-check') + '" aria-hidden="true"></i><span></span>';
            toastElement.querySelector('span').textContent = message;

            if (toastTimer) {
                window.clearTimeout(toastTimer);
            }

            toastTimer = window.setTimeout(function () {
                toastElement.classList.remove('is-visible');
            }, 2600);
        }

        forms.forEach(function (form) {
            form.addEventListener('submit', function (event) {
                event.preventDefault();

                const button = form.querySelector('button[type="submit"]');
                const token = form.querySelector('input[name="_token"]');

                if (!button || button.disabled) {
                    return;
                }

                const original = button.innerHTML;
                button.disabled = true;
                button.innerHTML = '<i class="fa-solid fa-spinner fa-spin" aria-hidden="true"></i> Adding';

                fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': token ? token.value : ''
                    },
                    body: new FormData(form),
                    credentials: 'same-origin'
                })
                    .then(function (response) {
                        return response.json().then(function (data) {
                            return { ok: response.ok, data: data };
                        });
                    })
                    .then(function (result) {
                        const data = result.data || {};

                        if (!result.ok || data.ok === false) {
                            showToast(data.message || 'This menu could not be added right now.', 'error');
                            button.disabled = false;
                            button.innerHTML = original;
                            return;
                        }

                        document.querySelectorAll('.cart-count').forEach(function (element) {
                            element.textContent = data.item_count;
                        });

                        showToast(data.message || 'Added to your cart.', 'success');
                        button.innerHTML = '<i class="fa-solid fa-check" aria-hidden="true"></i> Added';
                        button.classList.remove('btn-primary');
                        button.classList.add('btn-outline');

                        window.setTimeout(function () {
                            button.disabled = false;
                            button.innerHTML = original;
                            button.classList.add('btn-primary');
                            button.classList.remove('btn-outline');
                        }, 1400);
                    })
                    .catch(function () {
                        showToast('Could not add this menu. Check your connection and try again.', 'error');
                        button.disabled = false;
                        button.innerHTML = original;
                    });
            });
        });
    });
</script>
@endpush
