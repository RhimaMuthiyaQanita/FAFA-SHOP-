@extends('layouts.app')

@section('title', $category->name . ' — Fafa Shop')

@section('content')

<div style="max-width:1440px; margin:0 auto; padding:40px 120px;">

    {{-- HEADER --}}
    <div style="margin-bottom:18px;">
        <h2 style="font-weight:800; font-size:2rem; color:#181818; margin:0 0 4px;">{{ $category->name }}</h2>
        <p style="color:#747474; font-size:.9rem; margin:0;">Kumpulan {{ $category->name }} Premium</p>
    </div>

    <div style="display:flex; gap:32px;">

        {{-- SIDEBAR FILTER --}}
        <div style="width:295px; flex-shrink:0; background:white; border:1px solid #eee; border-radius:8px; padding:20px 24px;">
            <form method="GET" action="{{ request()->url() }}">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px; padding-bottom:16px; border-bottom:1px solid #eee;">
                    <span style="font-weight:700; font-size:1rem;">Filter</span>
                    <span style="color:#747474;">⊟</span>
                </div>
                <div style="margin-bottom:16px; padding-bottom:16px; border-bottom:1px solid #eee;">
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
                        <span style="font-weight:700; font-size:.9rem;">Jenis Hijab</span>
                        <span>∧</span>
                    </div>
                    <div style="display:flex; flex-direction:column; gap:8px;">
                        @foreach(['Pashmina', 'Segi Empat', 'Pashpashan', 'Prasmanan'] as $jenis)
                        <label style="display:flex; align-items:center; gap:8px; font-size:.875rem; cursor:pointer; padding:6px 0;">
                            <input type="checkbox" name="jenis[]" value="{{ $jenis }}"
                                {{ in_array($jenis, request('jenis', [])) ? 'checked' : '' }}
                                style="width:16px; height:16px; accent-color:#942A59;">
                            {{ $jenis }}
                        </label>
                        @endforeach
                    </div>
                </div>
                <div style="margin-bottom:16px; padding-bottom:16px; border-bottom:1px solid #eee;">
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
                        <span style="font-weight:700; font-size:.9rem;">Ukuran</span>
                        <span>∧</span>
                    </div>
                    <div style="display:flex; flex-direction:column; gap:8px;">
                        @foreach(['XS / US (0-4)', 'S / US (4-6)', 'M / US (6-10)', 'L / US (10-14)', 'XL / US (12-16)'] as $ukuran)
                        <label style="display:flex; align-items:center; gap:8px; font-size:.875rem; cursor:pointer; padding:6px 0;">
                            <input type="checkbox" name="ukuran[]" value="{{ $ukuran }}"
                                {{ in_array($ukuran, request('ukuran', [])) ? 'checked' : '' }}
                                style="width:16px; height:16px; accent-color:#942A59;">
                            {{ $ukuran }}
                        </label>
                        @endforeach
                    </div>
                </div>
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

        {{-- PRODUCT GRID --}}
        <div style="flex:1;">
            <div style="display:grid; grid-template-columns:repeat(3, 270px); gap:16px; justify-content:start;">
                @forelse($products as $product)
                <div style="position:relative;">
                    {{-- ✅ HANYA INI YANG DIUBAH: product.show → products.show --}}
                    <a href="{{ route('products.show', $product->slug) }}" style="display:block; text-decoration:none; color:inherit;">
                        <div style="background:white; border-radius:4px; overflow:hidden;">
                            <div style="background:#F5F1EA; height:250px; position:relative; overflow:hidden;">
                                <img src="{{ $product->primary_image_url }}" alt="{{ $product->name }}"
                                    style="width:100%; height:100%; object-fit:cover;">
                                <div style="position:absolute; top:12px; left:12px; background:#942A59; color:white; font-size:.75rem; font-weight:700; padding:4px 10px; border-radius:4px;">
                                    -40%
                                </div>
                            </div>
                            <div style="padding:12px 0 8px;">
                                <p style="font-size:.875rem; font-weight:700; color:#181818; margin:0 0 6px; line-height:1.3;">{{ $product->name }}</p>
                                <div style="display:flex; align-items:center; gap:8px; margin-bottom:4px;">
                                    <span style="font-size:.875rem; color:#942A59; font-weight:700;">
                                        Rp {{ number_format($product->price, 0, ',', '.') }}
                                    </span>
                                    <span style="font-size:.8rem; color:#999; text-decoration:line-through;">
                                        Rp {{ number_format($product->price_max, 0, ',', '.') }}
                                    </span>
                                </div>
                                <p style="font-size:.8rem; color:#747474; margin:0;">5 terjual</p>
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
                @empty
                <div style="grid-column:span 3; text-align:center; padding:60px; color:#747474;">
                    Produk tidak ditemukan.
                </div>
                @endforelse
            </div>
            <div style="margin-top:32px; display:flex; justify-content:center;">
                {{ $products->links() }}
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function toggleWishlist(productId, btn) {
    fetch(`{{ url('/wishlist') }}/${productId}`, {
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
