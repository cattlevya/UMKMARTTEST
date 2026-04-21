<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Penjualan — {{ $store->store_name }}</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 12px; color: #2D1B14; }
        h1 { font-size: 20px; margin-bottom: 5px; }
        h2 { font-size: 14px; color: #695D48; margin-bottom: 15px; }
        .header { border-bottom: 2px solid #C4A35A; padding-bottom: 15px; margin-bottom: 20px; }
        .meta { color: #695D48; font-size: 11px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background: #F5F0E8; text-align: left; padding: 8px; font-size: 10px; text-transform: uppercase; letter-spacing: 1px; color: #695D48; }
        td { padding: 8px; border-bottom: 1px solid #EDE5D8; }
        .text-right { text-align: right; }
        .total-row { background: #F5F0E8; font-weight: bold; font-size: 14px; }
        .footer { margin-top: 30px; text-align: center; color: #695D48; font-size: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>UMKMart</h1>
        <h2>Laporan Penjualan — {{ $store->store_name }}</h2>
    </div>

    <div class="meta">
        <p>Periode: {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} — {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}</p>
        <p>Dicetak: {{ now()->format('d M Y, H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Kode Order</th>
                <th>Produk</th>
                <th class="text-right">Qty</th>
                <th class="text-right">Harga</th>
                <th class="text-right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orderItems as $item)
            <tr>
                <td>{{ $item->order->order_code }}</td>
                <td>{{ $item->product->name ?? '—' }}</td>
                <td class="text-right">{{ $item->qty }}</td>
                <td class="text-right">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="total-row">
                <td colspan="4" class="text-right">Total Pendapatan</td>
                <td class="text-right">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        <p>&copy; {{ date('Y') }} UMKMart. Dokumen ini digenerate otomatis oleh sistem.</p>
    </div>
</body>
</html>
