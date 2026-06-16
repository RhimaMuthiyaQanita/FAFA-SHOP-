@extends('layouts.app')

@section('title', 'Pusat Bantuan — Fafa Shop')

@section('content')

<div style="max-width:900px; margin:40px auto; padding:0 24px;">

    {{-- HEADER --}}
    <div style="background:#942A59; border-radius:16px; padding:32px 40px; margin-bottom:32px;">
        <h1 style="font-weight:800; font-size:1.6rem; color:white; margin:0 0 8px;">Pusat Bantuan Fafa Shop</h1>
        <p style="color:rgba(255,255,255,0.85); font-size:.95rem; margin:0;">Panduan lengkap untuk berbelanja di Fafa Shop</p>
    </div>

    {{-- TAB BUTTONS --}}
    <div style="display:flex; gap:10px; flex-wrap:wrap; margin-bottom:28px;">
        <button onclick="showTab('pembelian')" id="btn-pembelian"
            style="display:flex; align-items:center; gap:8px; padding:10px 20px; border-radius:8px; border:1px solid #ccc; background:white; color:#333; font-weight:600; font-size:.88rem; cursor:pointer; font-family:'Mulish',sans-serif;">
            🛒 Pembelian
        </button>
        <button onclick="showTab('pengembalian')" id="btn-pengembalian"
            style="display:flex; align-items:center; gap:8px; padding:10px 20px; border-radius:8px; border:1px solid #ccc; background:white; color:#333; font-weight:600; font-size:.88rem; cursor:pointer; font-family:'Mulish',sans-serif;">
            ↩ Pengembalian Produk
        </button>
        <button onclick="showTab('pembayaran')" id="btn-pembayaran"
            style="display:flex; align-items:center; gap:8px; padding:10px 20px; border-radius:8px; border:1px solid #ccc; background:white; color:#333; font-weight:600; font-size:.88rem; cursor:pointer; font-family:'Mulish',sans-serif;">
            💳 Pembayaran
        </button>
        <button onclick="showTab('pengiriman')" id="btn-pengiriman"
            style="display:flex; align-items:center; gap:8px; padding:10px 20px; border-radius:8px; border:1px solid #ccc; background:white; color:#333; font-weight:600; font-size:.88rem; cursor:pointer; font-family:'Mulish',sans-serif;">
            🚚 Pengiriman Produk
        </button>
    </div>

    {{-- TAB: PEMBELIAN --}}
    <div id="tab-pembelian" style="display:none;">
        <h2 style="font-weight:800; font-size:1.3rem; color:#181818; margin:0 0 6px;">Cara melakukan pembelian</h2>
        <p style="color:#888; font-size:.9rem; margin:0 0 20px;">Ikuti langkah-langkah berikut untuk memesan produk di Fafa Shop</p>
        <div style="display:flex; flex-direction:column; gap:12px;">
            @foreach([
                ['num'=>'1','title'=>'Buat akun atau masuk','desc'=>'Daftar akun baru atau masuk ke akun yang sudah ada. Akun diperlukan untuk melakukan pemesanan.'],
                ['num'=>'2','title'=>'Pilih produk','desc'=>'Jelajahi koleksi hijab atau buket. Gunakan fitur pencarian atau filter kategori untuk menemukan produk yang diinginkan.'],
                ['num'=>'3','title'=>'Pilih varian','desc'=>'Pilih ukuran dan warna yang tersedia pada halaman detail produk sebelum melanjutkan pemesanan.'],
                ['num'=>'4','title'=>'Lanjut ke form pemesanan','desc'=>'Klik tombol "Lanjut ke Form Pemesanan", lalu isi nama, nomor HP, alamat, dan metode pengiriman.'],
                ['num'=>'5','title'=>'Konfirmasi via WhatsApp','desc'=>'Setelah mengisi form, kamu akan diarahkan ke WhatsApp untuk konfirmasi pesanan langsung ke admin Fafa Shop.'],
            ] as $step)
            <div style="display:flex; gap:16px; align-items:flex-start; background:#1e1e1e; border-radius:10px; padding:18px 20px;">
                <div style="width:32px; height:32px; border-radius:50%; background:#942A59; color:white; display:flex; align-items:center; justify-content:center; font-weight:700; font-size:.85rem; flex-shrink:0;">
                    {{ $step['num'] }}
                </div>
                <div>
                    <p style="font-weight:700; font-size:.95rem; color:white; margin:0 0 4px;">{{ $step['title'] }}</p>
                    <p style="font-size:.88rem; color:#aaa; line-height:1.6; margin:0;">{{ $step['desc'] }}</p>
                </div>
            </div>
            @endforeach
            <div style="background:#2a1220; border-left:3px solid #942A59; border-radius:0 8px 8px 0; padding:12px 18px; font-size:.88rem; color:#e8a0bc; margin-top:4px;">
                Tambahkan produk ke Wish List agar mudah ditemukan kembali saat ingin membeli.
            </div>
        </div>
    </div>

    {{-- TAB: PENGEMBALIAN --}}
    <div id="tab-pengembalian" style="display:none;">
        <h2 style="font-weight:800; font-size:1.3rem; color:#181818; margin:0 0 6px;">Kebijakan pengembalian produk</h2>
        <p style="color:#888; font-size:.9rem; margin:0 0 20px;">Ketentuan dan cara mengajukan pengembalian atau penukaran produk</p>
        <div style="display:flex; flex-direction:column; gap:12px;">
            @foreach([
                ['title'=>'Syarat pengembalian','desc'=>'Produk dapat dikembalikan atau ditukar dalam waktu 30 hari setelah pembelian, dengan syarat belum dicuci dan belum dipakai.'],
                ['title'=>'Produk yang tidak dapat dikembalikan','desc'=>'Produk berlabel "Final Sale" tidak dapat dikembalikan atau ditukar dalam kondisi apapun.'],
                ['title'=>'Cara mengajukan pengembalian','desc'=>'Hubungi admin Fafa Shop melalui WhatsApp dengan menyertakan nomor pesanan, foto produk, dan alasan pengembalian.'],
            ] as $item)
            <div style="background:#1e1e1e; border-radius:10px; padding:18px 20px;">
                <p style="font-weight:700; font-size:.95rem; color:white; margin:0 0 4px;">{{ $item['title'] }}</p>
                <p style="font-size:.88rem; color:#aaa; line-height:1.6; margin:0;">{{ $item['desc'] }}</p>
            </div>
            @endforeach
            <div style="background:#2a1220; border-left:3px solid #942A59; border-radius:0 8px 8px 0; padding:12px 18px; font-size:.88rem; color:#e8a0bc; margin-top:4px;">
                Pastikan produk dalam kondisi original (label masih terpasang, kemasan utuh) saat dikembalikan.
            </div>
        </div>
    </div>

    {{-- TAB: PEMBAYARAN --}}
    <div id="tab-pembayaran" style="display:none;">
        <h2 style="font-weight:800; font-size:1.3rem; color:#181818; margin:0 0 6px;">Metode pembayaran</h2>
        <p style="color:#888; font-size:.9rem; margin:0 0 20px;">Informasi mengenai cara pembayaran yang tersedia di Fafa Shop</p>
        <div style="display:flex; flex-direction:column; gap:12px;">
            @foreach([
                ['title'=>'Transfer bank','desc'=>'Pembayaran dilakukan melalui transfer bank ke rekening Fafa Shop. Nomor rekening akan diberikan admin saat konfirmasi pesanan via WhatsApp.'],
                ['title'=>'Konfirmasi pembayaran','desc'=>'Setelah transfer, kirimkan bukti pembayaran ke admin melalui WhatsApp agar pesanan segera diproses.'],
                ['title'=>'Batas waktu pembayaran','desc'=>'Pembayaran harus dilakukan dalam 1x24 jam setelah pesanan dikonfirmasi. Lewat dari batas waktu, pesanan akan dibatalkan otomatis.'],
            ] as $item)
            <div style="background:#1e1e1e; border-radius:10px; padding:18px 20px;">
                <p style="font-weight:700; font-size:.95rem; color:white; margin:0 0 4px;">{{ $item['title'] }}</p>
                <p style="font-size:.88rem; color:#aaa; line-height:1.6; margin:0;">{{ $item['desc'] }}</p>
            </div>
            @endforeach
            <div style="background:#2a1220; border-left:3px solid #942A59; border-radius:0 8px 8px 0; padding:12px 18px; font-size:.88rem; color:#e8a0bc; margin-top:4px;">
                Simpan bukti transfer sebagai tanda terima hingga pesanan diterima.
            </div>
        </div>
    </div>

    {{-- TAB: PENGIRIMAN --}}
    <div id="tab-pengiriman" style="display:none;">
        <h2 style="font-weight:800; font-size:1.3rem; color:#181818; margin:0 0 6px;">Informasi pengiriman</h2>
        <p style="color:#888; font-size:.9rem; margin:0 0 20px;">Ketentuan pengiriman produk Fafa Shop ke seluruh Indonesia</p>
        <div style="display:flex; flex-direction:column; gap:12px;">
            @foreach([
                ['title'=>'Gratis ongkir','desc'=>'Fafa Shop menyediakan gratis ongkir ke seluruh wilayah Indonesia, kecuali daerah Lumajang.'],
                ['title'=>'Metode pengiriman','desc'=>'Tersedia dua pilihan: pengiriman ke alamat (delivery) atau ambil sendiri di toko (pickup). Pilih saat mengisi form pemesanan.'],
                ['title'=>'Estimasi waktu','desc'=>'Produk akan dikirim 1–2 hari kerja setelah pembayaran dikonfirmasi. Estimasi tiba tergantung jasa pengiriman yang digunakan.'],
            ] as $item)
            <div style="background:#1e1e1e; border-radius:10px; padding:18px 20px;">
                <p style="font-weight:700; font-size:.95rem; color:white; margin:0 0 4px;">{{ $item['title'] }}</p>
                <p style="font-size:.88rem; color:#aaa; line-height:1.6; margin:0;">{{ $item['desc'] }}</p>
            </div>
            @endforeach
            <div style="background:#2a1220; border-left:3px solid #942A59; border-radius:0 8px 8px 0; padding:12px 18px; font-size:.88rem; color:#e8a0bc; margin-top:4px;">
                Untuk wilayah Lumajang, silakan hubungi admin untuk informasi biaya pengiriman.
            </div>
        </div>
    </div>

</div>

@push('scripts')
<script>
function showTab(id) {
    ['pembelian','pengembalian','pembayaran','pengiriman'].forEach(tab => {
        document.getElementById('tab-' + tab).style.display = 'none';
        const btn = document.getElementById('btn-' + tab);
        btn.style.background = 'white';
        btn.style.color = '#333';
        btn.style.borderColor = '#ccc';
        btn.style.fontWeight = '600';
    });
    document.getElementById('tab-' + id).style.display = 'block';
    const activeBtn = document.getElementById('btn-' + id);
    activeBtn.style.background = '#942A59';
    activeBtn.style.color = 'white';
    activeBtn.style.borderColor = '#942A59';
}

// Default tab dari URL parameter
const urlParams = new URLSearchParams(window.location.search);
const tab = urlParams.get('tab') || 'pembelian';
showTab(tab);
</script>
@endpush

@endsection
