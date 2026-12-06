@extends('layouts.app')

@section('title', 'Edit ' . $menu->name . ' — CampusBites')

@push('styles')
<style>
    .edit-shell { max-width: 920px; }
    .edit-back { display: inline-flex; align-items: center; gap: 6px; margin-bottom: 14px; color: var(--accent); font-size: 12.5px; font-weight: 600; text-decoration: none; }
    .edit-back:hover { text-decoration: underline; }
    .edit-title { margin-bottom: 18px; }
    .edit-title h1 { color: var(--heading); font-size: clamp(22px, 3vw, 28px); font-weight: 700; letter-spacing: -0.02em; }
    .edit-title p { margin-top: 3px; color: var(--muted); font-size: 13px; }
    .edit-grid { display: grid; grid-template-columns: minmax(0, 1.4fr) minmax(0, 1fr); gap: 18px; align-items: start; }
    .edit-card { padding: clamp(16px, 3vw, 22px); min-width: 0; }
    .edit-card h2 { display: flex; align-items: center; gap: 8px; margin-bottom: 14px; color: var(--heading); font-size: 15px; font-weight: 700; }
    .edit-card h2 i { color: var(--accent); font-size: 13px; }
    .field-row { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
    .photo-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 8px; margin-bottom: 10px; }
    .photo-item { position: relative; border: 1px solid var(--border); border-radius: 6px; overflow: hidden; background: var(--surface-soft); }
    .photo-item img { display: block; width: 100%; aspect-ratio: 16 / 10; object-fit: cover; }
    .photo-item figcaption { display: flex; align-items: center; justify-content: space-between; gap: 4px; padding: 5px 6px; color: var(--muted); font-size: 9.5px; }
    .photo-item label { display: inline-flex; align-items: center; gap: 3px; cursor: pointer; }
    .photo-item input { width: auto; margin: 0; accent-color: var(--accent-strong); }
    .photo-cover { position: absolute; top: 5px; left: 5px; padding: 2px 5px; border-radius: 3px; background: rgba(43, 6, 11, 0.8); color: #FFFDFC; font-size: 8.5px; font-weight: 700; }
    .photo-empty { padding: 18px; border: 1px dashed var(--border); border-radius: 6px; color: var(--muted); font-size: 11.5px; text-align: center; }
    .preview-strip { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 8px; }
    .preview-strip img { width: 74px; height: 52px; border: 1px solid var(--border); border-radius: 4px; object-fit: cover; }
    .edit-actions { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; margin-top: 16px; }
    .history-list { display: flex; flex-direction: column; gap: 7px; }
    .history-row { display: flex; justify-content: space-between; gap: 8px; padding-bottom: 7px; border-bottom: 1px solid var(--line-soft); font-size: 10.5px; }
    .history-row:last-child { border-bottom: 0; padding-bottom: 0; }
    .history-row span { color: var(--muted); }
    .history-change { font-family: 'JetBrains Mono', monospace; font-weight: 700; }
    .history-change.is-plus { color: var(--success-fg); }
    .history-change.is-minus { color: var(--danger-fg); }
    @media (max-width: 760px) {
        .edit-grid { grid-template-columns: 1fr; }
    }
    @media (max-width: 520px) {
        .field-row { grid-template-columns: 1fr; }
        .photo-grid { grid-template-columns: 1fr 1fr; }
    }
</style>
@endpush

@section('content')
    @php
        $imageUrl = fn ($path) => \Illuminate\Support\Str::startsWith($path, ['http://', 'https://'])
            ? $path
            : '/' . ltrim($path, '/');
    @endphp

    <div class="container edit-shell" style="padding-top: 26px; padding-bottom: 40px;">
        <a href="{{ route('owner.dashboard') }}#menu-manager" class="edit-back">
            <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
            Back to dashboard
        </a>

        <div class="edit-title">
            <h1>Edit menu</h1>
            <p>Update the name, category, description, price, stock, and up to three photos.</p>
        </div>

        <div class="edit-grid">
            <section class="card edit-card">
                <h2><i class="fa-solid fa-pen-to-square" aria-hidden="true"></i> Menu details</h2>

                <form action="{{ route('owner.menus.details', $menu->id) }}" method="POST" enctype="multipart/form-data" id="menu-details-form">
                    @csrf
                    @method('PATCH')

                    <div class="form-field">
                        <label for="name"><i class="fa-solid fa-utensils" aria-hidden="true"></i> Menu name</label>
                        <input id="name" type="text" name="name" value="{{ old('name', $menu->name) }}" maxlength="120" required>
                    </div>

                    <div class="field-row">
                        <div class="form-field">
                            <label for="category"><i class="fa-solid fa-layer-group" aria-hidden="true"></i> Category</label>
                            <select id="category" name="category" required>
                                @foreach (['Main Meals', 'Snacks', 'Drinks'] as $category)
                                    <option value="{{ $category }}" @selected(old('category', $menu->category) === $category)>{{ $category }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-field">
                            <label for="price"><i class="fa-solid fa-tag" aria-hidden="true"></i> Price</label>
                            <div style="display:flex;align-items:center;gap:4px;">
                                <span style="color:var(--muted);font-size:11px;">Rp</span>
                                <input id="price" type="number" name="price" value="{{ old('price', (int) $menu->price) }}" min="500" max="1000000" step="500" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-field">
                        <label for="description"><i class="fa-regular fa-note-sticky" aria-hidden="true"></i> Description</label>
                        <textarea id="description" name="description" rows="3" maxlength="500">{{ old('description', $menu->description) }}</textarea>
                    </div>

                    <div class="form-field">
                        <label for="stock"><i class="fa-solid fa-box" aria-hidden="true"></i> Stock</label>
                        <input id="stock" type="number" name="stock" value="{{ old('stock', (int) $menu->stock) }}" min="0" max="9999" step="1" required>
                        <span class="form-hint">Setting stock to 0 marks the menu as sold out.</span>
                    </div>

                    <div class="form-field">
                        <label><i class="fa-regular fa-images" aria-hidden="true"></i> Existing photos <span class="label-hint">(max. 3 total)</span></label>

                        @if ($menu->images->isEmpty())
                            <div class="photo-empty">No photos yet. Upload up to 3 below.</div>
                        @else
                            <div class="photo-grid">
                                @foreach ($menu->images as $image)
                                    <figure class="photo-item">
                                        <img src="{{ $imageUrl($image->path) }}" alt="{{ $menu->name }} photo {{ $loop->iteration }}" loading="lazy">
                                        @if ($menu->image_url === $image->path)
                                            <span class="photo-cover">Cover</span>
                                        @endif
                                        <figcaption>
                                            <label>
                                                <input type="radio" name="cover_image_id" value="{{ $image->id }}"
                                                       {{ $menu->image_url === $image->path ? 'checked' : '' }}>
                                                Cover
                                            </label>
                                            <label>
                                                <input type="checkbox" name="remove_images[]" value="{{ $image->id }}">
                                                Remove
                                            </label>
                                        </figcaption>
                                    </figure>
                                @endforeach
                            </div>
                        @endif

                        <label for="images" style="margin-top:8px;"><i class="fa-solid fa-cloud-arrow-up" aria-hidden="true"></i> Add photos</label>
                        <input id="images" type="file" name="images[]" accept="image/jpeg,image/png,image/webp" multiple>
                        <span class="form-hint">JPG, PNG, or WebP &middot; max. 2 MB each. The selected cover is used on menu cards.</span>
                        <div class="preview-strip" id="edit-preview"></div>
                    </div>

                    <div class="edit-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa-solid fa-floppy-disk" aria-hidden="true"></i> Save changes
                        </button>
                        <a href="{{ route('owner.dashboard') }}#menu-manager" class="btn btn-outline">Cancel</a>
                    </div>
                </form>

                <form action="{{ route('owner.menus.duplicate', $menu->id) }}" method="POST" style="margin-top:10px;">
                    @csrf
                    <button type="submit" class="btn btn-outline btn-sm">
                        <i class="fa-solid fa-copy" aria-hidden="true"></i> Duplicate this menu
                    </button>
                </form>
            </section>

            <aside class="card edit-card">
                <h2><i class="fa-solid fa-clock-rotate-left" aria-hidden="true"></i> Stock history</h2>

                @if ($menu->stockMovements->isEmpty())
                    <p style="color:var(--muted);font-size:11.5px;">No stock movements recorded yet.</p>
                @else
                    <div class="history-list">
                        @foreach ($menu->stockMovements->take(10) as $movement)
                            <div class="history-row">
                                <span>
                                    <strong style="color:var(--heading);">{{ ucfirst($movement->type) }}</strong><br>
                                    {{ $movement->note }}<br>
                                    {{ $movement->created_at->format('d M Y, H:i') }}
                                </span>
                                <span class="history-change {{ $movement->change >= 0 ? 'is-plus' : 'is-minus' }}">
                                    {{ $movement->change >= 0 ? '+' : '' }}{{ $movement->change }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                @endif

                <div style="margin-top:14px;padding-top:12px;border-top:1px solid var(--border);">
                    <p style="color:var(--muted);font-size:11px;line-height:1.5;">
                        Current stock: <strong style="color:var(--heading);">{{ $menu->stock }}</strong><br>
                        Price: <strong style="color:var(--heading);">Rp {{ number_format((float) $menu->price, 0, ',', '.') }}</strong>
                    </p>
                </div>
            </aside>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const input = document.getElementById('images');
        const preview = document.getElementById('edit-preview');

        if (!input || !preview) {
            return;
        }

        let urls = [];

        input.addEventListener('change', function () {
            urls.forEach(function (url) { URL.revokeObjectURL(url); });
            urls = [];
            preview.innerHTML = '';

            Array.from(input.files).slice(0, 3).forEach(function (file) {
                const url = URL.createObjectURL(file);
                const image = document.createElement('img');
                urls.push(url);
                image.src = url;
                image.alt = file.name;
                preview.appendChild(image);
            });
        });
    });
</script>
@endpush
