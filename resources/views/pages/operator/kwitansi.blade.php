<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Receipt Pembayaran Sekolah</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8fafc;
            margin: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
        }

        .container {
            display: flex;
            align-items: flex-start;
            gap: 20px;
            padding: 20px;
        }

        .receipt {
            background-color: #ffffff;
            width: 380px;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
            color: #334155;
        }

        .header {
            text-align: center;
            border-bottom: 3px solid #0284c7;
            padding-bottom: 20px;
            margin-bottom: 20px;
        }

        .header h1 {
            margin: 0 0 8px 0;
            font-size: 26px;
            color: #0369a1;
        }

        .header p {
            margin: 8px 0 0;
            font-size: 14px;
            color: #64748b;
            line-height: 1.4;
        }

        .section-title {
            font-weight: 700;
            font-size: 16px;
            color: #075985;
            border-bottom: 2px solid #bae6fd;
            padding-bottom: 8px;
            margin: 20px 0 12px 0;
        }

        .info-group {
            margin-bottom: 20px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            font-size: 14px;
            border-bottom: 1px solid #e0e7ff;
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-label {
            font-weight: 600;
            color: #1e293b;
        }

        .info-value {
            color: #475569;
            max-width: 180px;
            text-align: right;
            word-break: break-word;
        }

        .status-diterima {
            color: #16a34a;
            font-weight: 600;
        }

        .notes {
            font-size: 13px;
            background-color: #f1f5f9;
            padding: 12px;
            border-radius: 8px;
            margin: 20px 0;
            text-align: center;
        }

        .receipt-footer {
            text-align: center;
            font-size: 12px;
            color: #64748b;
            margin-top: 20px;
            padding-top: 15px;
            border-top: 1px dashed #cbd5e1;
        }

        #downloadImgBtn {
            background-color: #0369a1;
            color: white;
            border: none;
            padding: 10px;
            font-size: 15px;
            border-radius: 8px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(3, 105, 161, 0.4);
            transition: background-color 0.3s ease;
            width: 40px;
            height: 40px;
        }

        #downloadImgBtn:hover {
            background-color: #0284c7;
        }

        #downloadImgBtn svg {
            stroke: currentColor;
            width: 20px;
            height: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <article class="receipt" id="receiptContent">
            <header class="header">
                <h1>SDIT Ahmad Dahlan Jambi</h1>
                <p>Jl. Enggano, Handil Jaya, Kec. Jelutung<br>Kota Jambi, Jambi 36129</p>
                <p>Telp: +62 853-5704-0382</p>
            </header>

            <section class="info-group">
                <h2 class="section-title">Informasi Tagihan</h2>
                <div class="info-row">
                    <div class="info-label">Jenis Tagihan</div>
                    <div class="info-value">SPP Bulan {{ $pembayaran->tagihan->bulan }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Periode</div>
                    <div class="info-value">{{ $pembayaran->tagihan->spp->periode ?? '-' }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Kode. Pembayaran</div>
                    <div class="info-value">{{ $pembayaran->kode_pembayaran }}</div>
                </div>
            </section>

            <section class="info-group">
                <h2 class="section-title">Data Pembayaran</h2>
                <div class="info-row">
                    <div class="info-label">Tanggal Bayar</div>
                    <div class="info-value">{{ $pembayaran->tanggal_bayar }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Metode Pembayaran</div>
                    <div class="info-value">{{ ucwords($pembayaran->metode_pembayaran) }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Jumlah Bayar</div>
                    <div class="info-value">Rp{{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }},-</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Status</div>
                    <div class="info-value status-diterima">
                        {{ ucwords(str_replace('_', ' ', $pembayaran->status)) }}
                    </div>
                </div>
            </section>

            <section class="info-group">
                <h2 class="section-title">Identitas</h2>
                <div class="info-row">
                    <div class="info-label">Siswa</div>
                    <div class="info-value">{{ $pembayaran->siswa->nama }} ({{ $pembayaran->siswa->kelas->nama_kelas ?? '-' }})</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Wali</div>
                    <div class="info-value">{{ $pembayaran->wali->nama }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Operator</div>
                    <div class="info-value">{{ $pembayaran->operator->nama ?? '-' }}</div>
                </div>
            </section>

            {{-- <div class="notes">
                Pembayaran termasuk denda keterlambatan Rp 25.000
            </div> --}}

            @php
                $tanggal = \Carbon\Carbon::parse($pembayaran->tanggal_bayar);
                $noUrut = str_pad($pembayaran->id, 3, '0', STR_PAD_LEFT);
                $noKwitansi = 'KW/' . $tanggal->format('Y/m/d') . '/' . $noUrut;
            @endphp
            <div class="receipt-footer">
                No. Kwitansi: {{ $noKwitansi }}
            </div>
        </article>

        <button id="downloadImgBtn" title="Download receipt image">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                <polyline points="7 10 12 15 17 10" />
                <line x1="12" y1="15" x2="12" y2="3" />
            </svg>
        </button>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script>
        document.getElementById('downloadImgBtn').addEventListener('click', () => {
            const receipt = document.getElementById('receiptContent');
            html2canvas(receipt, {
                scale: 2
            }).then(canvas => {
                const link = document.createElement('a');
                link.href = canvas.toDataURL('image/png');
                link.download = 'receipt_pembayaran.png';
                link.click();
            });
        });
    </script>
</body>
</html>
