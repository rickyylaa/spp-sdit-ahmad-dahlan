<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'SPP SDIT Ahmad Dahlan') }}</title>

    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <link rel="icon" href="{{ asset('assets/img/icons/icon.png') }}" sizes="763x763" type="image/png">
    <meta name="msapplication-TileColor" content="#ffffff">
    <meta name="theme-color" content="#ffffff">

    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 20px;
            color: #333;
        }
        .invoice-container {
            max-width: 1000px;
            margin: 0 auto;
            background: #fff;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .header h2 {
            margin: 0;
            padding: 10px 0;
            border-bottom: 2px solid #eee;
        }
        .table-responsive {
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f5f5f5;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .list-unstyled {
            list-style: none;
            padding-left: 0;
            margin: 0;
        }
        .footer {
            margin-top: 0px;
            text-align: center;
            font-size: 0.9em;
            color: #666;
        }
        .ttd-container {
            margin-top: 50px;
            width: 100%;
            text-align: right;
            position: relative;
        }
        .ttd-content {
            display: inline-block;
            text-align: center;
            margin-right: 50px;
        }
        .ttd-space {
            height: 100px;
            margin-bottom: 5px;
            position: relative;
        }
        .ttd-line {
            width: 200px;
            border-top: 1px solid #333;
            margin: 10px auto;
        }
        .stamp {
            position: absolute;
            right: 150px;
            top: 11px;
            width: 120px;
            height: auto;
        }
        .signature {
            position: absolute;
            top: 1px;
            left: 50%;
            transform: translateX(-50%);
            width: 150px;
            height: auto;
        }
        @media print {
            body {
                padding: 0;
            }
            .no-print {
                display: none !important;
            }
            .table-responsive {
                overflow-x: visible;
            }
        }
    </style>

</head>
<body>
    <div class="invoice-container">
        <div class="header">
            <h2>Laporan Pembayaran SPP ({{ $date[0] }} - {{ $date[1] }})</h2>
        </div>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th class="text-start"><strong>Jumlah:</strong></th>
                        <th colspan="3"></th>
                        <th><strong>{{ count($laporan) }}</strong></th>
                    </tr>
                </thead>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Siswa</th>
                        <th>Pembayaran</th>
                        <th>Tanggal</th>
                        <th>Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($laporan as $index => $data)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ ucwords($data->siswa->nama) }}</td>
                            <td>
                                <ul class="list-unstyled">
                                    <li>Tagihan: Bulan {{ $data->bulan }}</li>
                                    <li>Periode: {{ $data->spp->periode ?? '-' }}</li>
                                </ul>
                            </td>
                            <td>{{ \Carbon\Carbon::parse($data->tanggal_bayar)->translatedFormat('d F Y') }}</td>
                            <td>Rp{{ number_format($data->jumlah_bayar, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">Tidak ada data dalam periode ini</td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr>
                        <td class="text-start"><strong>Total:</strong></td>
                        <td colspan="3"></td>
                        <td><strong>Rp{{ number_format($total, 0, ',', '.') }}</strong></td>
                    </tr>
                </tfoot>
            </table>
        </div>
        <div class="ttd-container">
            <div class="ttd-content">
                <div>Kepala Sekolah, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</div>
                <div class="ttd-space">
                    {{-- <img src="{{ asset('assets/img/elements/ttd.png') }}" alt="Tanda Tangan" class="signature"> --}}
                </div>
                <div class="ttd-line"></div>
                <div>(Kepala Sekolah)</div>
            </div>
            {{-- <img src="{{ asset('assets/img/elements/cap.png') }}" alt="Cap Sekolah" class="stamp"> --}}
        </div>
        <div class="footer">
            <div class="no-print">
                <button onclick="window.print()" class="no-print" style="padding: 8px 15px; background: #4CAF50; color: white; border: none; border-radius: 4px; cursor: pointer;">
                    Cetak Laporan
                </button>
                <button onclick="window.close()" class="no-print" style="padding: 8px 15px; background: #f44336; color: white; border: none; border-radius: 4px; cursor: pointer; margin-left: 10px;">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <script>
        window.addEventListener('load', function() {
        });
    </script>
</body>
</html>
