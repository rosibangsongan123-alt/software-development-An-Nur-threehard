<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Pembayaran - {{ $transaksi['tanggal'] }}</title>
    <style>
        body {
            font-family: "Plus Jakarta Sans", "Helvetica", "Arial", sans-serif;
            margin: 15mm;
            font-size: 11px;
            color: #1a1a1a;
        }
        .receipt {
            max-width: 100%;
            margin: 0 auto;
        }
        .header {
            text-align: center;
            margin-bottom: 15px;
        }
        .header h2 {
            margin: 0 0 3px 0;
            font-size: 18px;
            font-weight: 700;
            letter-spacing: 0.5px;
        }
        .header p {
            margin: 0;
            font-size: 10px;
            color: #666;
        }
        hr {
            border: 0;
            border-top: 1px dashed #bbb;
            margin: 10px 0;
        }
        .section {
            margin-bottom: 12px;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            margin: 3px 0;
            font-size: 10px;
        }
        .info-label {
            font-weight: 600;
        }
        .items-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10px;
        }
        .items-table th,
        .items-table td {
            padding: 4px 6px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        .items-table th {
            background: #f5f5f5;
            font-weight: 600;
        }
        .items-table .text-end {
            text-align: right;
        }
        .items-table .fw-bold {
            font-weight: 700;
        }
        .total-row {
            display: flex;
            justify-content: space-between;
            font-size: 12px;
            font-weight: 700;
            margin-top: 8px;
            padding-top: 8px;
            border-top: 2px solid #1a1a1a;
        }
    </style>
</head>
<body>
    <div class="receipt">
        <div class="header">
            <h2>Toko Sepatu AN-NUR</h2>
            <p>{{ $transaksi['cabang'] ?: 'Cabang Pusat' }}</p>
            <p>{{ $transaksi['alamat_toko'] }}</p>
            <hr>
        </div>

        <div class="section">
            <div class="info-row">
                <span class="info-label">Tanggal:</span>
                <span>{{ $transaksi['tanggal'] }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Kasir:</span>
                <span>{{ $transaksi['kasir'] ?: 'Tidak diketahui' }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Metode Bayar:</span>
                <span>{{ $transaksi['label_bayar'] }}</span>
            </div>
            @if (!empty($transaksi['channel_label']))
            <div class="info-row">
                <span class="info-label">Channel:</span>
                <span>{{ $transaksi['channel_label'] }}</span>
            </div>
            @endif
        </div>

        <hr>

        <div class="section">
            <h4 style="margin: 0 0 6px 0; font-size: 11px;">Daftar Barang</h4>
            <table class="items-table">
                <thead>
                    <tr>
                        <th style="width: 70%;">Item</th>
                        <th class="text-end" style="width: 30%;">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($transaksi['item'] as $item)
                    <tr>
                        <td>
                            {{ $item['jumlah'] }}x {{ $item['nama'] ?: 'Produk' }}
                            @if (!empty($item['ukuran']))
                                ({{ $item['ukuran'] }})
                            @endif
                        </td>
                        <td class="text-end fw-bold">
                            Rp {{ number_format($item['subtotal'], 0, ',', '.') }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <hr>

        <div class="total-row">
            <span>TOTAL</span>
            <span>Rp {{ number_format($transaksi['total_harga'], 0, ',', '.') }}</span>
        </div>

        <div style="margin-top: 15px; text-align: center; font-size: 9px; color: #888;">
            Terima kasih telah berbelanja di Toko Sepatu AN-NUR
        </div>
    </div>
</body>
</html>