@extends('layouts.admin')

@section('title', 'Pesanan — Admin Fafa Shop')

@section('breadcrumb')
/ <span>Pesanan</span>
@endsection

@section('content')

<div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
        <h1 style="font-size:1.5rem; font-weight:800; color:#181818;">Pesanan</h1>
    </div>

    {{-- SEARCH + FILTER + TAMBAH --}}
    <div class="search-bar" style="display:flex; align-items:center; margin-bottom:16px; padding:0; overflow:hidden;">
        <div style="display:flex; align-items:center; gap:8px; flex:1; padding:10px 16px;">
            <span class="material-symbols-outlined" style="color:#747474; font-size:1.2rem;">search</span>
            <input type="text" id="searchInput" placeholder="Cari Pesanan..." onkeyup="filterTable()"
                style="border:none; outline:none; font-family:'Mulish',sans-serif; font-size:.875rem; width:100%;">
        </div>

        <div style="display:flex; align-items:center; border-left:1px solid #eee;">
            <form method="GET" action="{{ route('admin.orders.index') }}" style="display:flex; align-items:center;">
                <select name="status" onchange="this.form.submit()"
                    style="padding:10px 14px; border:none; font-family:'Mulish',sans-serif; font-size:.875rem; outline:none; cursor:pointer; background:white;">
                    <option value="">Semua Status</option>
                    <option value="pending"   {{ request('status') == 'pending'   ? 'selected' : '' }}>In Progress</option>
                    <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                    <option value="shipped"   {{ request('status') == 'shipped'   ? 'selected' : '' }}>Shipped</option>
                    <option value="done"      {{ request('status') == 'done'      ? 'selected' : '' }}>Complete</option>
                    <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Rejected</option>
                </select>
            </form>
            <a href="{{ route('admin.orders.create') }}"
                style="display:flex; align-items:center; justify-content:center; width:44px; height:44px; border-left:1px solid #eee; text-decoration:none; color:#333;">
                <span class="material-symbols-outlined" style="font-size:1.2rem;">add</span>
            </a>
        </div>
    </div>

    {{-- TABLE --}}
    <table>
        <thead>
            <tr>
                <th>ID Pesanan</th>
                <th>Nama Pemesan</th>
                <th>No. Handphone</th>
                <th>Alamat</th>
                <th>Tanggal Pemesanan</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody id="orderTable">
            @forelse($orders as $order)
            <tr style="cursor:pointer;" onclick="window.location='{{ route('admin.orders.show', $order) }}'">
                <td style="font-weight:700; font-size:.875rem;">#{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</td>
                {{-- ✅ DIPERBAIKI: pakai customer_name bukan name --}}
                <td style="font-size:.875rem;">{{ $order->customer_name ?? '-' }}</td>
                {{-- ✅ DIPERBAIKI: pakai customer_phone bukan phone --}}
                <td style="font-size:.875rem;">{{ $order->customer_phone ?? '-' }}</td>
                <td style="font-size:.875rem; max-width:200px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">{{ $order->address ?? '-' }}</td>
                <td style="font-size:.875rem;">
                    <div style="display:flex; align-items:center; gap:6px; color:#555;">
                        <span class="material-symbols-outlined" style="font-size:.9rem;">calendar_today</span>
                        {{ $order->created_at->diffForHumans() }}
                    </div>
                </td>
                <td>
                    @php
                        $status = $order->status ?? 'pending';
                        $badges = [
                            'pending'   => ['class' => 'badge-purple', 'label' => 'In Progress'],
                            'confirmed' => ['class' => 'badge-blue',   'label' => 'Confirmed'],
                            'shipped'   => ['class' => 'badge-yellow', 'label' => 'Shipped'],
                            'done'      => ['class' => 'badge-green',  'label' => 'Complete'],
                            'cancelled' => ['class' => 'badge-gray',   'label' => 'Rejected'],
                        ];
                        $badge = $badges[$status] ?? ['class' => 'badge-gray', 'label' => $status];
                    @endphp
                    <span class="badge {{ $badge['class'] }}">{{ $badge['label'] }}</span>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align:center; padding:40px; color:#747474;">Belum ada pesanan</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{-- PAGINATION --}}
    @if($orders->hasPages())
    <div style="display:flex; justify-content:space-between; align-items:center; margin-top:20px;">
        <a href="{{ $orders->previousPageUrl() }}"
            style="display:flex; align-items:center; gap:6px; padding:8px 16px; border:1px solid #ddd; border-radius:8px; text-decoration:none; color:#333; font-size:.875rem; font-weight:600;">
            ← Sebelumnya
        </a>
        <div style="display:flex; gap:6px;">
            @foreach($orders->getUrlRange(1, $orders->lastPage()) as $page => $url)
                @if($page == $orders->currentPage())
                    <span style="padding:8px 12px; background:#E91E8C; color:white; border-radius:6px; font-size:.875rem; font-weight:700;">{{ $page }}</span>
                @else
                    <a href="{{ $url }}" style="padding:8px 12px; border:1px solid #ddd; border-radius:6px; color:#333; font-size:.875rem; text-decoration:none;">{{ $page }}</a>
                @endif
            @endforeach
        </div>
        <a href="{{ $orders->nextPageUrl() }}"
            style="display:flex; align-items:center; gap:6px; padding:8px 16px; border:1px solid #ddd; border-radius:8px; text-decoration:none; color:#333; font-size:.875rem; font-weight:600;">
            Selanjutnya →
        </a>
    </div>
    @endif

</div>

@endsection

@push('scripts')
<script>
function filterTable() {
    const input = document.getElementById('searchInput').value.toLowerCase();
    const rows = document.querySelectorAll('#orderTable tr');
    rows.forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(input) ? '' : 'none';
    });
}
</script>
@endpush
