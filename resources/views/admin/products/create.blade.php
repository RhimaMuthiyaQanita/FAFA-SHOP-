@extends('layouts.admin')

@section('title', 'Buat Produk — Admin Fafa Shop')

@section('breadcrumb')
/ <a href="{{ route('admin.products.index') }}">Produk</a> / <span>Buat Produk</span>
@endsection

@section('content')

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
    <h1 style="font-size:1.2rem; font-weight:700; color:#555;">Buat Produk</h1>
    <a href="{{ route('admin.products.index') }}" class="btn-success">Kembali</a>
</div>

@if($errors->any())
<div style="background:#fee2e2; border:1px solid #fca5a5; border-radius:8px; padding:12px 16px; margin-bottom:16px;">
    @foreach($errors->all() as $error)
        <p style="color:#dc2626; margin:0; font-size:.875rem;">• {{ $error }}</p>
    @endforeach
</div>
@endif

<form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
@csrf

<div style="display:flex; gap:24px;">

    {{-- KIRI --}}
    <div style="flex:1; display:flex; flex-direction:column; gap:16px;">

        {{-- Foto Produk --}}
        <div class="card">
            <h3 style="font-weight:800; margin-bottom:16px;">Foto Produk</h3>

            {{-- Input file HANYA SATU --}}
            <input type="file" id="imageInput" name="image" accept="image/*" style="display:none;" onchange="previewImage(this)">

            <div onclick="document.getElementById('imageInput').click()"
                style="position:relative; width:100%; height:280px; background:#F5F1EA; border-radius:8px; overflow:hidden; display:flex; align-items:center; justify-content:center; border:2px dashed #ddd; cursor:pointer;">
                <div id="placeholder" style="text-align:center; color:#aaa; pointer-events:none;">
                    <span class="material-symbols-outlined" style="font-size:3rem;">add_photo_alternate</span>
                    <p style="font-size:.85rem; margin-top:6px;">Klik untuk upload foto produk</p>
                </div>
                <img id="main-preview" src="" style="width:100%; height:100%; object-fit:cover; display:none; position:absolute; top:0; left:0; pointer-events:none;">
            </div>

            <button type="button" onclick="document.getElementById('imageInput').click()"
                style="margin-top:10px; width:100%; padding:8px; background:white; border:1px solid #ddd; border-radius:8px; cursor:pointer; font-size:.85rem; color:#555;">
                <span class="material-symbols-outlined" style="font-size:1rem; vertical-align:middle;">edit</span> Ganti Foto
            </button>
        </div>

        {{-- Info Produk --}}
        <div class="card">
            <h3 style="font-weight:800; margin-bottom:16px;">Info Produk</h3>
            <div class="form-group">
                <label>Nama Produk <span style="color:red;">*</span></label>
                <input type="text" name="name" value="{{ old('name') }}" class="form-control" placeholder="Masukkan nama produk" required>
            </div>
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
                <div class="form-group">
                    <label>Harga Min <span style="color:red;">*</span></label>
                    <input type="number" name="price_min" value="{{ old('price_min') }}" class="form-control" placeholder="0" required>
                </div>
                <div class="form-group">
                    <label>Harga Max <span style="color:red;">*</span></label>
                    <input type="number" name="price_max" value="{{ old('price_max') }}" class="form-control" placeholder="0" required>
                </div>
            </div>
            <div class="form-group">
                <label>Stok</label>
                <input type="number" name="stock" value="{{ old('stock', 0) }}" class="form-control">
            </div>
            <div class="form-group" style="margin-bottom:0;">
                <label style="display:flex; align-items:center; gap:8px; cursor:pointer;">
                    <input type="checkbox" name="is_bestseller" value="1" {{ old('is_bestseller') ? 'checked' : '' }} style="accent-color:#E91E8C; width:16px; height:16px;">
                    Tandai sebagai Best Seller
                </label>
            </div>
        </div>
    </div>

    {{-- KANAN --}}
    <div style="width:480px; flex-shrink:0;">
        <div class="card">
            <h3 style="font-weight:800; margin-bottom:16px;">Informasi Lain</h3>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-bottom:16px;">
                <div class="form-group" style="margin:0;">
                    <label>Kategori <span style="color:red;">*</span></label>
                    <select name="category_id" class="form-control" required>
                        <option value="">Pilih Kategori</option>
                        @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group" style="margin:0;">
                    <label>Ukuran</label>
                    <input type="text" name="sizes" value="{{ old('sizes') }}" class="form-control" placeholder="S, M, L, XL">
                </div>
            </div>

            <div class="form-group">
                <label>Warna</label>
                <input type="text" name="colors" value="{{ old('colors') }}" class="form-control" placeholder="Merah, Hitam, Putih">
            </div>

            <div class="form-group">
                <label>Detail Produk <span style="color:#747474; font-weight:400;">(Bahan & Perawatan)</span></label>
                <textarea name="material" class="form-control" rows="5" placeholder="Masukkan detail produk">{{ old('material') }}</textarea>
            </div>

            <div class="form-group">
                <label>Informasi Lainnya <span style="color:#747474; font-weight:400;">(Pengiriman & Pengembalian)</span></label>
                <textarea name="recommendation" class="form-control" rows="5" placeholder="Masukkan informasi lainnya">{{ old('recommendation') }}</textarea>
            </div>

            <div class="form-group" style="margin-bottom:0;">
                <label>Deskripsi</label>
                <textarea name="description" class="form-control" rows="3" placeholder="Masukkan deskripsi produk">{{ old('description') }}</textarea>
            </div>
        </div>
    </div>

</div>

<div style="margin-top:24px; text-align:center;">
    <button type="submit" class="btn-success" style="padding:14px 80px; font-size:1rem; border-radius:30px;">
        Buat Produk
    </button>
</div>

</form>

@endsection

@push('scripts')
<script>
function previewImage(input) {
    if (!input.files || !input.files[0]) return;
    const reader = new FileReader();
    reader.onload = function(e) {
        document.getElementById('main-preview').src = e.target.result;
        document.getElementById('main-preview').style.display = 'block';
        document.getElementById('placeholder').style.display = 'none';
    };
    reader.readAsDataURL(input.files[0]);
}
</script>
@endpush
