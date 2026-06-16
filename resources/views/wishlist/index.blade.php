@extends('layouts.app')

@section('title', 'Wish List — Fafa Shop')

@section('content')

<div style="max-width:1440px; margin:0 auto; padding:40px 120px;">

    <div style="display:flex; gap:32px;">

        {{-- SIDEBAR FILTER --}}
        <div style="width:295px; flex-shrink:0; background:white; border:1px solid #eee; border-radius:8px; padding:20px 24px;">
            <form method="GET" action="{{ route('wishlist.index') }}">

                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px; padding-bottom:16px; border-bottom:1px solid #eee;">
                    <span style="font-weight:700; font-size:1rem;">Filter</span>
                    <span style="color:#747474;">⊟</span>
                </div>

                {{-- Jenis Produk --}}
                <div style="margin-bottom:16px; padding-bottom:16px; border-bottom:1px solid #eee;">
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
                        <span style="font-weight:700; font-size:.9rem;">Jenis Produk</span>
                        <span>∧</span>
                    </div>
                    <div style="display:flex; flex-direction:column; gap:8px;">
                        <label style="display:flex; align-items:center; gap:8px; font-size:.875rem; cursor:pointer; padding:6px 0;">
                            <input type="radio" name="type" value="hijab"
                                {{ request('type') == 'hijab' ? 'checked' : '' }}
                                style="width:16px; height:16px; accent-color:#942A59;">
                            Hijab
                        </label>
                        <label style="display:flex; align-items:center; gap:8px; font-size:.875rem; cursor:pointer; padding:6px 0;">
                            <input type="radio" name="type" value="buket"
                                {{ request('type') == 'buket' ? 'checked' : '' }}
                                style="width:16px; height:16px; accent-color:#942A59;">
                            Buket Bunga
                        </label>
                    </div>
                </div>

                {{-- Lainnya --}}
                <div style="margin-bottom:16px; padding-bottom:16px; border-bottom:1px solid #eee;">
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
                        <span style="font-weight:700; font-size:.9rem;">Lainnya</span>
                        <span>∧</span>
                    </div>
                    <div style="display:flex; flex-direction:column; gap:8px;">
                        <button type="submit" name="sort" value="price_high"
                            style="background:{{ request('sort') == 'price_high' ? '#942A59' : 'white' }}; color:{{ request('sort') == 'price_high' ? 'white' : '#333' }}; border:1px solid #ddd; padding:8px 16px; border-radius:6px; cursor:pointer; font-size:.875rem; text-align:left; font-family:'Mulish',sans-serif;">
                            Harga tertinggi
                        </button>
                        <button type="submit" name="sort" value="price_low"
                            style="background:{{ request('sort') == 'price_low' ? '#942A59' : 'white' }}; color:{{ request('sort') == 'price_low' ? 'white' : '#333' }}; border:1px solid #ddd; padding:8px 16px; border-radius:6px; cursor:pointer; font-size:.875rem; text-align:left; font-family:'Mulish',sans-serif;">
                            Harga termurah
                        </button>
                    </div>
                </div>

                <button type="submit"
                    style="background:#942A59; color:white; border:none; padding:12px; border-radius:6px; cursor:pointer; font-weight:700; font-size:.875rem; width:100%; font-family:'Mulish',sans-serif;">
                    Terapkan filter
                </button>

            </form>
        </div>

        {{-- WISHLIST CONTENT --}}
        <div style="flex:1;">
            <div style="margin-bottom:24px;">
                <h2 style="font-weight:800; font-size:1.5rem; color:#181818; margin:0 0 4px;">Wish List</h2>
                <p style="color:#747474; font-size:.9rem; margin:0;">Semua produk yang kamu sukai</p>
            </div>

            @forelse($wishlists as $wishlist)
            <div style="display:flex; gap:16px; padding:16px 0; border-bottom:1px solid #eee; align-items:center;">

                {{-- Foto --}}
                <div style="width:120px; height:120px; background:#F5F1EA; border-radius:4px; overflow:hidden; flex-shrink:0; position:relative;">
                    <img src="{{ $wishlist->product->primary_image_url }}" alt="{{ $wishlist->product->name }}"
                        style="width:100%; height:100%; object-fit:cover;">
                    <button onclick="removeWishlist({{ $wishlist->product->id }}, this)"
                        style="position:absolute; top:6px; right:6px; background:white; border:none; border-radius:50%; width:28px; height:28px; cursor:pointer; display:flex; align-items:center; justify-content:center; box-shadow:0 2px 6px rgba(0,0,0,.15);">
                        ❤️
                    </button>
                </div>

                {{-- Info --}}
                <div style="flex:1;">
                    <p style="font-size:.875rem; color:#747474; margin:0 0 4px;">{{ $wishlist->product->category->name }}</p>
                    <p style="font-weight:700; font-size:1rem; color:#181818; margin:0 0 8px;">{{ $wishlist->product->name }}</p>
                    <p style="font-size:.875rem; color:#942A59; font-weight:700; margin:0 0 4px;">
                        Rp. {{ number_format($wishlist->product->price, 0, ',', '.') }}
                        <span style="color:#999; text-decoration:line-through; font-weight:400; margin-left:8px;">
                            Rp. {{ number_format($wishlist->product->price_max, 0, ',', '.') }}
                        </span>
                    </p>
                    <p style="font-size:.8rem; color:#747474; margin:0;">{{ $wishlist->product->description }}</p>
                </div>

                {{-- Aksi --}}
                <div style="display:flex; flex-direction:column; gap:8px; align-items:flex-end;">
                    <a href="{{ route('products.show', $wishlist->product->slug) }}"
                        style="background:none; border:1px solid #ddd; padding:8px 20px; border-radius:6px; font-size:.85rem; color:#333; text-decoration:none;">
                        <span class="material-symbols-outlined" style="font-size:1rem; vertical-align:middle;">visibility</span>
                    </a>
                </div>

            </div>
            @empty
            <div style="text-align:center; padding:80px; color:#747474;">
                <p style="font-size:1.2rem; margin:0 0 8px;">Belum ada produk di Wish List</p>
                <a href="{{ route('home') }}" class="btn-pink" style="margin-top:16px;">Mulai Belanja</a>
            </div>
            @endforelse

            {{-- PAGINATION --}}
            @if($wishlists->count() > 0)
            <div style="margin-top:32px; display:flex; justify-content:center;">
                {{ $wishlists->links() }}
            </div>
            @endif
        </div>
    </div>
</div>

@push('scripts')
<script>
function removeWishlist(productId, btn) {
    fetch(`/wishlist/${productId}`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json',
        }
    })
    .then(r => r.json())
    .then(data => {
        if (!data.added) {
            btn.closest('[style*="display:flex"]').remove();
        }
    });
}
</script>
@endpush

@endsection
