@extends('layouts.app')

@section('title', 'Beranda')

@php
    $resolveImage = function ($image) {
        if (!$image) return null;
        if (\Illuminate\Support\Str::startsWith($image, ['http://', 'https://'])) return $image;
        if (\Illuminate\Support\Str::startsWith($image, ['images/', 'storage/', '/'])) return asset(ltrim($image, '/'));
        return asset('images/menus/' . $image);
    };

    $items = $menus->values()->map(function ($menu, $index) use ($resolveImage) {
        $image = $resolveImage($menu->image);
        $name = $menu->name;
        $parts = preg_split('/\s+/', trim($name), 2);
        $script = $parts[0] ?? $name;
        $bold = $parts[1] ?? 'Spesial';
        $oldPrice = (int) round($menu->price * 1.2);
        return [
            'id' => $menu->id,
            'name' => $name,
            'script' => $script,
            'bold' => $bold,
            'category' => $menu->category->name ?? 'Menu',
            'category_slug' => $menu->category->slug ?? '',
            'description' => $menu->description ?: 'Hidangan lezat dengan bahan pilihan, dibuat segar untuk menemani momen makan Anda.',
            'price' => (int) $menu->price,
            'price_formatted' => 'Rp ' . number_format($menu->price, 0, ',', '.'),
            'old_price_formatted' => 'Rp ' . number_format($oldPrice, 0, ',', '.'),
            'image' => $image,
            'add_url' => route('cart.add', $menu->id),
            'accent' => $index % 2 === 0 ? 'olive' : 'yellow',
        ];
    });

    $featured = $items->first();
@endphp

@push('styles')
<style>
    .hero-wrap {
        position: relative;
        background: #f7f7f7;
        padding: 34px 0 0;
        overflow: hidden;
    }
    .hero-wrap .container { width: min(1200px, calc(100% - 48px)); margin: 0 auto; }
    .hero-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
        gap: 30px;
        align-items: center;
        min-height: 560px;
        position: relative;
        z-index: 2;
    }
    .hero-visual { position: relative; min-width: 0; display: flex; justify-content: center; align-items: center; padding: 20px; }
    .hero-blob {
        position: absolute;
        width: min(520px, 90%);
        aspect-ratio: 1;
        border-radius: 58% 42% 55% 45% / 45% 45% 55% 55%;
        background: #efefef;
        left: 4%;
        top: 8%;
        z-index: 0;
    }
    .hero-photo {
        position: relative;
        width: min(470px, 100%);
        aspect-ratio: 1;
        border-radius: 50%;
        object-fit: cover;
        box-shadow: 0 28px 60px rgba(74,55,40,0.18);
        z-index: 2;
        background: #e8e2dc;
        transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.2s ease;
    }
    .hero-visual.is-swapping .hero-photo,
    .hero-visual.is-swapping .hero-photo-placeholder {
        opacity: 0;
        transform: rotate(-20deg) scale(0.94);
    }
    .hero-photo-placeholder {
        position: relative;
        width: min(470px, 100%);
        aspect-ratio: 1;
        border-radius: 50%;
        background: linear-gradient(145deg, #efe9e3, #ddd4cb);
        box-shadow: 0 28px 60px rgba(74,55,40,0.14);
        z-index: 2;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #a79d94;
        font-size: 1rem;
        text-align: center;
        padding: 30px;
    }
    .price-badge {
        position: absolute;
        right: 8%;
        top: 10%;
        width: 118px;
        height: 118px;
        border-radius: 50%;
        background: #F4A623;
        color: #fff;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        box-shadow: 0 14px 30px rgba(244,166,35,0.35);
        z-index: 3;
        padding: 10px;
        transition: transform 0.35s ease, opacity 0.35s ease;
    }
    .hero-visual.is-swapping .price-badge {
        opacity: 0.7;
        transform: scale(0.92);
    }
    .price-badge small { font-size: 0.72rem; font-weight: 600; letter-spacing: 0.06em; text-transform: uppercase; margin-bottom: 2px; }
    .price-badge strong { font-size: 1.05rem; line-height: 1.2; font-weight: 800; }
    .hero-copy { min-width: 0; padding: 10px 0; }
    .hero-eyebrow { font-size: 0.82rem; font-weight: 700; letter-spacing: 0.18em; text-transform: uppercase; color: #8a827b; margin-bottom: 14px; }
    .hero-title-script {
        font-family: 'Pacifico', cursive;
        font-size: clamp(2.6rem, 5vw, 4.2rem);
        line-height: 1.05;
        color: #7A8B52;
        margin-bottom: 4px;
    }
    .hero-title-bold {
        font-family: 'Poppins', sans-serif;
        font-size: clamp(2.4rem, 5vw, 4.4rem);
        line-height: 0.98;
        font-weight: 800;
        color: #4A3728;
        text-transform: uppercase;
        margin-bottom: 18px;
        word-wrap: break-word;
    }
    .hero-rating { display: flex; align-items: center; gap: 10px; margin-bottom: 18px; }
    .stars { color: #F4A623; font-size: 1rem; letter-spacing: 2px; }
    .rating-text { font-size: 0.9rem; color: #7b736d; font-weight: 500; }
    .hero-desc { font-size: 0.98rem; line-height: 1.9; color: #6f6761; max-width: 520px; margin-bottom: 28px; min-height: 56px; }
    .hero-actions { display: flex; align-items: center; gap: 16px; flex-wrap: wrap; }
    .btn-order {
        display: inline-flex; align-items: center; justify-content: center;
        padding: 15px 34px; border-radius: 999px; border: none;
        background: #F4A623; color: #fff; font-size: 0.95rem; font-weight: 700;
        cursor: pointer; box-shadow: 0 12px 24px rgba(244,166,35,0.28);
        transition: transform 0.25s ease, background 0.25s ease;
    }
    .btn-order:hover { background: #e39a1c; transform: translateY(-2px); }
    .btn-explore {
        display: inline-flex; align-items: center; justify-content: center;
        padding: 14px 30px; border-radius: 999px;
        border: 2px solid #7A8B52; color: #7A8B52; background: transparent;
        font-size: 0.95rem; font-weight: 700; cursor: pointer;
        transition: all 0.25s ease;
    }
    .btn-explore:hover { background: #7A8B52; color: #fff; }

    .wave-divider { display: block; width: 100%; height: 90px; margin-top: 10px; }
    .wave-divider path { fill: #ffffff; }

    /* Menu section */
    .menu-section { background: #fff; padding: 20px 0 60px; }
    .menu-section .container { width: min(1200px, calc(100% - 48px)); margin: 0 auto; }
    .section-head { text-align: center; margin-bottom: 24px; }
    .section-script { font-family: 'Pacifico', cursive; font-size: 2rem; color: #7A8B52; margin-bottom: 4px; }
    .section-title { font-size: clamp(1.8rem, 4vw, 2.8rem); font-weight: 800; color: #4A3728; text-transform: uppercase; }
    .section-sub { margin-top: 10px; color: #7a736d; font-size: 0.95rem; }

    .menu-toolbar {
        display: flex; align-items: center; justify-content: space-between; gap: 16px; margin: 24px 0 28px; flex-wrap: wrap;
    }
    .filter-pills { display: flex; gap: 10px; flex-wrap: wrap; }
    .filter-pill {
        padding: 10px 18px; border-radius: 999px; background: #f7f7f7; border: 1px solid #ece7e1;
        color: #6f6761; font-size: 0.84rem; font-weight: 600;
    }
    .filter-pill.is-active { background: #4A3728; color: #fff; border-color: #4A3728; }
    .carousel-controls { display: flex; gap: 10px; margin-left: auto; }
    .carousel-btn {
        width: 44px; height: 44px; border-radius: 50%; border: 1px solid #ddd5cd; background: #fff; color: #4A3728;
        font-size: 1.2rem; display: inline-flex; align-items: center; justify-content: center; cursor: pointer;
    }
    .carousel-btn:hover { background: #4A3728; color: #fff; border-color: #4A3728; }

    .menu-cards {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 28px;
    }
    .menu-card {
        position: relative;
        padding-top: 70px;
        cursor: pointer;
    }
    .menu-card-inner {
        border-radius: 28px;
        padding: 120px 24px 24px;
        min-height: 290px;
        box-shadow: 0 16px 34px rgba(74,55,40,0.08);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        position: relative;
    }
    .menu-card:hover .menu-card-inner { transform: translateY(-4px); box-shadow: 0 20px 40px rgba(74,55,40,0.12); }
    .menu-card.is-olive .menu-card-inner { background: #7A8B52; color: #fff; }
    .menu-card.is-yellow .menu-card-inner { background: #F4A623; color: #fff; }
    .card-photo-wrap {
        position: absolute;
        top: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 180px;
        height: 180px;
        border-radius: 50%;
        background: #fff;
        padding: 8px;
        box-shadow: 0 16px 30px rgba(74,55,40,0.14);
        z-index: 2;
    }
    .card-photo {
        width: 100%; height: 100%; border-radius: 50%; object-fit: cover; background: #efe9e3; display: block;
    }
    .card-photo-placeholder {
        width: 100%; height: 100%; border-radius: 50%; background: linear-gradient(145deg, #f2ece6, #ddd4cb);
        display: flex; align-items: center; justify-content: center; color: #a79d94; font-size: 0.85rem; text-align: center; padding: 16px;
    }
    .card-category { font-size: 0.74rem; font-weight: 700; letter-spacing: 0.14em; text-transform: uppercase; opacity: 0.85; margin-bottom: 8px; }
    .card-name { font-size: 1.35rem; font-weight: 800; line-height: 1.2; margin-bottom: 10px; min-height: 52px; }
    .card-desc { font-size: 0.86rem; line-height: 1.75; opacity: 0.92; margin-bottom: 18px; min-height: 66px; }
    .card-bottom { display: flex; align-items: flex-end; justify-content: space-between; gap: 14px; }
    .card-price-wrap { display: flex; flex-direction: column; gap: 2px; }
    .card-old-price { font-size: 0.82rem; text-decoration: line-through; opacity: 0.72; }
    .card-price { font-size: 1.2rem; font-weight: 800; }
    .card-order-btn {
        width: 46px; height: 46px; border-radius: 50%; border: none; background: rgba(255,255,255,0.25);
        color: #fff; display: inline-flex; align-items: center; justify-content: center; cursor: pointer;
        font-size: 1.1rem; flex-shrink: 0; backdrop-filter: blur(4px);
    }
    .card-order-btn:hover { background: rgba(255,255,255,0.38); }
    .menu-card.is-selected .menu-card-inner { outline: 3px solid #4A3728; outline-offset: 4px; }

    .empty-state { padding: 50px 20px; text-align: center; color: #7a736d; background: #f7f7f7; border-radius: 24px; }

    @media (max-width: 1000px) {
        .menu-cards { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 860px) {
        .hero-grid { grid-template-columns: 1fr; min-height: auto; gap: 10px; }
        .hero-visual { max-width: 520px; margin: 0 auto; width: 100%; }
        .hero-copy { text-align: left; }
    }
    @media (max-width: 640px) {
        .hero-wrap .container, .menu-section .container { width: min(1200px, calc(100% - 40px)); }
        .menu-cards { grid-template-columns: 1fr; }
        .hero-title-bold { font-size: 2.6rem; }
        .hero-title-script { font-size: 2.8rem; }
        .price-badge { width: 96px; height: 96px; right: 2%; top: 4%; }
        .price-badge strong { font-size: 0.9rem; }
        .btn-order, .btn-explore { width: 100%; }
        .hero-actions { flex-direction: column; align-items: stretch; }
        .menu-toolbar { flex-direction: column; align-items: flex-start; }
        .carousel-controls { margin-left: 0; }
    }
</style>
@endpush

@section('content')
<section class="hero-wrap">
    <div class="container">
        @if($featured)
            <div class="hero-grid">
                <div class="hero-visual">
                    <div class="hero-blob" aria-hidden="true"></div>
                    @if($featured['image'])
                        <img src="{{ $featured['image'] }}" alt="{{ $featured['name'] }}" class="hero-photo" id="heroPhoto">
                        <div class="hero-photo-placeholder" id="heroPhotoPlaceholder" style="display:none;">Foto menu belum tersedia</div>
                    @else
                        <img src="" alt="{{ $featured['name'] }}" class="hero-photo" id="heroPhoto" style="display:none;">
                        <div class="hero-photo-placeholder" id="heroPhotoPlaceholder">Foto menu belum tersedia</div>
                    @endif
                    <div class="price-badge">
                        <small>Harga</small>
                        <strong id="heroBadgePrice">{{ $featured['price_formatted'] }}</strong>
                    </div>
                </div>

                <div class="hero-copy">
                    <p class="hero-eyebrow" id="heroCategory">{{ $featured['category'] }}</p>
                    <h1 class="hero-title-script" id="heroScript">{{ $featured['script'] }}</h1>
                    <p class="hero-title-bold" id="heroBold">{{ $featured['bold'] }}</p>

                    <div class="hero-rating">
                        <span class="stars" aria-hidden="true">★★★★★</span>
                        <span class="rating-text">4.8/5 · Favorit pelanggan</span>
                    </div>

                    <p class="hero-desc" id="heroDesc">{{ $featured['description'] }}</p>

                    <div class="hero-actions">
                        <form id="heroOrderForm" action="{{ $featured['add_url'] }}" method="POST" style="margin:0; display:flex; gap:16px; flex-wrap:wrap; align-items:center;">
                            @csrf
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" name="redirect_to" value="cart" class="btn-explore">Masukkan ke Keranjang</button>
                            <button type="submit" name="redirect_to" value="checkout" class="btn-order">Pesan Sekarang</button>
                        </form>
                    </div>
                </div>
            </div>
        @else
            <div style="padding: 60px 0 40px; text-align:center;">
                <p class="hero-eyebrow">Dapur Cerita</p>
                <h1 class="hero-title-script">Menu</h1>
                <p class="hero-title-bold">Belum Tersedia</p>
                <p class="hero-desc" style="margin: 0 auto;">Belum ada menu yang bisa ditampilkan saat ini.</p>
            </div>
        @endif
    </div>

    <svg class="wave-divider" viewBox="0 0 1440 90" preserveAspectRatio="none" aria-hidden="true">
        <path d="M0,40 C120,80 240,90 360,72 C480,54 600,10 720,18 C840,26 960,68 1080,74 C1200,80 1320,52 1440,34 L1440,90 L0,90 Z"></path>
    </svg>
</section>

<section class="menu-section" id="menu-list">
    <div class="container">
        <div class="section-head">
            <p class="section-script">Pilihan Menu</p>
            <h2 class="section-title">Favorit Untukmu</h2>
            <p class="section-sub">Pilih menu favorit, lalu pesan langsung dengan mudah.</p>
        </div>

        <div class="menu-toolbar">
            <div class="filter-pills" aria-label="Filter kategori">
                <a href="{{ route('home', array_filter(['search' => request('search')])) }}#menu-list" class="filter-pill {{ request('category') ? '' : 'is-active' }}">Semua</a>
                @foreach($categories as $category)
                    <a href="{{ route('home', array_filter(['category' => $category->slug, 'search' => request('search')])) }}#menu-list" class="filter-pill {{ request('category') === $category->slug ? 'is-active' : '' }}">{{ $category->name }}</a>
                @endforeach
            </div>
            <div class="carousel-controls">
                <button type="button" class="carousel-btn" id="menuPrev" aria-label="Sebelumnya">‹</button>
                <button type="button" class="carousel-btn" id="menuNext" aria-label="Berikutnya">›</button>
            </div>
        </div>

        @if($items->isEmpty())
            <div class="empty-state">
                <p>Menu tidak ditemukan. Coba kategori lain.</p>
            </div>
        @else
            <div class="menu-cards" id="menuCards">
                @foreach($items as $i => $item)
                    <article class="menu-card {{ $item['accent'] === 'olive' ? 'is-olive' : 'is-yellow' }} {{ $i === 0 ? 'is-selected' : '' }}" data-index="{{ $i }}" tabindex="0">
                        <div class="card-photo-wrap">
                            @if($item['image'])
                                <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="card-photo" loading="lazy">
                            @else
                                <div class="card-photo-placeholder">Foto belum tersedia</div>
                            @endif
                        </div>
                        <div class="menu-card-inner">
                            <p class="card-category">{{ $item['category'] }}</p>
                            <h3 class="card-name">{{ $item['name'] }}</h3>
                            <p class="card-desc">{{ \Illuminate\Support\Str::limit($item['description'], 90) }}</p>
                            <div class="card-bottom">
                                <div class="card-price-wrap">
                                    <span class="card-old-price">{{ $item['old_price_formatted'] }}</span>
                                    <span class="card-price">{{ $item['price_formatted'] }}</span>
                                </div>
                                <form action="{{ $item['add_url'] }}" method="POST" style="margin:0;">
                                    @csrf
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="card-order-btn" aria-label="Pesan {{ $item['name'] }}">🛒</button>
                                </form>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</section>
@endsection

@push('scripts')
<script>
    (function () {
        const items = @json($items);
        if (!items.length) return;

        const cards = Array.from(document.querySelectorAll('.menu-card[data-index]'));
        const heroVisual = document.querySelector('.hero-visual');
        const heroPhoto = document.getElementById('heroPhoto');
        const heroPhotoPlaceholder = document.getElementById('heroPhotoPlaceholder');
        const heroBadgePrice = document.getElementById('heroBadgePrice');
        const heroCategory = document.getElementById('heroCategory');
        const heroScript = document.getElementById('heroScript');
        const heroBold = document.getElementById('heroBold');
        const heroDesc = document.getElementById('heroDesc');
        const heroOrderForm = document.getElementById('heroOrderForm');
        const prev = document.getElementById('menuPrev');
        const next = document.getElementById('menuNext');

        let current = 0;
        let timer = null;
        const intervalMs = 2000;

        function apply(index) {
            const item = items[index];
            if (!item) return;
            current = index;

            if (heroPhoto && heroPhotoPlaceholder) {
                if (item.image) {
                    heroPhoto.src = item.image;
                    heroPhoto.alt = item.name;
                    heroPhoto.style.display = 'block';
                    heroPhotoPlaceholder.style.display = 'none';
                } else {
                    heroPhoto.src = '';
                    heroPhoto.style.display = 'none';
                    heroPhotoPlaceholder.style.display = 'flex';
                }
            }
            if (heroBadgePrice) heroBadgePrice.textContent = item.price_formatted;
            if (heroCategory) heroCategory.textContent = item.category;
            if (heroScript) heroScript.textContent = item.script;
            if (heroBold) heroBold.textContent = item.bold;
            if (heroDesc) heroDesc.textContent = item.description;
            if (heroOrderForm) heroOrderForm.action = item.add_url;
            cards.forEach((card, i) => card.classList.toggle('is-selected', i === index));
        }

        function showMenu(index, animate) {
            const nextIndex = (index + items.length) % items.length;
            if (!animate || !heroVisual) {
                apply(nextIndex);
                return;
            }
            heroVisual.classList.add('is-swapping');
            setTimeout(() => {
                apply(nextIndex);
                heroVisual.classList.remove('is-swapping');
            }, 140);
        }

        function startAuto() {
            stopAuto();
            if (items.length <= 1) return;
            timer = setInterval(() => showMenu(current + 1, true), intervalMs);
        }
        function stopAuto() {
            if (timer) { clearInterval(timer); timer = null; }
        }

        cards.forEach((card) => {
            card.addEventListener('click', (e) => {
                if (e.target.closest('form')) return;
                stopAuto();
                showMenu(Number(card.dataset.index), true);
                startAuto();
            });
            card.addEventListener('keydown', (e) => {
                if (e.key === 'Enter' || e.key === ' ') {
                    if (e.target.closest('form')) return;
                    e.preventDefault();
                    stopAuto();
                    showMenu(Number(card.dataset.index), true);
                    startAuto();
                }
            });
        });

        prev?.addEventListener('click', () => { stopAuto(); showMenu(current - 1, true); startAuto(); });
        next?.addEventListener('click', () => { stopAuto(); showMenu(current + 1, true); startAuto(); });

        heroVisual?.addEventListener('mouseenter', stopAuto);
        heroVisual?.addEventListener('mouseleave', startAuto);
        heroOrderForm?.addEventListener('focusin', stopAuto);
        heroOrderForm?.addEventListener('focusout', startAuto);

        apply(0);
        startAuto();
    })();
</script>
@endpush