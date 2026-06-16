<footer style="background:#A72155; color:white; padding:80px 112px; margin-top:50px;">
    <div style="display:flex; justify-content:space-between; align-items:flex-start;">

        {{-- Tentang --}}
        <div style="max-width:440px;">
            <h3 style="font-family:'Mulish',sans-serif; font-weight:800; font-size:1.5rem; margin:0 0 24px;">Tentang FaFa Shop</h3>
            <p style="font-size:1rem; font-weight:400; margin:0 0 12px; line-height:1.6;">Temukan berbagai koleksi Hijab & Buket yang dirancang untuk melengkapi gaya dan momen berharga Anda </p>
            <p style="font-size:1rem; font-weight:400; margin:0; opacity:.85;">@2026 Powered by fafashop.com</p>
        </div>

        {{-- Links --}}
        <div style="display:flex; gap:32px;">

            <div style="width:176px;">
                <h4 style="font-weight:800; font-size:1.5rem; margin:0 0 24px; color:#EDE9FE;">Bantuan</h4>
                <div style="display:flex; flex-direction:column; gap:12px; font-size:1rem; color:#E5E7EB;">
                    <a href="{{ route('bantuan') }}?tab=pembelian" style="color:#E5E7EB;">Pembelian</a>
                    <a href="{{ route('bantuan') }}?tab=pengembalian" style="color:#E5E7EB;">Pengembalian Produk</a>
                    <a href="{{ route('bantuan') }}?tab=pembayaran" style="color:#E5E7EB;">Pembayaran</a>
                    <a href="{{ route('bantuan') }}?tab=pengiriman" style="color:#E5E7EB;">Pengiriman Produk</a>
                </div>
            </div>

            <div style="width:176px;">
                <h4 style="font-weight:800; font-size:1.5rem; margin:0 0 24px; color:#EDE9FE;">Kami</h4>
                <div style="display:flex; flex-direction:column; gap:12px; font-size:1rem; color:#E5E7EB;">
                    <a href="{{ route('informasi') }}" style="color:#E5E7EB;">Tentang kami</a>
                    <a href="#" style="color:#E5E7EB;">Hubungi kami</a>
                </div>
            </div>

            <div style="width:176px;">
                <h4 style="font-weight:800; font-size:1.5rem; margin:0 0 24px; color:#EDE9FE;">Ikuti kami</h4>
                <div style="display:flex; flex-direction:column; gap:12px; font-size:1rem; color:#E5E7EB;">
                    <a href="#" style="color:#E5E7EB;">TikTok</a>
                    <a href="#" style="color:#E5E7EB;">Facebook</a>
                    <a href="#" style="color:#E5E7EB;">Twitter</a>
                    <a href="#" style="color:#E5E7EB;">Instagram</a>
                </div>
            </div>

        </div>
    </div>
</footer>
