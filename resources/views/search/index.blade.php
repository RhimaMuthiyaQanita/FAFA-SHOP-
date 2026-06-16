@extends('layouts.app')

@section('title', 'Cari — Fafa Shop')

@section('content')

<div style="max-width:1440px; margin:0 auto; padding:40px 120px;">

    {{-- SEARCH BAR + AUTOCOMPLETE --}}
    <div style="margin-bottom:32px; position:relative; max-width:800px;">
        <form action="{{ route('search') }}" method="GET" id="search-form"
            style="display:flex; align-items:center; border:1px solid #9c9c9c; border-radius:38px; padding:8px 20px; gap:8px; background:white;">
            <input id="search-input" name="q" placeholder="Masukkan pencarian produk disini" value="{{ $keyword }}"
                autocomplete="off"
                style="border:none; outline:none; font-size:1rem; width:100%; font-family:'Mulish',sans-serif; color:#333;"
                oninput="handleInput(this.value)"
                onfocus="handleFocus()">
            <button type="submit"
                style="background:none; border:none; cursor:pointer; display:flex; align-items:center;">
                <span class="material-symbols-outlined" style="color:#942A59;">search</span>
            </button>
        </form>

        {{-- DROPDOWN AUTOCOMPLETE --}}
        <div id="autocomplete-dropdown"
            style="display:none; position:absolute; top:100%; left:0; right:0; background:white; border:1px solid #eee; border-radius:12px; box-shadow:0 4px 20px rgba(0,0,0,.1); z-index:100; margin-top:8px; overflow:hidden;">

            {{-- Riwayat Pencarian --}}
            <div id="history-section">
                @if($histories->count() > 0)
                <div style="padding:16px 20px 8px;">
                    <p style="font-size:.8rem; color:#747474; margin:0; font-weight:600; letter-spacing:.5px;">PENCARIAN TERAKHIR</p>
                </div>
                <div style="padding:0 12px 12px; display:flex; flex-wrap:wrap; gap:8px;">
                    @foreach($histories as $history)
                    <a href="{{ route('search', ['q' => $history]) }}"
                        style="background:#f0f0f0; color:#333; padding:6px 16px; border-radius:62px; font-size:.875rem; text-decoration:none; display:inline-block;">
                        {{ $history }}
                    </a>
                    @endforeach
                </div>
                <div style="height:1px; background:#f0f0f0; margin:4px 0;"></div>
                @endif
            </div>

            {{-- Rekomendasi Autocomplete --}}
            <div id="suggestions-section" style="display:none;">
                <div style="padding:16px 20px 8px;">
                    <p style="font-size:.8rem; color:#747474; margin:0; font-weight:600; letter-spacing:.5px;">REKOMENDASI</p>
                </div>
                <div id="suggestions-list" style="padding:0 0 8px;"></div>
            </div>
        </div>
    </div>

    {{-- HASIL PENCARIAN --}}
    @if($keyword)
    <div style="margin-bottom:24px;">
        <h2 style="font-weight:800; font-size:1.5rem; color:#181818; margin:0 0 4px;">
            Hasil pencarian: "{{ $keyword }}"
        </h2>
        <p style="color:#747474; font-size:.9rem; margin:0;">
            {{ $products->total() }} produk ditemukan
        </p>
    </div>

    @if($products->count() > 0)
    <div style="display:grid; grid-template-columns:repeat(3, 270px); gap:26px; justify-content:start;">
        @foreach($products as $product)
        <div style="position:relative;">
            <a href="{{ route('products.show', $product->slug) }}" style="display:block; text-decoration:none; color:inherit;">
                <div style="background:white; border-radius:4px; overflow:hidden;">
                    <div style="background:#F5F1EA; height:250px; position:relative; overflow:hidden;">
                        <img src="{{ $product->primary_image_url }}" alt="{{ $product->name }}"
                            style="width:100%; height:100%; object-fit:cover;">
                        <div style="position:absolute; top:12px; left:12px; background:#DD2A6F; color:white; font-size:.75rem; font-weight:700; padding:4px 12px; border-radius:4px;">
                            -40%
                        </div>
                    </div>
                    <div style="padding:12px 0 8px;">
                        <p style="font-size:1rem; font-weight:500; color:#181818; margin:0 0 6px;">
                            {{ $product->name }}
                        </p>
                        <div style="display:flex; align-items:center; gap:12px; margin-bottom:4px;">
                            <span style="font-size:1rem; color:#D78F36; font-weight:500;">
                                Rp. {{ number_format($product->price, 0, ',', '.') }}
                            </span>
                            <span style="font-size:1rem; color:#000; text-decoration:line-through; opacity:.5;">
                                Rp. {{ number_format($product->price_max, 0, ',', '.') }}
                            </span>
                        </div>
                        <p style="font-size:.875rem; color:#000; opacity:.5; margin:0;">5 terjual</p>
                    </div>
                </div>
            </a>

            @auth
            <button onclick="toggleWishlist({{ $product->id }}, this)"
                style="position:absolute; top:12px; right:12px; background:white; border:none; border-radius:50%; width:34px; height:34px; cursor:pointer; display:flex; align-items:center; justify-content:center; box-shadow:0 2px 6px rgba(0,0,0,.15); z-index:10;">
                🤍
            </button>
            @else
            <a href="{{ route('login') }}"
                style="position:absolute; top:12px; right:12px; background:white; border-radius:50%; width:34px; height:34px; display:flex; align-items:center; justify-content:center; box-shadow:0 2px 6px rgba(0,0,0,.15); text-decoration:none; z-index:10;">
                🤍
            </a>
            @endauth
        </div>
        @endforeach
    </div>

    <div style="margin-top:32px; display:flex; justify-content:center;">
        {{ $products->links() }}
    </div>

    @else
    <div style="text-align:center; padding:80px; color:#747474;">
        <p style="font-size:1.2rem; margin:0 0 8px;">Produk tidak ditemukan</p>
        <p style="font-size:.9rem; margin:0;">Coba kata kunci lain</p>
    </div>
    @endif
    @endif

</div>

@push('scripts')
<script>
let debounceTimer;

function handleFocus() {
    const dropdown = document.getElementById('autocomplete-dropdown');
    const input = document.getElementById('search-input');
    if (input.value.length === 0) {
        dropdown.style.display = 'block';
        document.getElementById('history-section').style.display = 'block';
        document.getElementById('suggestions-section').style.display = 'none';
    }
}

function handleInput(value) {
    const dropdown = document.getElementById('autocomplete-dropdown');
    const historySection = document.getElementById('history-section');
    const suggestionsSection = document.getElementById('suggestions-section');

    if (value.length === 0) {
        historySection.style.display = 'block';
        suggestionsSection.style.display = 'none';
        dropdown.style.display = 'block';
        return;
    }

    dropdown.style.display = 'block';
    historySection.style.display = 'none';

    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(() => {
        fetch(`/cari?q=${encodeURIComponent(value)}&ajax=1`, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(r => r.json())
        .then(data => {
            const list = document.getElementById('suggestions-list');
            if (data.length > 0) {
                suggestionsSection.style.display = 'block';
                list.innerHTML = data.map(item => `
                    <a href="/produk/${item.slug}"
                        style="display:flex; align-items:center; gap:12px; padding:10px 20px; text-decoration:none; color:#181818; transition:background .15s;"
                        onmouseover="this.style.background='#f9f9f9'" onmouseout="this.style.background='white'">
                        <span class="material-symbols-outlined" style="color:#747474; font-size:1.1rem;">search</span>
                        <span style="font-size:.9rem;">${item.name}</span>
                    </a>
                `).join('');
            } else {
                suggestionsSection.style.display = 'none';
            }
        });
    }, 300);
}

document.addEventListener('click', function(e) {
    const dropdown = document.getElementById('autocomplete-dropdown');
    const form = document.getElementById('search-form');
    if (!form.contains(e.target) && !dropdown.contains(e.target)) {
        dropdown.style.display = 'none';
    }
});

function toggleWishlist(productId, btn) {
    fetch(`/wishlist/${productId}`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json',
        }
    })
    .then(r => r.json())
    .then(data => {
        btn.innerHTML = data.added ? '❤️' : '🤍';
    });
}
</script>
@endpush

@endsection
