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
        $oldPrice = (int) round($menu->price * 1.2);
        $badges = ['Favorit', 'Isi ayam', 'Kukus hangat', 'Teman santai', 'Pilihan'];
        $tones = ['olive','yellow','ink','soft'];
        return [
            'id' => $menu->id,
            'name' => $name,
            'category' => $menu->category->name ?? 'Menu',
            'category_slug' => $menu->category->slug ?? '',
            'description' => $menu->description ?: 'Dibuat segar dengan bahan pilihan, pas untuk teman santai.',
            'price' => (int) $menu->price,
            'price_formatted' => 'Rp ' . number_format($menu->price, 0, ',', '.'),
            'old_price_formatted' => 'Rp ' . number_format($oldPrice, 0, ',', '.'),
            'image' => $image,
            'add_url' => route('cart.add', $menu->id),
            'badge' => $badges[$index % count($badges)],
            'tone' => $tones[$index % count($tones)],
        ];
    });
    $featured = $items->first();
@endphp

@push('styles')
<style>
    .hero { position:relative; height:640px; max-width:1280px; margin:0 auto; overflow:hidden; }
    .hero-title { position:absolute; top:0; left:0; width:100%; text-align:center; white-space:nowrap; font:800 176px/1.2 var(--font-display); letter-spacing:-.045em; color:var(--color-olive); pointer-events:none; }
    .hero-shadow { position:absolute; left:410px; top:500px; width:460px; height:44px; border-radius:50%; background:radial-gradient(closest-side,rgba(74,55,40,.28),rgba(74,55,40,0)); pointer-events:none; }
    .hero-shot { position:absolute; left:390px; top:128px; width:500px; height:500px; border-radius:50%; object-fit:cover; border:10px solid var(--color-surface); box-shadow:0 18px 40px rgba(74,55,40,.28); transition:opacity .22s,transform .3s; background:#efe9e3; }
    .hero-shot.placeholder { display:flex; align-items:center; justify-content:center; color:#a79d94; font-size:16px; text-align:center; padding:24px; }
    .swap .hero-shot { opacity:0; transform:rotate(-20deg) scale(.92); }
    .hero-badge { position:absolute; left:832px; top:168px; width:136px; height:136px; background:var(--color-ink); color:var(--color-surface); display:flex; align-items:center; justify-content:center; text-align:center; clip-path:polygon(50% 0,59% 11%,73% 5%,77% 19%,92% 19%,89% 34%,100% 43%,91% 54%,98% 68%,84% 72%,83% 88%,68% 85%,59% 98%,48% 89%,35% 98%,29% 84%,13% 86%,14% 71%,1% 64%,10% 52%,0 39%,13% 32%,9% 17%,25% 17%,30% 3%,42% 11%); z-index:2; }
    .hero-badge span { font:800 21px/1.1 var(--font-display); transform:rotate(12deg); max-width:100px; display:block; }
    .hero-info { position:absolute; left:40px; top:430px; width:310px; transition:opacity .22s; }
    .swap .hero-info, .swap .hero-badge span { opacity:0; }
    .hero-info .name { font:800 27px/1.2 var(--font-display); }
    .hero-info .price { font:800 27px/1.3 var(--font-display); color:var(--color-olive); margin-bottom:6px; }
    .hero-info .desc { font-size:15px; line-height:1.6; min-height:48px; }
    .hero-info .rating { margin-top:8px; font-size:13px; color:var(--color-ink-soft); }
    .hero-info .stars { color:var(--color-yellow); letter-spacing:2px; }
    .hero-cta { position:absolute; right:40px; top:440px; display:flex; flex-direction:column; align-items:flex-end; gap:12px; z-index:3; }
    .btn-pill { display:inline-flex; align-items:center; justify-content:center; padding:11px 20px; border-radius:999px; border:1px solid transparent; font:600 14px/1.6 var(--font-body); white-space:nowrap; background:var(--color-ink); color:var(--color-surface); cursor:pointer; }
    .btn-pill.soft { background:var(--color-surface); border-color:var(--color-line); color:var(--color-ink); }
    .btn-pill.yellow { background:var(--color-yellow); color:var(--color-ink); font-weight:700; }
    .arrow { position:absolute; top:346px; width:60px; height:60px; border-radius:50%; border:1.5px solid var(--color-ink); background:var(--color-surface); color:var(--color-ink); font:600 30px/1 var(--font-body); cursor:pointer; z-index:3; }
    .arrow:hover { background:var(--color-ink); color:var(--color-surface); }
    .arrow.prev { left:40px; } .arrow.next { right:40px; }
    .bands { position:relative; height:150px; overflow:hidden; }
    .band { position:absolute; left:-60px; width:1400px; height:66px; display:flex; align-items:center; gap:26px; white-space:nowrap; font-family:var(--font-display); font-size:27px; font-weight:800; text-transform:uppercase; padding-left:30px; }
    .band i { font-style:normal; font-size:20px; }
    .band { overflow:hidden; padding-left:0; }
    .track,.set { display:flex; flex:none; align-items:center; gap:26px; }
    .track { gap:0; animation:run 70s linear infinite; }
    .set { padding-right:26px; }
    .band+.band .track { animation-direction:reverse; }
    @keyframes run { to { transform:translateX(-50%); } }
    @media (prefers-reduced-motion:reduce) { .track { animation:none; } }
    .menu-wrap { padding:44px 40px 56px; max-width:1280px; margin:0 auto; }
    .menu-head { display:flex; justify-content:space-between; align-items:center; margin-bottom:40px; gap:20px; flex-wrap:wrap; }
    .menu-head-left { display:flex; align-items:center; gap:16px; }
    .menu-head h2 { font:800 68px/1.1 var(--font-display); letter-spacing:-.035em; }
    .menu-count { padding:6px 14px; border-radius:999px; background:var(--color-yellow); font-size:14px; font-weight:700; transform:rotate(-5deg); }
    .pills { display:flex; gap:8px; flex-wrap:wrap; }
    .pill { padding:9px 17px; border-radius:999px; border:1.5px solid var(--color-ink); font-size:13px; font-weight:600; color:var(--color-ink); background:transparent; }
    .pill.active { background:var(--color-ink); color:var(--color-surface); }
    .menu-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:24px; align-items:start; }
    .menu-grid > :nth-child(2) { margin-top:36px; }
    .menu-grid > :nth-child(3) { margin-top:8px; }
    .menu-grid > :nth-child(4) { margin-top:44px; }
    .lc{position:relative;width:100%;padding:12px 12px 18px;border-radius:22px;background:var(--color-olive);color:var(--color-surface);font-family:var(--font-body)}
    .lc p,.lc h3{margin:0}
    .lc[data-tone="yellow"]{background:var(--color-yellow);color:var(--color-ink)}
    .lc[data-tone="ink"]{background:var(--color-ink)}
    .lc[data-tone="soft"]{background:var(--color-yellow-soft);color:var(--color-ink)}
    .lc .ph{height:230px;border-radius:14px;overflow:hidden;background:var(--color-surface);margin-bottom:16px}
    .lc .ph img{width:100%;height:100%;object-fit:cover;display:block}
    .lc .ph-empty{width:100%;height:100%;display:flex;align-items:center;justify-content:center;color:#a79d94;font-size:13px;background:#efe9e3}
    .lc .st{position:absolute;top:-16px;right:-12px;width:82px;height:82px;display:flex;align-items:center;justify-content:center;text-align:center;background:var(--color-ink);color:var(--color-surface);clip-path:polygon(50% 0,59% 11%,73% 5%,77% 19%,92% 19%,89% 34%,100% 43%,91% 54%,98% 68%,84% 72%,83% 88%,68% 85%,59% 98%,48% 89%,35% 98%,29% 84%,13% 86%,14% 71%,1% 64%,10% 52%,0 39%,13% 32%,9% 17%,25% 17%,30% 3%,42% 11%)}
    .lc .st b{font:700 13px/1.15 var(--font-display);transform:rotate(12deg);max-width:60px}
    .lc[data-tone="ink"] .st{background:var(--color-yellow);color:var(--color-ink)}
    .lc .rt{font-size:12px;letter-spacing:2px;margin:0 6px 6px}
    .lc h3{margin:0 6px 8px;font:800 25px/1.1 var(--font-display);letter-spacing:-.01em}
    .lc .d{margin:0 6px 16px;font-size:13px;line-height:1.55;min-height:40px;opacity:.9}
    .lc .b{display:flex;justify-content:space-between;align-items:flex-end;margin:0 6px;gap:10px}
    .lc strong{display:block;font:800 20px/1.3 var(--font-display)}
    .lc s{display:block;font-size:12px;opacity:.75}
    .lc .add{padding:10px 16px;border-radius:999px;background:var(--color-ink);color:var(--color-surface);font-size:13px;font-weight:600;border:0;cursor:pointer}
    .lc[data-tone="ink"] .add{background:var(--color-yellow);color:var(--color-ink)}
    .lc .add:hover{transform:translateY(-1px)}
    .empty { padding:40px 20px; text-align:center; color:var(--color-ink-soft); background:var(--color-surface); border:1px solid var(--color-line); border-radius:20px; }
    @media (max-width: 1100px) {
        .hero { height:auto; padding:20px 24px 0; max-width:100%; }
        .hero-title { position:static; font-size:96px; white-space:normal; margin-bottom:10px; line-height:1; }
        .hero-shot { position:relative; left:auto; top:auto; width:min(420px,78vw); height:auto; aspect-ratio:1; margin:0 auto; display:block; }
        .hero-badge { left:auto; right:12%; top:210px; width:120px; height:120px; }
        .hero-info { position:static; width:auto; max-width:520px; margin-top:24px; }
        .hero-cta { position:static; align-items:flex-start; margin-top:18px; }
        .hero-cta form { align-items:flex-start !important; }
        .arrow { top:340px; width:54px; height:54px; }
        .arrow.prev { left:16px; } .arrow.next { right:16px; }
        .menu-wrap { padding:40px 24px 48px; }
        .menu-grid { grid-template-columns:repeat(2,1fr); gap:20px; }
        .menu-grid > :nth-child(n) { margin-top:0; }
        .menu-head h2 { font-size:52px; }
    }
    @media (max-width: 700px) {
        .hero { padding:16px 16px 0; }
        .hero-title { font-size:58px; margin-bottom:8px; }
        .hero-shot { width:min(320px,82vw); border-width:8px; }
        .hero-badge { width:96px; height:96px; top:150px; right:4%; }
        .hero-badge span { font-size:15px; max-width:72px; }
        .hero-info .name { font-size:24px; }
        .hero-info .price { font-size:24px; }
        .hero-info .desc { font-size:14px; min-height:0; }
        .hero-cta, .hero-cta form { width:100%; align-items:stretch !important; }
        .btn-pill { width:100%; }
        .arrow { width:46px; height:46px; top:250px; font-size:26px; }
        .arrow.prev{left:6px;} .arrow.next{right:6px;}
        .bands { height:120px; }
        .band { font-size:20px; height:56px; gap:18px; }
        .menu-wrap { padding:28px 16px 40px; }
        .menu-head { margin-bottom:24px; gap:14px; }
        .menu-head-left { gap:10px; flex-wrap:wrap; }
        .menu-head h2 { font-size:42px; }
        .menu-count { font-size:12px; }
        .pills { width:100%; overflow-x:auto; flex-wrap:nowrap; white-space:nowrap; padding-bottom:4px; -webkit-overflow-scrolling:touch; }
        .pills::-webkit-scrollbar{display:none}
        .menu-grid { grid-template-columns:1fr; gap:20px; }
        .lc .ph { height:210px; }
    }
</style>
@endpush

@section('content')
<section class="hero {{ $items->count() ? '' : '' }}" id="hero">
    <h1 class="hero-title">Super Renyah</h1>
    <div class="hero-shadow" aria-hidden="true"></div>
    @if($featured && $featured['image'])
        <img class="hero-shot" id="heroShot" src="{{ $featured['image'] }}" alt="{{ $featured['name'] }}">
    @elseif($featured)
        <div class="hero-shot placeholder" id="heroShotPlaceholder">Foto menu belum tersedia</div>
        <img class="hero-shot" id="heroShot" src="" alt="" style="display:none;">
    @else
        <div class="hero-shot placeholder">Belum ada menu</div>
    @endif
    <div class="hero-badge"><span id="heroBadge">{{ $featured['badge'] ?? 'Enak!' }}</span></div>
    @if($items->count() > 1)
        <button class="arrow prev" id="heroPrev" type="button" aria-label="Produk sebelumnya">‹</button>
        <button class="arrow next" id="heroNext" type="button" aria-label="Produk berikutnya">›</button>
    @endif
    <div class="hero-info">
        <p class="name" id="heroName">{{ $featured['name'] ?? 'Menu Dapur Cerita' }}</p>
        <p class="price" id="heroPrice">{{ $featured['price_formatted'] ?? '' }}</p>
        <p class="desc" id="heroDesc">{{ $featured['description'] ?? 'Pilih menu favoritmu.' }}</p>
        <p class="rating"><span class="stars">★★★★★</span> 4.8/5 · Favorit pelanggan</p>
    </div>
    <div class="hero-cta">
        @if($featured)
            <form id="heroOrderForm" action="{{ $featured['add_url'] }}" method="POST" style="display:flex;flex-direction:column;align-items:flex-end;gap:12px;">
                @csrf
                <input type="hidden" name="quantity" value="1">
                <button type="submit" name="redirect_to" value="checkout" class="btn-pill">Pesan Sekarang</button>
                <button type="submit" name="redirect_to" value="cart" class="btn-pill soft">Masukkan ke Keranjang</button>
            </form>
        @endif
    </div>
</section>

<div class="bands" aria-hidden="true">
    <div class="band" style="top:36px;transform:rotate(2.6deg);background:var(--color-yellow);color:var(--color-ink)"><span>Gurih</span><i>✶</i><span>Renyah</span><i>✶</i><span>Lumer</span><i>✶</i><span>Hangat</span><i>✶</i><span>Pedas &amp; Gurih</span><i>✶</i><span>Street Food</span><i>✶</i><span>Gurih</span><i>✶</i><span>Renyah</span></div>
    <div class="band" style="top:44px;transform:rotate(-2.6deg);background:var(--color-ink);color:var(--color-surface)"><span>Risol</span><i style="color:var(--color-yellow)">✶</i><span>Dimsum</span><i style="color:var(--color-yellow)">✶</i><span>Chikuwa</span><i style="color:var(--color-yellow)">✶</i><span>Jajanan Kekinian</span><i style="color:var(--color-yellow)">✶</i><span>Dibuat Segar</span><i style="color:var(--color-yellow)">✶</i><span>Risol</span><i style="color:var(--color-yellow)">✶</i><span>Dimsum</span></div>
</div>

<section class="menu-wrap" id="menu-list">
    <div class="menu-head">
        <div class="menu-head-left">
            <h2>Pilihan Menu</h2>
            <span class="menu-count">{{ $items->count() }} menu</span>
        </div>
        <div class="pills">
            <a href="{{ route('home', array_filter(['search' => request('search')])) }}#menu-list" class="pill {{ request('category') ? '' : 'active' }}">Semua</a>
            @foreach($categories as $category)
                <a href="{{ route('home', array_filter(['category' => $category->slug, 'search' => request('search')])) }}#menu-list" class="pill {{ request('category') === $category->slug ? 'active' : '' }}">{{ $category->name }}</a>
            @endforeach
        </div>
    </div>

    @if($items->isEmpty())
        <div class="empty"><p>Menu tidak ditemukan. Coba kategori lain.</p></div>
    @else
        <div class="menu-grid">
            @foreach($items as $i => $item)
                <div>
                    <article class="lc" data-tone="{{ $item['tone'] }}">
                        <div class="ph">
                            @if($item['image'])
                                <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" loading="lazy">
                            @else
                                <div class="ph-empty">Foto belum tersedia</div>
                            @endif
                        </div>
                        <span class="st"><b>{{ $item['badge'] }}</b></span>
                        <p class="rt">★★★★★</p>
                        <h3>{{ $item['name'] }}</h3>
                        <p class="d">{{ \Illuminate\Support\Str::limit($item['description'], 90) }}</p>
                        <div class="b">
                            <div>
                                <strong>{{ $item['price_formatted'] }}</strong>
                                <s>{{ $item['old_price_formatted'] }}</s>
                            </div>
                            <form action="{{ $item['add_url'] }}" method="POST" style="margin:0">
                                @csrf
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="add">Tambah +</button>
                            </form>
                        </div>
                    </article>
                </div>
            @endforeach
        </div>
    @endif
</section>
@endsection

@push('scripts')
<script>
(function(){
    const items = @json($items);
    if (!items.length) return;
    let cur = 0, timer;
    const hero = document.getElementById('hero');
    const shot = document.getElementById('heroShot');
    const shotPh = document.getElementById('heroShotPlaceholder');
    const name = document.getElementById('heroName');
    const price = document.getElementById('heroPrice');
    const desc = document.getElementById('heroDesc');
    const badge = document.getElementById('heroBadge');
    const form = document.getElementById('heroOrderForm');
    function apply(i){
        cur = (i + items.length) % items.length;
        const p = items[cur];
        if (shot && shotPh) {
            if (p.image) { shot.src = p.image; shot.alt = p.name; shot.style.display='block'; shotPh.style.display='none'; }
            else { shot.style.display='none'; shotPh.style.display='flex'; }
        } else if (shot) {
            if (p.image) { shot.src = p.image; shot.alt = p.name; shot.style.display='block'; }
            else { shot.style.display='none'; if(shotPh) shotPh.style.display='flex'; }
        }
        if(name) name.textContent = p.name;
        if(price) price.textContent = p.price_formatted;
        if(desc) desc.textContent = p.description;
        if(badge) badge.textContent = p.badge || 'Favorit';
        if(form) form.action = p.add_url;
    }
    function go(i){
        hero.classList.add('swap');
        clearTimeout(timer);
        timer = setTimeout(function(){ apply(i); hero.classList.remove('swap'); }, 220);
    }
    document.getElementById('heroPrev')?.addEventListener('click', ()=>go(cur-1));
    document.getElementById('heroNext')?.addEventListener('click', ()=>go(cur+1));
    document.addEventListener('keydown', (e)=>{ if(e.key==='ArrowLeft') go(cur-1); if(e.key==='ArrowRight') go(cur+1); });
    items.forEach(p=>{ if(p.image){ const im=new Image(); im.src=p.image; } });
    apply(0);
})();
document.querySelectorAll('.band').forEach(function(b){
    if(b.querySelector('.track')) return;
    var h=b.innerHTML+b.querySelector('i').outerHTML, s='<div class="set">'+h+h+'</div>';
    b.innerHTML='<div class="track">'+s+s+'</div>';
});
</script>
@endpush

