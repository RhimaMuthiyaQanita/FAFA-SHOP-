@extends('layouts.app')

@section('title', 'Fafa Shop — Fashion & Buket')

@section('content')

{{-- HERO SECTION --}}
<div style="position:relative; height:733px; overflow:hidden; background:radial-gradient(ellipse at center, #E05A8E 0%, #C43E72 50%, #A72155 100%);">
    <img src="{{ asset('images/hero.png') }}" alt="Hero"
        style="position:absolute; inset:0; width:100%; height:100%; object-fit:cover;">
    <div style="position:absolute; inset:0; display:flex; flex-direction:column; align-items:center; justify-content:center; text-align:center;">
        <h1 style="font-family:'Coda Caption',sans-serif; font-weight:800; color:white; font-size:4rem; margin:0; letter-spacing:2px;">
            FAFA SHOP
        </h1>
        <p style="font-family:'Coda Caption',sans-serif; color:white; font-size:3rem; margin:0;">
            Fashion dan Buket
        </p>
    </div>
</div>

{{-- ARROW DOWN --}}
<div style="display:flex; justify-content:center; padding:15px 0; background:white;">
    <span class="material-symbols-outlined" style="color:#942A59; font-size:2rem;">keyboard_arrow_down</span>
</div>

{{-- BEST SELLER --}}
<div style="background:white; padding:40px 120px;">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
        <div>
            <h2 style="font-weight:800; font-size:2rem; color:#942A59; margin:0; line-height:40px;">Best Seller</h2>
            <div style="height:2px; background:#942A59; margin-top:4px;"></div>
        </div>
        <a href="{{ route('bestseller') }}" class="btn-primary" style="padding:16px 48px; font-size:1rem;">
            Lihat semua
        </a>
    </div>

    <div style="display:flex; gap:12px; justify-content:center; padding:32px 0; flex-wrap:wrap;">
        @foreach($bestsellers as $products)
        <a href="{{ route('products.show', $products->slug) }}"
            style="flex:1; min-width:0; padding:32px 10px; display:flex; flex-direction:column; gap:12px; cursor:pointer;">
            <div style="background:#F5F1EA; height:340px; border-radius:4px; overflow:hidden; position:relative;">
                <img src="{{ $products->primary_image_url }}" alt="{{ $products->name }}"
                    style="width:100%; height:100%; object-fit:cover;">
                <button onclick="event.preventDefault()"
                    style="position:absolute; top:13px; right:13px; background:none; border:none; cursor:pointer; font-size:1.2rem;">
                    🤍
                </button>
            </div>
            <div style="width:260px;">
                <p style="font-size:.875rem; color:#747474; margin:0 0 4px; font-weight:400;">
                    {{ strtoupper($products->category->name) }}
                </p>
                <p style="font-size:1rem; color:#181818; font-weight:700; margin:0; line-height:20px;">
                    {{ $products->name }}
                </p>
            </div>
        </a>
        @endforeach
    </div>
</div>

{{-- SPACER --}}
<div style="height:50px; background:white;"></div>

{{-- YANG KAMI TAWARKAN --}}
<div style="padding:40px 120px; background:white;">
    <div style="margin-bottom:32px;">
        <p style="font-weight:800; font-size:2rem; color:#942A59; margin:0; line-height:40px;">Yang kami tawarkan</p>
        <p style="font-weight:400; font-size:1.5rem; color:#942A59; margin:0; line-height:30px;">Nikmati berbagai produk yang kami tawarkan</p>
    </div>

    <div style="display:flex; gap:32px;">
        {{-- Hijab --}}
        <div style="flex:1; display:flex; flex-direction:column; gap:24px;">
            <div style="background:#F5F1EA; height:320px; border-radius:4px; overflow:hidden; position:relative;">
                <img src="{{ asset('images/hijab-banner.jpg') }}" alt="Koleksi Hijab"
                    style="width:100%; height:100%; object-fit:cover;">
            </div>
            <div style="display:flex; flex-direction:column; gap:8px;">
                <p style="font-weight:800; font-size:1.5rem; color:#181818; margin:0;">Koleksi Hijab Premium</p>
                <p style="font-weight:400; font-size:1.125rem; color:#181818; margin:0;">Eksplor semua hijab yang kamu mau</p>
            </div>
            <a href="{{ route('koleksi.hijab') }}" class="btn-pink" style="width:fit-content;">Lihat semua Hijab</a>
        </div>

        {{-- Buket --}}
        <div style="flex:1; display:flex; flex-direction:column; gap:24px;">
            <div style="background:#A72155; height:320px; border-radius:4px; overflow:hidden; position:relative;">
                <img src="{{ asset('images/buket-banner.jpg') }}" alt="Koleksi Buket"
                    style="width:100%; height:100%; object-fit:cover;">
            </div>
            <div style="display:flex; flex-direction:column; gap:8px;">
                <p style="font-weight:800; font-size:1.5rem; color:#181818; margin:0;">Buket Bunga Cantik</p>
                <p style="font-weight:400; font-size:1.125rem; color:#181818; margin:0;">Eksplor semua hijab yang kamu mau</p>
            </div>
            <a href="{{ route('koleksi.buket') }}" class="btn-pink" style="width:fit-content;">Lihat semua Buket</a>
        </div>
    </div>
</div>

{{-- SPACER --}}
<div style="height:50px; background:white;"></div>

@endsection
