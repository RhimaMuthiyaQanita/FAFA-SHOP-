@extends('layouts.app')

@section('title', 'Form Pemesanan — Fafa Shop')

@section('content')

<div style="max-width:1440px; margin:0 auto; padding:40px 120px;">
    <h2 style="font-weight:700; font-size:1.1rem; color:#181818; margin:0 0 32px;">Formulir Pemesanan Produk</h2>

    <form id="order-form" action="{{ route('order.store') }}" method="POST">
        @csrf

        <div style="display:flex; gap:24px; align-items:flex-start;">

            {{-- KIRI: Produk Dipilih --}}
            <div style="width:300px; flex-shrink:0;">
                <div style="background:white; border:1px solid #eee; border-radius:8px; padding:16px;">
                    <p style="font-weight:700; font-size:1rem; margin:0 0 16px;">Produk Dipilih</p>
                    <div id="selected-products" style="display:flex; flex-direction:column; gap:12px; min-height:60px;">
                        <p style="color:#747474; font-size:.85rem; text-align:center; padding:20px 0;" id="empty-msg">
                            Belum ada produk dipilih
                        </p>
                    </div>
                </div>

                {{-- Total --}}
                <div style="background:white; border:1px solid #eee; border-radius:8px; padding:16px; margin-top:12px; display:flex; justify-content:space-between; align-items:center;">
                    <span style="font-weight:600; font-size:.95rem;">Total Harga</span>
                    <span id="total-price" style="font-weight:800; font-size:1rem; color:#181818;">Rp. 0</span>
                </div>

                {{-- Tombol WA --}}
                <button type="submit"
                    style="width:100%; margin-top:12px; background:#2e7d32; color:white; border:none; padding:14px; border-radius:8px; font-weight:700; font-size:.95rem; cursor:pointer; display:flex; align-items:center; justify-content:center; gap:8px; font-family:'Mulish',sans-serif;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="white"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                    Kirim Form ke WhatsApp
                </button>
            </div>

            {{-- KANAN --}}
            <div style="flex:1; display:flex; flex-direction:column; gap:16px;">

                {{-- Identitas Pemesan --}}
                <div style="background:white; border:1px solid #eee; border-radius:8px; padding:24px;">
                    <p style="font-weight:700; font-size:1rem; margin:0 0 20px;">Identitas Pemesan</p>

                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px; margin-bottom:16px;">
                        <div>
                            <label style="font-size:.85rem; color:#555; display:block; margin-bottom:6px;">Nama</label>
                            <input type="text" name="customer_name" placeholder="Masukkan namamu disini"
                                value="{{ auth()->user()->name }}"
                                style="width:100%; padding:10px 14px; border:1px solid #ddd; border-radius:6px; font-family:'Mulish',sans-serif; font-size:.875rem; outline:none; box-sizing:border-box;">
                        </div>
                        <div>
                            <label style="font-size:.85rem; color:#555; display:block; margin-bottom:6px;">No. Handphone</label>
                            <input type="text" name="customer_phone" placeholder="Masukkan nomor handphone disini"
                                value="{{ auth()->user()->phone ?? '' }}"
                                style="width:100%; padding:10px 14px; border:1px solid #ddd; border-radius:6px; font-family:'Mulish',sans-serif; font-size:.875rem; outline:none; box-sizing:border-box;">
                        </div>
                    </div>

                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px; margin-bottom:16px;">
                        <div>
                            <label style="font-size:.85rem; color:#555; display:block; margin-bottom:6px;">Alamat Pemesan</label>
                            <input type="text" name="address" placeholder="Masukkan alamatmu disini"
                                style="width:100%; padding:10px 14px; border:1px solid #ddd; border-radius:6px; font-family:'Mulish',sans-serif; font-size:.875rem; outline:none; box-sizing:border-box;">
                        </div>
                        <div>
                            <label style="font-size:.85rem; color:#555; display:block; margin-bottom:6px;">Pilih Pengantaran</label>
                            <select name="delivery_type"
                                style="width:100%; padding:10px 14px; border:1px solid #ddd; border-radius:6px; font-family:'Mulish',sans-serif; font-size:.875rem; outline:none; cursor:pointer;">
                                <option value="delivery">Delivery</option>
                                <option value="pickup">Pickup</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label style="font-size:.85rem; color:#555; display:block; margin-bottom:6px;">Catatan</label>
                        <input type="text" name="notes" placeholder="Masukkan catatanmu disini"
                            style="width:100%; padding:10px 14px; border:1px solid #ddd; border-radius:6px; font-family:'Mulish',sans-serif; font-size:.875rem; outline:none; box-sizing:border-box;">
                    </div>
                </div>

                {{-- Pilih Produk --}}
                <div style="background:white; border:1px solid #eee; border-radius:8px; padding:24px;">
                    <p style="font-weight:700; font-size:1rem; margin:0 0 20px;">Pilih Produk</p>

                    <div style="display:grid; grid-template-columns:1fr auto; gap:16px; align-items:start;">
                        <div style="display:flex; flex-direction:column; gap:12px;">
                            <div>
                                <label style="font-size:.85rem; color:#555; display:block; margin-bottom:6px;">Nama / Kode Produk</label>
                                <select id="product-select"
                                    style="width:100%; padding:10px 14px; border:1px solid #ddd; border-radius:6px; font-family:'Mulish',sans-serif; font-size:.875rem; outline:none; cursor:pointer;"
                                    onchange="updateProductPreview()">
                                    <option value="">Pilih Produk</option>
                                    @foreach($products as $product)
                                    <option value="{{ $product->id }}"
                                        data-name="{{ $product->name }}"
                                        data-price="{{ $product->price }}"
                                        data-image="{{ $product->primary_image_url }}">
                                        {{ $product->name }} — Rp {{ number_format($product->price, 0, ',', '.') }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label style="font-size:.85rem; color:#555; display:block; margin-bottom:6px;">Jumlah Pemesanan</label>
                                <input type="number" id="qty-input" min="1" value="1"
                                    style="width:100%; padding:10px 14px; border:1px solid #ddd; border-radius:6px; font-family:'Mulish',sans-serif; font-size:.875rem; outline:none; box-sizing:border-box;">
                            </div>

                            <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
                                <div>
                                    <label style="font-size:.85rem; color:#555; display:block; margin-bottom:6px;">Ukuran</label>
                                    <select id="size-select"
                                        style="width:100%; padding:10px 14px; border:1px solid #ddd; border-radius:6px; font-family:'Mulish',sans-serif; font-size:.875rem; outline:none;">
                                        <option value="">-</option>
                                        <option value="S">S</option>
                                        <option value="M">M</option>
                                        <option value="L">L</option>
                                        <option value="XL">XL</option>
                                        <option value="Kecil">Kecil</option>
                                        <option value="Besar">Besar</option>
                                    </select>
                                </div>
                                <div>
                                    <label style="font-size:.85rem; color:#555; display:block; margin-bottom:6px;">Warna</label>
                                    <select id="color-select"
                                        style="width:100%; padding:10px 14px; border:1px solid #ddd; border-radius:6px; font-family:'Mulish',sans-serif; font-size:.875rem; outline:none;">
                                        <option value="">-</option>
                                        <option value="Cream">Cream</option>
                                        <option value="Black">Black</option>
                                        <option value="Brown">Brown</option>
                                        <option value="Navy">Navy</option>
                                        <option value="Grey">Grey</option>
                                        <option value="Pink">Pink</option>
                                        <option value="Hitam">Hitam</option>
                                        <option value="Moca">Moca</option>
                                        <option value="Blue">Blue</option>
                                        <option value="Sage">Sage</option>
                                        <option value="Maroon">Maroon</option>
                                        <option value="Coffee">Coffee</option>
                                        <option value="Coklat">Coklat</option>
                                        <option value="Lavender">Lavender</option>
                                        <option value="Steel Blue">Steel Blue</option>
                                        <option value="Silver Muda">Silver Muda</option>
                                        <option value="Broken White">Broken White</option>
                                        <option value="Mauve">Mauve</option>
                                        <option value="Oatmeal">Oatmeal</option>
                                        <option value="Ashbrown">Ashbrown</option>
                                        <option value="Pink Dusty">Pink Dusty</option>
                                        <option value="Dusty Taupe">Dusty Taupe</option>
                                        <option value="Pink Baby">Pink Baby</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        {{-- Preview Foto --}}
                        <div id="product-preview"
                            style="width:170px; height:170px; background:#F5F1EA; border-radius:4px; overflow:hidden; flex-shrink:0;">
                            <img id="preview-img" src="" alt=""
                                style="width:100%; height:100%; object-fit:cover; display:none;">
                        </div>
                    </div>

                    {{-- Tombol Tambah --}}
                    <button type="button" onclick="addProduct()"
                        style="width:100%; margin-top:16px; background:#2e7d32; color:white; border:none; padding:14px; border-radius:6px; font-weight:700; font-size:.875rem; cursor:pointer; font-family:'Mulish',sans-serif;">
                        Tambahkan produk untuk dipilih
                    </button>
                </div>

            </div>
        </div>

        {{-- Hidden inputs untuk items --}}
        <div id="hidden-items"></div>

    </form>
</div>

@push('scripts')
<script>
let orderItems = [];

function updateProductPreview() {
    const select = document.getElementById('product-select');
    const opt = select.options[select.selectedIndex];
    const img = document.getElementById('preview-img');

    if (opt.value) {
        img.src = opt.dataset.image;
        img.style.display = 'block';
    } else {
        img.style.display = 'none';
    }
}

function addProduct() {
    const select = document.getElementById('product-select');
    const opt = select.options[select.selectedIndex];
    const qty = parseInt(document.getElementById('qty-input').value) || 1;
    const size = document.getElementById('size-select').value;
    const color = document.getElementById('color-select').value;

    if (!opt.value) {
        alert('Pilih produk terlebih dahulu!');
        return;
    }

    const item = {
        product_id: opt.value,
        name: opt.dataset.name,
        price: parseFloat(opt.dataset.price),
        image: opt.dataset.image,
        quantity: qty,
        size: size,
        color: color,
        subtotal: parseFloat(opt.dataset.price) * qty,
    };

    orderItems.push(item);
    renderSelectedProducts();
    updateTotal();

    // Reset form
    select.value = '';
    document.getElementById('qty-input').value = 1;
    document.getElementById('size-select').value = '';
    document.getElementById('color-select').value = '';
    document.getElementById('preview-img').style.display = 'none';
}

function removeProduct(index) {
    orderItems.splice(index, 1);
    renderSelectedProducts();
    updateTotal();
}

function renderSelectedProducts() {
    const container = document.getElementById('selected-products');
    const hiddenItems = document.getElementById('hidden-items');

    if (orderItems.length === 0) {
        container.innerHTML = '<p style="color:#747474; font-size:.85rem; text-align:center; padding:20px 0;" id="empty-msg">Belum ada produk dipilih</p>';
        hiddenItems.innerHTML = '';
        return;
    }

    container.innerHTML = orderItems.map((item, i) => `
        <div style="display:flex; gap:10px; align-items:center; padding:8px 0; border-bottom:1px solid #f0f0f0;">
            <img src="${item.image}" style="width:52px; height:52px; object-fit:cover; border-radius:4px; background:#F5F1EA;">
            <div style="flex:1; min-width:0;">
                <p style="font-size:.8rem; font-weight:700; margin:0; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">${item.name}</p>
                <p style="font-size:.75rem; color:#942A59; font-weight:700; margin:2px 0;">Rp. ${item.price.toLocaleString('id-ID')}</p>
                <p style="font-size:.75rem; color:#747474; margin:0;">x${item.quantity} ${item.size ? '/ ' + item.size : ''} ${item.color ? '/ ' + item.color : ''}</p>
            </div>
            <button type="button" onclick="removeProduct(${i})"
                style="background:none; border:none; cursor:pointer; color:#999; font-size:1rem; flex-shrink:0;">✕</button>
        </div>
    `).join('');

    hiddenItems.innerHTML = orderItems.map((item, i) => `
        <input type="hidden" name="items[${i}][product_id]" value="${item.product_id}">
        <input type="hidden" name="items[${i}][quantity]" value="${item.quantity}">
        <input type="hidden" name="items[${i}][size]" value="${item.size}">
        <input type="hidden" name="items[${i}][color]" value="${item.color}">
    `).join('');
}

function updateTotal() {
    const total = orderItems.reduce((sum, item) => sum + item.subtotal, 0);
    document.getElementById('total-price').textContent = 'Rp. ' + total.toLocaleString('id-ID');
}

document.getElementById('order-form').addEventListener('submit', function(e) {
    if (orderItems.length === 0) {
        e.preventDefault();
        alert('Tambahkan minimal 1 produk!');
        return;
    }

    const name = document.querySelector('[name="customer_name"]').value;
    const phone = document.querySelector('[name="customer_phone"]').value;
    const address = document.querySelector('[name="address"]').value;

    if (!name || !phone || !address) {
        e.preventDefault();
        alert('Lengkapi identitas pemesan terlebih dahulu!');
        return;
    }
});
</script>
@endpush

@endsection
