<x-wali-layout>
    <x-content>
        <x-col-lg-4>
            <x-widget color="primary" icon="ti-user" title="Jumlah Siswa" subtitle="Yang Diasuh">
                {{ $jumlahSiswa }}
            </x-widget>
        </x-col-lg-4>

        <x-col-lg-4>
            <x-widget color="danger" icon="ti-wallet" title="Tagihan" subtitle="Bulan Ini">
                Rp{{ number_format($tagihanBelumBayar, 0, ',', '.') }},-
            </x-widget>
        </x-col-lg-4>

        <x-col-lg-4>
            <x-widget color="success" icon="ti-check" title="Yang Telah Dibayar" subtitle="Bulan Ini">
                Rp{{ number_format($tagihanSudahBayar, 0, ',', '.') }},-
            </x-widget>
        </x-col-lg-4>

        <x-col-lg-4>
            <x-widget color="info" icon="ti-calendar" title="Total Tagihan" subtitle="Tahun {{ now()->year }}">
                Rp{{ number_format($totalTagihanTahunIni, 0, ',', '.') }},-
            </x-widget>
        </x-col-lg-4>

        <x-col-lg-4>
            <x-widget color="warning" icon="ti-bar-chart" title="Progres Pembayaran" subtitle="Bulan Ini">
                {{ $persentaseLunas }}%
            </x-widget>
        </x-col-lg-4>

        <x-col-lg-4>
            <x-widget color="purple" icon="ti-alarm-clock" title="Jatuh Tempo Terdekat" subtitle="Tanggal Jatuh Tempo">
                {{ $tagihanTerdekat ? \Carbon\Carbon::parse($tagihanTerdekat->jatuh_tempo)->translatedFormat('d F Y') : '-' }}
            </x-widget>
        </x-col-lg-4>

        <x-card>
            <x-card-header title="Riwayat Pembayaran">
                <div class="ibox-tools">
                    <a class="ibox-collapse"><i class="fa fa-minus"></i></a>
                </div>
            </x-card-header>
            <x-card-body>
                <x-table>
                    @slot('thead')
                        <tr>
                            <th>Kode Pembayaran</th>
                            <th>Siswa</th>
                            <th>Jenis Tagihan</th>
                            <th>Periode</th>
                            <th>Jumlah</th>
                            <th>Tanggal Bayar</th>
                            <th>Status</th>
                            <th>Keterangan</th>
                            <th>Kwitansi</th>
                        </tr>
                    @endslot
                    @forelse ($riwayat as $data)
                        <tr>
                            <td class="align-middle">{{ $data->kode_pembayaran }}</td>
                            <td class="align-middle">{{ $data->siswa->nama }}</td>
                            <td class="align-middle">SPP Bulan {{ $data->tagihan->bulan }}</td>
                            <td class="align-middle">{{ $data->tagihan->spp->periode ?? '-' }}</td>
                            <td class="align-middle">Rp{{ number_format($data->jumlah_bayar, 0, ',', '.') }},-</td>
                            <td class="align-middle">{{ $data->tanggal_bayar }}</td>
                            <td class="align-middle">
                                @php
                                    $badgeClass = match($data->status) {
                                        'pending' => 'info',
                                        'diterima' => 'success',
                                        'ditolak' => 'danger',
                                        default => 'secondary',
                                    };

                                    $statusText = match($data->status) {
                                        'pending' => 'Menunggu Konfirmasi',
                                        'diterima' => 'Diterima',
                                        'ditolak' => 'Ditolak',
                                        default => ucwords(str_replace('_', ' ', $data->status)),
                                    };
                                @endphp

                                <span class="badge badge-{{ $badgeClass }}">
                                    {{ $statusText }}
                                </span>
                            </td>
                            <td class="align-middle">{{ $data->keterangan }}</td>
                            <td class="align-middle">
                                @if ($data->status == 'diterima')
                                    <div class="d-flex justify-content-left align-items-left">
                                        <x-button-download route="{{ route('wali.kwitansi', $data->kode_pembayaran) }}"></x-button-download>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center">Tidak ada riwayat pembayaran</td>
                        </tr>
                    @endforelse
                </x-table>
            </x-card-body>
        </x-card>
    </x-content>
</x-wali-layout>
