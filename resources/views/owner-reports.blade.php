@extends('layouts.app')

@section('title', 'Sales reports — CampusBites')

@push('styles')
<style>
    .report-shell { padding-top: 26px; padding-bottom: 40px; }
    .report-head { display: flex; align-items: flex-end; justify-content: space-between; gap: 14px; flex-wrap: wrap; margin-bottom: 18px; }
    .report-head h1 { color: var(--heading); font-size: clamp(22px, 3vw, 28px); font-weight: 700; letter-spacing: -0.02em; }
    .report-head p { margin-top: 3px; color: var(--muted); font-size: 13px; }
    .report-actions { display: flex; gap: 7px; flex-wrap: wrap; }
    .report-filter { display: flex; align-items: flex-end; gap: 8px; flex-wrap: wrap; margin-bottom: 16px; padding: 12px; border: 1px solid var(--border); border-radius: 7px; background: var(--surface); }
    .report-filter .form-field { margin: 0; }
    .report-filter input { height: 34px; }
    .report-stats { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 10px; margin-bottom: 16px; }
    .report-stat { padding: 14px; border: 1px solid var(--border); border-radius: 7px; background: var(--surface); }
    .report-stat span { display: flex; align-items: center; gap: 5px; color: var(--muted); font-size: 10px; font-weight: 700; letter-spacing: 0.05em; text-transform: uppercase; }
    .report-stat span i { color: var(--gold); }
    .report-stat strong { display: block; margin-top: 6px; color: var(--heading); font-size: 21px; font-weight: 700; }
    .report-stat small { display: block; margin-top: 2px; color: var(--muted); font-size: 10px; }
    .report-grid { display: grid; grid-template-columns: minmax(0, 1.4fr) minmax(0, 1fr); gap: 16px; align-items: start; }
    .report-card { padding: 16px; min-width: 0; }
    .report-card h2 { display: flex; align-items: center; gap: 7px; margin-bottom: 12px; color: var(--heading); font-size: 14px; font-weight: 700; }
    .report-card h2 i { color: var(--accent); font-size: 12px; }
    .report-table { width: 100%; border-collapse: collapse; font-size: 11.5px; }
    .report-table th { padding: 7px 6px; border-bottom: 1px solid var(--border); color: var(--muted); font-size: 9.5px; font-weight: 700; letter-spacing: 0.04em; text-align: left; text-transform: uppercase; }
    .report-table td { padding: 8px 6px; border-bottom: 1px solid var(--line-soft); color: var(--ink); }
    .report-table tr:last-child td { border-bottom: 0; }
    .report-table .num { text-align: right; font-family: 'JetBrains Mono', monospace; font-size: 10.5px; }
    .report-bars { display: flex; flex-direction: column; gap: 8px; }
    .report-bar-row { display: grid; grid-template-columns: 90px minmax(0, 1fr) 46px; gap: 7px; align-items: center; font-size: 10.5px; }
    .report-bar-row span:first-child { overflow: hidden; color: var(--heading); text-overflow: ellipsis; white-space: nowrap; }
    .report-bar-track { height: 7px; border-radius: 4px; background: var(--surface-soft); overflow: hidden; }
    .report-bar-fill { height: 100%; border-radius: 4px; background: var(--accent-strong); }
    .report-bar-row .num { text-align: right; font-family: 'JetBrains Mono', monospace; font-size: 10px; }
    .report-empty { padding: 18px; color: var(--muted); font-size: 11.5px; text-align: center; }
    .low-stock-row { display: flex; justify-content: space-between; gap: 8px; padding: 7px 0; border-bottom: 1px solid var(--line-soft); font-size: 11px; }
    .low-stock-row:last-child { border-bottom: 0; }
    .low-stock-row strong { color: var(--heading); }
    .low-stock-row span { color: var(--danger-fg); font-weight: 700; }
    @media (max-width: 900px) {
        .report-grid { grid-template-columns: 1fr; }
        .report-stats { grid-template-columns: 1fr 1fr; }
    }
    @media (max-width: 520px) {
        .report-stats { grid-template-columns: 1fr; }
        .report-filter { align-items: stretch; }
        .report-filter .form-field { flex: 1 1 100%; }
    }
</style>
@endpush

@section('content')
    <div class="container report-shell">
        <a href="{{ route('owner.dashboard') }}" class="edit-back">
            <i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Back to dashboard
        </a>

        <div class="report-head">
            <div>
                <h1>Sales reports</h1>
                <p>{{ $canteen->name }} &middot; {{ $from->format('d M Y') }} – {{ $to->format('d M Y') }}</p>
            </div>
            <div class="report-actions">
                <a href="{{ route('owner.reports.export', ['from' => $from->format('Y-m-d'), 'to' => $to->format('Y-m-d')]) }}" class="btn btn-outline btn-sm">
                    <i class="fa-solid fa-file-csv" aria-hidden="true"></i> Export CSV
                </a>
            </div>
        </div>

        <form action="{{ route('owner.reports') }}" method="GET" class="report-filter">
            <div class="form-field">
                <label for="from">From</label>
                <input id="from" type="date" name="from" value="{{ $from->format('Y-m-d') }}">
            </div>
            <div class="form-field">
                <label for="to">To</label>
                <input id="to" type="date" name="to" value="{{ $to->format('Y-m-d') }}">
            </div>
            <button type="submit" class="btn btn-primary btn-sm"><i class="fa-solid fa-filter" aria-hidden="true"></i> Apply</button>
        </form>

        <div class="report-stats">
            <div class="report-stat">
                <span><i class="fa-solid fa-money-bill-trend-up" aria-hidden="true"></i> Revenue</span>
                <strong>Rp {{ number_format($summary['revenue'], 0, ',', '.') }}</strong>
                <small>Paid: Rp {{ number_format($paidRevenue, 0, ',', '.') }}</small>
            </div>
            <div class="report-stat">
                <span><i class="fa-solid fa-receipt" aria-hidden="true"></i> Orders</span>
                <strong>{{ number_format($summary['orders']) }}</strong>
                <small>{{ $summary['completed'] }} completed &middot; {{ $summary['cancelled'] }} cancelled</small>
            </div>
            <div class="report-stat">
                <span><i class="fa-solid fa-chart-line" aria-hidden="true"></i> Average order</span>
                <strong>Rp {{ number_format($summary['average'], 0, ',', '.') }}</strong>
                <small>{{ $unpaidCount }} unpaid &middot; {{ $verificationCount }} to verify</small>
            </div>
            <div class="report-stat">
                <span><i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i> Low stock</span>
                <strong>{{ $lowStock->count() }}</strong>
                <small>Menus at 5 portions or fewer</small>
            </div>
        </div>

        <div class="report-grid">
            <section class="card report-card">
                <h2><i class="fa-solid fa-calendar-days" aria-hidden="true"></i> Daily revenue</h2>

                @if ($daily->isEmpty())
                    <div class="report-empty">No orders in this date range.</div>
                @else
                    <table class="report-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th class="num">Orders</th>
                                <th class="num">Revenue</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($daily as $row)
                                <tr>
                                    <td>{{ \Illuminate\Support\Carbon::parse($row->day)->format('d M Y') }}</td>
                                    <td class="num">{{ $row->orders }}</td>
                                    <td class="num">Rp {{ number_format((float) $row->revenue, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </section>

            <section class="card report-card">
                <h2><i class="fa-solid fa-ranking-star" aria-hidden="true"></i> Best sellers</h2>

                @if ($topMenus->isEmpty())
                    <div class="report-empty">No menu sales yet.</div>
                @else
                    @php $maxQty = max(1, (int) $topMenus->max('qty')); @endphp
                    <div class="report-bars">
                        @foreach ($topMenus as $row)
                            <div class="report-bar-row">
                                <span title="{{ $row->menu_name }}">{{ $row->menu_name }}</span>
                                <span class="report-bar-track"><span class="report-bar-fill" style="width: {{ round(($row->qty / $maxQty) * 100) }}%;"></span></span>
                                <span class="num">{{ $row->qty }}x</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>

            <section class="card report-card">
                <h2><i class="fa-solid fa-wallet" aria-hidden="true"></i> Payment status</h2>

                @forelse ($paymentBreakdown as $status => $count)
                    <div class="low-stock-row">
                        <strong>{{ ucfirst(str_replace('_', ' ', $status)) }}</strong>
                        <span style="color:var(--heading);">{{ $count }} order{{ $count === 1 ? '' : 's' }}</span>
                    </div>
                @empty
                    <div class="report-empty">No payments recorded yet.</div>
                @endforelse
            </section>

            <section class="card report-card">
                <h2><i class="fa-solid fa-box-open" aria-hidden="true"></i> Low stock alerts</h2>

                @forelse ($lowStock as $menu)
                    <div class="low-stock-row">
                        <strong>{{ $menu->name }}</strong>
                        <span>{{ $menu->stock }} left</span>
                    </div>
                @empty
                    <div class="report-empty">All menu stocks are healthy.</div>
                @endforelse
            </section>
        </div>
    </div>
@endsection
