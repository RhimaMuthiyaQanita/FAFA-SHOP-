@extends('layouts.admin')

@section('title', 'Detail Pesanan — Admin Fafa Shop')

@section('breadcrumb')
/ <a href="{{ route('admin.orders.index') }}">Pesanan</a> / <span>{{ $order->order_number }}</span>
@endsection

@section('content')

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
    <h1 style="font-size:1.2rem; font-weight:700; color:#555;">Detail Pesanan</h1>
    <a href="{{ route('admin.orders.index') }}" class="btn-success">Kembali</a>
</div>

<div style="display:flex; gap:24px;">

    {{-- KIRI: Info Pesanan --}}
    <div style="flex:1; display:flex; flex-direction:column; gap:16px;">

        <div class="card">
            <h3 style="font-weight:800; margin-bottom:16px;">Informasi Pesanan</h3>
            <table style="width:100%; font-size:.875rem; border-collapse:collapse;">
                <tr style="border-bottom:1px solid #f0f0f0;">
                    <td style="padding:10px 0; color:#747474; width:40%;">Nomor Pesanan</td>
                    <td style="padding:10px 0; font-weight:700;">{{ $order->order_number }}</td>
                </tr>
                <tr style="border-bottom:1px solid #f0f0f0;">
                    <td style="padding:10px 0; color:#747474;">Status</td>
                    <td style="padding:10px 0;">
                        @php
                            $statusColor = match($order->status) {
                                'pending'   => '#f59e0b',
                                'confirmed' => '#3b82f6',
                                'shipped'   => '#8b5cf6',
                                'done'      => '#10b981',
                                'cancelled' => '#ef4444',
                                default     => '#747474',
                            };
                        @endphp
                        <span style="background:{{ $statusColor }}20; color:{{ $statusColor }}; padding:4px 12px; border-radius:20px; font-weight:700; font-size:.8rem;">
                            {{ ucfirst($order->status) }}
                        </span>
                    </td>
                </tr>
                <tr style="border-bottom:1px solid #f0f0f0;">
                    <td style="padding:10px 0; color:#747474;">Tanggal</td>
                    <td style="padding:10px 0;">{{ $order->created_at->format('d M Y, H:i') }}</td>
                </tr>
                <tr style="border-bottom:1px solid #f0f0f0;">
                    <td style="padding:10px 0; color:#747474;">Jenis Pengantaran</td>
                    <td style="padding:10px 0;">{{ ucfirst($order->delivery_type) }}</td>
                </tr>
                <tr>
                    <td style="padding:10px 0; color:#747474;">Catatan</td>
                    <td style="padding:10px 0;">{{ $order->notes ?? '-' }}</td>
                </tr>
            </table>
        </div>

        <div class="card">
            <h3 style="font-weight:800; margin-bottom:16px;">Identitas Pemesan</h3>
            <table style="width:100%; font-size:.875rem; border-collapse:collapse;">
                <tr style="border-bottom:1px solid #f0f0f0;">
                    <td style="padding:10px 0; color:#747474; width:40%;">Nama</td>
                    <td style="padding:10px 0; font-weight:700;">{{ $order->customer_name }}</td>
                </tr>
                <tr style="border-bottom:1px solid #f0f0f0;">
                    <td style="padding:10px 0; color:#747474;">No. Handphone</td>
                    <td style="padding:10px 0;">{{ $order->customer_phone }}</td>
                </tr>
                <tr>
                    <td style="padding:10px 0; color:#747474;">Alamat</td>
                    <td style="padding:10px 0;">{{ $order->address }}</td>
                </tr>
            </table>
        </div>

    </div>

    {{-- KANAN: Produk + Total + Update Status --}}
    <div style="width:420px; flex-shrink:0; display:flex; flex-direction:column; gap:16px;">

        <div class="card">
            <h3 style="font-weight:800; margin-bottom:16px;">Produk Dipesan</h3>
            <div style="display:flex; flex-direction:column; gap:12px;">
                @foreach($order->items as $item)
                <div style="display:flex; justify-content:space-between; align-items:center; padding:10px; background:#f9f9f9; border-radius:8px;">
                    <div>
                        <p style="font-weight:700; margin:0; font-size:.875rem;">{{ $item->product_name }}</p>
                        <p style="color:#747474; margin:2px 0 0; font-size:.75rem;">
                            Rp. {{ number_format($item->price, 0, ',', '.') }} x{{ $item->quantity }}
                            @if($item->size) · {{ $item->size }} @endif
                            @if($item->color) · {{ $item->color }} @endif
                        </p>
                    </div>
                    <p style="font-weight:700; font-size:.875rem; margin:0;">
                        Rp. {{ number_format($item->subtotal, 0, ',', '.') }}
                    </p>
                </div>
                @endforeach
            </div>
            <div style="border-top:2px solid #f0f0f0; margin-top:16px; padding-top:16px; display:flex; justify-content:space-between;">
                <span style="font-weight:800;">Total</span>
                <span style="font-weight:800; color:#E91E8C;">Rp. {{ number_format($order->total_price, 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="card">
            <h3 style="font-weight:800; margin-bottom:16px;">Update Status</h3>
            <form action="{{ route('admin.orders.status', $order) }}" method="POST">
                @csrf @method('PATCH')
                <div class="form-group">
                    <select name="status" class="form-control">
                        @foreach(['pending','confirmed','shipped','done','cancelled'] as $s)
                        <option value="{{ $s }}" {{ $order->status === $s ? 'selected' : '' }}>
                            {{ ucfirst($s) }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn-success" style="width:100%; justify-content:center; margin-top:8px;">
                    Simpan Status
                </button>
            </form>
        </div>

    </div>
</div>

@endsection
