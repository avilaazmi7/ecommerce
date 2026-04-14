<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Resi - {{ $pesanan->kode_pesanan }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: Arial, sans-serif;
            font-size: 9pt;
            color: #000;
            background: white;
        }

        @media print {
            @page {
                size: A5 portrait;
                margin: 4mm;
            }
            body { margin: 0; }
        }

        .resi {
            width: 148mm;
            margin: 0 auto;
            border: 1.5px solid #000;
        }

        /* ===== HEADER TOKO ===== */
        .header {
            padding: 7px 10px;
            border-bottom: 1.5px solid #000;
            display: table;
            width: 100%;
        }
        .header-left {
            display: table-cell;
            vertical-align: middle;
            width: 60%;
        }
        .header-right {
            display: table-cell;
            vertical-align: middle;
            text-align: right;
            width: 40%;
        }
        .toko-nama {
            font-size: 14pt;
            font-weight: bold;
            color: #000;
            letter-spacing: 0.5px;
        }
        .toko-sub {
            font-size: 7pt;
            color: #555;
            margin-top: 1px;
        }
        .label-resi {
            font-size: 8pt;
            font-weight: bold;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        /* ===== KODE + NO RESI ROW ===== */
        .kode-row {
            display: table;
            width: 100%;
            border-bottom: 1.5px dashed #000;
        }
        .kode-cell {
            display: table-cell;
            padding: 5px 10px;
            border-right: 1.5px dashed #000;
            width: 50%;
            vertical-align: middle;
        }
        .kode-cell:last-child { border-right: none; }
        .kode-cell .klabel {
            font-size: 7pt;
            color: #555;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .kode-cell .kval {
            font-size: 11pt;
            font-weight: bold;
            letter-spacing: 1px;
            color: #000;
        }

        /* ===== BARCODE AREA ===== */
        .barcode-area {
            border-bottom: 1.5px dashed #000;
            padding: 6px 10px;
            text-align: center;
        }
        .barcode-lines {
            display: inline-block;
            height: 35px;
            width: 200px;
            background: repeating-linear-gradient(
                to right,
                #000 0px, #000 2px,
                white 2px, white 4px,
                #000 4px, #000 5px,
                white 5px, white 8px,
                #000 8px, #000 10px,
                white 10px, white 12px,
                #000 12px, #000 14px,
                white 14px, white 16px,
                #000 16px, #000 17px,
                white 17px, white 20px,
                #000 20px, #000 23px,
                white 23px, white 25px,
                #000 25px, #000 26px,
                white 26px, white 29px,
                #000 29px, #000 32px,
                white 32px, white 34px,
                #000 34px, #000 35px,
                white 35px, white 38px,
                #000 38px, #000 40px,
                white 40px, white 43px,
                #000 43px, #000 46px,
                white 46px, white 48px,
                #000 48px, #000 49px,
                white 49px, white 52px,
                #000 52px, #000 54px,
                white 54px, white 57px,
                #000 57px, #000 60px
            );
        }
        .barcode-text {
            font-size: 7pt;
            letter-spacing: 2px;
            margin-top: 2px;
            font-family: 'Courier New', monospace;
        }

        /* ===== PENERIMA + PENGIRIM ===== */
        .addr-row {
            display: table;
            width: 100%;
            border-bottom: 1.5px dashed #000;
        }
        .addr-cell {
            display: table-cell;
            vertical-align: top;
            padding: 6px 10px;
            width: 50%;
        }
        .addr-cell.left { border-right: 1.5px dashed #000; }
        .addr-label {
            font-size: 7pt;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #555;
            margin-bottom: 2px;
        }
        .addr-name {
            font-size: 11pt;
            font-weight: bold;
            color: #000;
            line-height: 1.2;
        }
        .addr-hp {
            font-size: 9pt;
            font-weight: bold;
            margin: 2px 0;
        }
        .addr-detail {
            font-size: 8pt;
            color: #333;
            line-height: 1.5;
            margin-top: 2px;
        }

        /* ===== KOTA BOX ===== */
        .kota-row {
            display: table;
            width: 100%;
            border-bottom: 1.5px dashed #000;
        }
        .kota-cell {
            display: table-cell;
            border: 1px solid #000;
            padding: 4px 10px;
            text-align: center;
            font-size: 9pt;
            font-weight: bold;
            text-transform: uppercase;
            width: 50%;
        }
        .kota-cell:first-child { border-right: none; }

        /* ===== INFO STRIP ===== */
        .info-strip {
            border-bottom: 1.5px dashed #000;
            padding: 4px 10px;
            display: table;
            width: 100%;
        }
        .info-strip-left  { display: table-cell; vertical-align: middle; width: 60%; }
        .info-strip-right { display: table-cell; vertical-align: middle; text-align: right; width: 40%; }
        .info-strip .row  { font-size: 8pt; margin-bottom: 1px; }
        .info-strip .row b { font-weight: bold; }

        /* ===== METODE BAYAR BADGE ===== */
        .metode-badge {
            display: inline-block;
            border: 1.5px solid #000;
            padding: 2px 8px;
            font-size: 8pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .metode-note {
            font-size: 7.5pt;
            color: #555;
            font-style: italic;
            margin-left: 6px;
            vertical-align: middle;
        }

        /* ===== PRODUK TABLE ===== */
        .produk-section {
            border-bottom: 1.5px dashed #000;
        }
        .produk-tbl {
            width: 100%;
            border-collapse: collapse;
            font-size: 8pt;
        }
        .produk-tbl thead tr {
            border-bottom: 1px solid #ccc;
        }
        .produk-tbl th {
            font-size: 7.5pt;
            font-weight: bold;
            text-transform: uppercase;
            padding: 4px 10px;
            text-align: left;
            background: #f5f5f5;
            color: #000;
        }
        .produk-tbl th.r { text-align: right; }
        .produk-tbl th.c { text-align: center; }
        .produk-tbl td {
            padding: 4px 10px;
            vertical-align: top;
            border-bottom: 1px solid #eee;
            font-size: 8pt;
        }
        .produk-tbl td.r { text-align: right; }
        .produk-tbl td.c { text-align: center; }
        .pnama   { font-weight: bold; color: #000; }
        .pvarian { font-size: 7pt; color: #555; margin-top: 1px; }

        /* ===== SUMMARY ===== */
        .summary-section {
            border-bottom: 1.5px dashed #000;
            padding: 3px 10px;
        }
        .sum-row {
            display: table;
            width: 100%;
            font-size: 8pt;
            padding: 1.5px 0;
        }
        .sum-label { display: table-cell; color: #333; }
        .sum-val   { display: table-cell; text-align: right; font-weight: 600; }

        /* ===== TOTAL ===== */
        .total-row {
            display: table;
            width: 100%;
            padding: 6px 10px;
            border-bottom: 1.5px dashed #000;
            border-top: 1.5px solid #000;
        }
        .total-label { display: table-cell; font-size: 10pt; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px; }
        .total-val   { display: table-cell; text-align: right; font-size: 13pt; font-weight: bold; }

        /* ===== CATATAN ===== */
        .catatan {
            padding: 5px 10px;
            font-size: 7.5pt;
            color: #444;
            border-bottom: 1.5px dashed #000;
            line-height: 1.5;
        }

        /* ===== FOOTER ===== */
        .footer {
            padding: 5px 10px;
            display: table;
            width: 100%;
        }
        .footer-left  { display: table-cell; font-size: 7pt; color: #555; vertical-align: middle; }
        .footer-right { display: table-cell; text-align: right; font-size: 7pt; color: #555; vertical-align: middle; }
        .footer-right b { color: #000; }
    </style>
</head>
<body>

@php
    // Bersihkan emoji dan karakter non-latin dari nama toko
    function bersihkanTeks($str) {
        return trim(preg_replace('/[\x{10000}-\x{10FFFF}]/u', '', $str));
    }
    $namaToko = $toko ? bersihkanTeks($toko->nama_toko) : 'Raja Futsal';
    if (empty($namaToko)) $namaToko = 'Raja Futsal';
@endphp

<div class="resi">

    {{-- ===== HEADER TOKO ===== --}}
    <div class="header">
        <div class="header-left">
            <div class="toko-nama">{{ $namaToko }}</div>
            <div class="toko-sub">
                @if($toko && $toko->alamat_jalan)
                    {{ $toko->alamat_jalan }}
                @else
                    Toko Perlengkapan Futsal
                @endif
            </div>
        </div>
        <div class="header-right">
            <div class="label-resi">Resi Pengiriman</div>
            @if($toko && ($toko->no_hp ?? $toko->telepon ?? null))
                <div style="font-size:7.5pt;color:#555;margin-top:2px;">
                    Telp: {{ $toko->no_hp ?? $toko->telepon }}
                </div>
            @endif
        </div>
    </div>

    {{-- ===== KODE PESANAN + TANGGAL ===== --}}
    <div class="kode-row">
        <div class="kode-cell">
            <div class="klabel">No. Pesanan</div>
            <div class="kval">{{ $pesanan->kode_pesanan }}</div>
        </div>
        <div class="kode-cell">
            <div class="klabel">Tanggal Pesan</div>
            <div class="kval" style="font-size:9pt;">
                {{ $pesanan->created_at->format('d M Y') }}<br>
                <span style="font-size:8pt;font-weight:normal;">{{ $pesanan->created_at->format('H:i') }} WIB</span>
            </div>
        </div>
    </div>

    {{-- ===== SIMULASI BARCODE ===== --}}
    <div class="barcode-area">
        <div class="barcode-lines"></div>
        <div class="barcode-text">{{ $pesanan->kode_pesanan }}</div>
    </div>

    {{-- ===== PENERIMA + PENGIRIM ===== --}}
    <div class="addr-row">
        <div class="addr-cell left">
            <div class="addr-label">Penerima:</div>
            @if($pesanan->alamat)
                <div class="addr-name">{{ $pesanan->alamat->nama_penerima }}</div>
                <div class="addr-hp">{{ $pesanan->alamat->no_hp }}</div>
                <div class="addr-detail">
                    {{ $pesanan->alamat->alamat_lengkap }}<br>
                    @if(optional($pesanan->alamat->village)->name)
                        {{ strtoupper(optional($pesanan->alamat->village)->name) }},
                    @endif
                    {{ strtoupper(optional($pesanan->alamat->district)->name ?? '') }}<br>
                    {{ strtoupper(optional($pesanan->alamat->city)->name ?? '') }},
                    {{ strtoupper(optional($pesanan->alamat->province)->name ?? '') }}
                    @if($pesanan->alamat->kode_pos) {{ $pesanan->alamat->kode_pos }} @endif
                </div>
            @else
                <div class="addr-detail">Alamat tidak tersedia</div>
            @endif
        </div>
        <div class="addr-cell">
            <div class="addr-label">Pengirim:</div>
            <div class="addr-name" style="font-size:10pt;">{{ $namaToko }}</div>
            @if($toko && $toko->alamat_jalan)
                <div class="addr-detail">{{ $toko->alamat_jalan }}</div>
            @endif
            @if($toko && ($toko->no_hp ?? $toko->telepon ?? null))
                <div class="addr-detail">Telp: {{ $toko->no_hp ?? $toko->telepon }}</div>
            @endif

            @if($pesanan->kurir)
            <div style="margin-top:5px;padding-top:5px;border-top:1px dashed #ccc;">
                <div class="addr-label">Kurir:</div>
                <div class="addr-name" style="font-size:9pt;">{{ $pesanan->kurir->name }}</div>
                @if($pesanan->kurir->no_hp)
                    <div class="addr-hp" style="font-size:8pt;">{{ $pesanan->kurir->no_hp }}</div>
                @endif
            </div>
            @endif
        </div>
    </div>

    {{-- ===== KOTA / KECAMATAN BOX ===== --}}
    <div class="kota-row">
        <div class="kota-cell">
            {{ strtoupper(optional($pesanan->alamat->district)->name ?? optional($pesanan->alamat->city)->name ?? '-') }}
        </div>
        <div class="kota-cell">
            {{ strtoupper(optional($pesanan->alamat->province)->name ?? '-') }}
        </div>
    </div>

    {{-- ===== INFO STRIP: METODE + BERAT ===== --}}
    <div class="info-strip">
        <div class="info-strip-left">
            <div class="row">
                <span class="metode-badge">
                    @if($pesanan->pembayaran)
                        {{ strtoupper(str_replace('_', ' ', $pesanan->pembayaran->metode)) }}
                    @else
                        BELUM BAYAR
                    @endif
                </span>
                <span class="metode-note">
                    @if($pesanan->pembayaran && $pesanan->pembayaran->metode == 'cod')
                        Bayar di tempat
                    @else
                        Sudah lunas
                    @endif
                </span>
            </div>
            <div class="row" style="margin-top:3px;">
                <b>No. Pesanan:</b> {{ $pesanan->kode_pesanan }}
            </div>
            @if($pesanan->no_resi)
            <div class="row">
                <b>No. Resi:</b> {{ $pesanan->no_resi }}
            </div>
            @endif
        </div>
        <div class="info-strip-right">
            <div style="height:28px;width:90px;display:inline-block;background:repeating-linear-gradient(to right,#000 0,#000 1.5px,white 1.5px,white 3px,#000 3px,#000 4px,white 4px,white 6px,#000 6px,#000 8px,white 8px,white 10px,#000 10px,#000 11px,white 11px,white 13px,#000 13px,#000 15px,white 15px,white 17px,#000 17px,#000 18px,white 18px,white 20px,#000 20px,#000 22px,white 22px,white 24px,#000 24px,#000 25px,white 25px,white 27px,#000 27px,#000 29px,white 29px,white 31px,#000 31px,#000 32px,white 32px,white 34px,#000 34px,#000 36px,white 36px,white 38px,#000 38px,#000 40px);"></div>
        </div>
    </div>

    {{-- ===== PRODUK ===== --}}
    <div class="produk-section">
        <table class="produk-tbl">
            <thead>
                <tr>
                    <th style="width:5%">#</th>
                    <th style="width:50%">Nama Produk</th>
                    <th style="width:20%">Variasi</th>
                    <th class="c" style="width:10%">Qty</th>
                    <th class="r" style="width:15%">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pesanan->detail as $i => $detail)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>
                        <div class="pnama">{{ $detail->nama_produk }}</div>
                        @if($detail->warna || $detail->ukuran)
                        <div class="pvarian">({{ implode(', ', array_filter([$detail->warna, $detail->ukuran ? 'Uk.'.$detail->ukuran : null])) }})</div>
                        @endif
                    </td>
                    <td style="font-size:7.5pt;color:#444;">
                        @if($detail->warna) {{ $detail->warna }} @endif
                        @if($detail->ukuran) / {{ $detail->ukuran }} @endif
                    </td>
                    <td class="c" style="font-weight:bold;">{{ $detail->qty }}</td>
                    <td class="r" style="font-weight:bold;">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- ===== SUMMARY ===== --}}
    <div class="summary-section">
        <div class="sum-row">
            <span class="sum-label">Subtotal ({{ $pesanan->detail->sum('qty') }} item)</span>
            <span class="sum-val">Rp {{ number_format($subtotalProduk, 0, ',', '.') }}</span>
        </div>
        <div class="sum-row">
            <span class="sum-label">Ongkos Kirim</span>
            <span class="sum-val">
                @if($ongkir <= 0) GRATIS
                @else Rp {{ number_format($ongkir, 0, ',', '.') }}
                @endif
            </span>
        </div>
    </div>

    {{-- ===== TOTAL ===== --}}
    <div class="total-row">
        <span class="total-label">Total Pembayaran</span>
        <span class="total-val">Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</span>
    </div>

    {{-- ===== CATATAN ===== --}}
    <div class="catatan">
        Mohon periksa kondisi paket sebelum ditandatangani atau diterima.
        Bila ada kerusakan, segera hubungi penjual.
        Pesanan ini telah lunas dibayar — penerima tidak perlu membayar lagi kepada kurir.
    </div>

    {{-- ===== FOOTER ===== --}}
    <div class="footer">
        <div class="footer-left">
            Dicetak: {{ now()->format('d M Y, H:i') }} WIB
        </div>
        <div class="footer-right">
            <b>{{ $namaToko }}</b> &mdash; Perlengkapan Futsal Terpercaya
        </div>
    </div>

</div>
</body>
</html>