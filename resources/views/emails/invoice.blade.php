<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice Pesanan</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
            color: white;
            padding: 30px;
            text-align: center;
            border-radius: 10px 10px 0 0;
        }
        .content {
            background: #f9f9f9;
            padding: 30px;
            border-radius: 0 0 10px 10px;
        }
        .order-info {
            background: white;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            border-left: 4px solid #f97316;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        .table th {
            background: #f97316;
            color: white;
            padding: 12px;
            text-align: left;
        }
        .table td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
        }
        .total {
            font-size: 18px;
            font-weight: bold;
            color: #f97316;
            text-align: right;
            margin-top: 20px;
        }
        .button {
            display: inline-block;
            padding: 12px 24px;
            background: #f97316;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            color: #666;
            font-size: 14px;
            border-top: 1px solid #ddd;
            padding-top: 20px;
        }
        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }
        .badge-success {
            background: #10b981;
            color: white;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>INVOICE PESANAN</h1>
        <p>Raja Futsal - Official Store</p>
    </div>

    <div class="content">
        <h2>Halo, <strong>{{ $user->name }}</strong>!</h2>
        <p>Terima kasih telah berbelanja di <strong>Raja Futsal</strong>. Berikut adalah detail pesanan Anda:</p>

        <div class="order-info">
            <table width="100%">
                <tr>
                    <td><strong>Kode Pesanan:</strong></td>
                    <td>#{{ $pesanan->kode_pesanan }}</td>
                </tr>
                <tr>
                    <td><strong>Tanggal Pesan:</strong></td>
                    <td>{{ $pesanan->created_at->format('d F Y H:i') }}</td>
                </tr>
                <tr>
                    <td><strong>Status:</strong></td>
                    <td>
                        <span class="badge badge-success">{{ strtoupper($pesanan->status) }}</span>
                    </td>
                </tr>
                <tr>
                    <td><strong>Metode Pembayaran:</strong></td>
                    <td>{{ $pesanan->pembayaran->metode ?? 'Transfer Bank' }}</td>
                </tr>
            </table>
        </div>

        <h3>Detail Produk:</h3>
        <table class="table">
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Jumlah</th>
                    <th>Harga</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pesanan->detail as $detail)
                <tr>
                    <td>
                        <strong>{{ $detail->nama_produk }}</strong>
                        @if($detail->warna)
                            <br><small>Warna: {{ $detail->warna }}</small>
                        @endif
                        @if($detail->ukuran)
                            <br><small>Ukuran: {{ $detail->ukuran }}</small>
                        @endif
                    </td>
                    <td>{{ $detail->qty }}x</td>
                    <td>Rp {{ number_format($detail->harga, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        @php
            $subtotal = $pesanan->detail->sum(fn($d) => $d->harga * $d->qty);
            $ongkir = $pesanan->total_harga - $subtotal;
        @endphp

        <div class="total">
            <p>Subtotal: Rp {{ number_format($subtotal, 0, ',', '.') }}</p>
            <p>Ongkos Kirim: Rp {{ number_format(max(0, $ongkir), 0, ',', '.') }}</p>
            <hr>
            <p style="font-size: 20px; color: #f97316;">Total: Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</p>
        </div>

        <h3>Alamat Pengiriman:</h3>
        <p style="background: white; padding: 15px; border-radius: 8px;">
            <strong>{{ $pesanan->alamat->nama_penerima ?? $user->name }}</strong><br>
            📞 {{ $pesanan->alamat->no_hp ?? '-' }}<br>
            📍 {{ $pesanan->alamat->alamat_lengkap ?? 'Alamat tidak tersedia' }}
        </p>

        <p style="text-align: center;">
            <a href="{{ route('pesanan.show', $pesanan->id) }}" class="button">
                <span style="color: white;">🔍 Lihat Detail Pesanan</span>
            </a>
        </p>

        <p style="text-align: center; margin-top: 20px;">
            <strong>File PDF invoice terlampir pada email ini.</strong>
        </p>

        <div class="footer">
            <p>© {{ date('Y') }} Raja Futsal. All rights reserved.</p>
            <p>Email ini dikirim secara otomatis, mohon tidak membalas email ini.</p>
            <p>Jika ada pertanyaan, silakan hubungi kami melalui fitur Chat di aplikasi.</p>
        </div>
    </div>
</body>
</html>