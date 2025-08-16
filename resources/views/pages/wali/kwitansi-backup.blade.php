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
            margin: 20px;
        }

        .receipt {
            background-color: #ffffff;
            width: 380px;
            padding: 30px 35px 35px 35px;
            border-radius: 12px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
            color: #334155;
        }

        .header {
            text-align: center;
            border-bottom: 3px solid #0284c7;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }

        .header h1 {
            margin: 0;
            font-size: 26px;
            color: #0369a1;
        }

        .header p {
            margin: 4px 0 0;
            font-size: 14px;
            color: #64748b;
        }

        .section-title {
            font-weight: 700;
            font-size: 16px;
            color: #075985;
            border-bottom: 2px solid #bae6fd;
            padding-bottom: 6px;
            margin-bottom: 12px;
        }

        .info-group {
            margin-bottom: 18px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 6px 0;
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

        .status-pending {
            color: #d97706;
            font-weight: 600;
        }

        .status-ditolak {
            color: #dc2626;
            font-weight: 600;
        }

        .notes {
            font-size: 13px;
            color: #475569;
            background-color: #f1f5f9;
            padding: 12px;
            border-radius: 8px;
            margin-top: 15px;
            white-space: pre-wrap;
        }

        .verification {
            margin-top: 20px;
            padding-top: 15px;
            border-top: 1px dashed #cbd5e1;
            text-align: center;
            font-size: 12px;
            color: #64748b;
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
                <p>Jl. Enggano, Handil Jaya, Kec. Jelutung, <br> Kota Jambi, Jambi 36129 </p>
                <p>Telp: (021) 55667788</p>
            </header>

            <section class="info-group">
                <h2 class="section-title">Informasi Tagihan</h2>
                <div class="info-row">
                    <div class="info-label">Jenis Tagihan</div>
                    <div class="info-value">SPP Bulanan</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Periode</div>
                    <div class="info-value">Mei 2024</div>
                </div>
                <div class="info-row">
                    <div class="info-label">No. Transaksi</div>
                    <div class="info-value">TRX-20240601-001</div>
                </div>
            </section>

            <section class="info-group">
                <h2 class="section-title">Data Pembayaran</h2>
                <div class="info-row">
                    <div class="info-label">Tanggal Bayar</div>
                    <div class="info-value">2024-06-01</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Metode Pembayaran</div>
                    <div class="info-value">Transfer</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Jumlah Bayar</div>
                    <div class="info-value">Rp 300.000,-</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Status</div>
                    <div class="info-value status-diterima">Diterima</div>
                </div>
            </section>

            <section class="info-group">
                <h2 class="section-title">Identitas</h2>
                <div class="info-row">
                    <div class="info-label">Siswa</div>
                    <div class="info-value">Ahmad Fauzi (Kelas 6A)</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Wali</div>
                    <div class="info-value">Bapak Fauzi</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Operator</div>
                    <div class="info-value">Budi Santoso</div>
                </div>
            </section>

            <section class="info-group">
                <h2 class="section-title">Detail Transfer</h2>
                <div class="info-row">
                    <div class="info-label">Bank Pengirim</div>
                    <div class="info-value">BRI - AHMAD FAUZI</div>
                </div>
                <div class="info-row">
                    <div class="info-label">No. Referensi</div>
                    <div class="info-value">789123456</div>
                </div>
            </section>

            <section class="info-group">
                <h2 class="section-title">Catatan Pembayaran</h2>
                <div class="notes">Pembayaran untuk bulan Mei 2024, sudah termasuk denda keterlambatan sebesar Rp 25.000,-</div>
            </section>

            <div class="verification">
                <p>No. Kwitansi: KW/2024/06/001</p>
                <p>Dicetak pada: 01 Juni 2024 15:30 WIB</p>
                <p style="margin-top: 20px;">Tanda Tangan</p>
                <div style="height: 50px; margin-top: 5px;"></div>
                <p>(Stempel Sekolah)</p>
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
