<x-kepsek-layout>
    <x-breadcrumb title="Laporan" route="{{ route('kepsek.dashboard') }}"></x-breadcrumb>
    <x-content>
        <x-card>
            <x-card-header title="Filter Periode">
                <div class="ibox-tools">
                    <a class="ibox-collapse">
                        <i class="fa fa-minus"></i>
                    </a>
                </div>
            </x-card-header>
            <x-card-body>
                <form method="GET" action="{{ route('kepsek.laporan') }}">
                    <div class="row">
                        <div class="col-md-3">
                            <select name="bulan" id="bulan" class="form-control">
                                <option value="">-- Pilih Bulan --</option>
                                @foreach($bulanOptions as $bulan)
                                    <option value="{{ $bulan }}" {{ request('bulan') == $bulan ? 'selected' : '' }}>
                                        {{ $bulan }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select name="tahun" id="tahun" class="form-control">
                                <option value="">-- Pilih Tahun --</option>
                                @foreach($tahunOptions as $tahun)
                                    <option value="{{ $tahun }}" {{ request('tahun') == $tahun ? 'selected' : '' }}>
                                        {{ $tahun }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select name="status" id="status" class="form-control">
                                <option value="">-- Pilih Status --</option>
                                @foreach($statusOptions as $key => $value)
                                    <option value="{{ $key }}" {{ request('status') == $key ? 'selected' : '' }}>
                                        {{ $value }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <button type="submit" class="btn btn-primary btn-block">Filter</button>
                            @if(request()->has('bulan') || request()->has('tahun') || request()->has('status'))
                                <a href="{{ route('kepsek.laporan') }}" class="btn btn-secondary btn-block mt-2">Reset Filter</a>
                            @endif
                        </div>
                    </div>
                </form>
            </x-card-body>
        </x-card>
        <x-card>
            <x-card-header title="Data Pembayaran">
                <div class="ibox-tools">
                    @if($hasFilter)
                        <a href="{{ route('kepsek.laporanExport', request()->query()) }}" target="_blank" class="btn btn-success text-white text-sm" id="exportButton">
                            <i class="fa fa-file-pdf"></i> Export PDF
                        </a>
                    @else
                        <button class="btn btn-secondary text-white text-sm" disabled
                                title="Harap terapkan filter terlebih dahulu">
                            <i class="fa fa-file-pdf"></i> Export PDF
                        </button>
                    @endif
                </div>
            </x-card-header>
            <x-card-body>
                @if(!$hasFilter)
                    <div class="alert alert-info">
                        <i class="fa fa-info-circle"></i> Silakan terapkan filter untuk melihat data laporan
                    </div>
                @else
                    <x-table>
                        @slot('thead')
                            <tr>
                                <th>No</th>
                                <th>Siswa</th>
                                <th>Bulan</th>
                                <th>Jatuh Tempo</th>
                                <th>Jumlah Tagihan</th>
                                <th>Status</th>
                            </tr>
                        @endslot

                        @forelse($tagihans as $tagihan)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $tagihan->siswa->nama ?? 'N/A' }}</td>
                                <td>{{ $tagihan->bulan }}</td>
                                <td>
                                    @php
                                        $jatuhTempo = Carbon\Carbon::parse($tagihan->jatuh_tempo);
                                        echo $jatuhTempo->translatedFormat('d F Y');
                                    @endphp
                                </td>
                                <td>Rp {{ number_format($tagihan->jumlah_tagihan, 0, ',', '.') }}</td>
                                <td>
                                    <span class="badge badge-{{ $tagihan->status == 'sudah_dibayar' ? 'success' : 'danger' }}">
                                        {{ ucwords(str_replace('_', ' ', $tagihan->status)) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">Tidak ada data ditemukan</td>
                            </tr>
                        @endforelse

                        @if($tagihans->isNotEmpty())
                            @slot('tfoot')
                                <tr>
                                    <th colspan="4" class="text-right">
                                        @if(request('status'))
                                            Total {{ $statusOptions[request('status')] ?? '' }}:
                                        @else
                                            Total Sudah Dibayar:
                                        @endif
                                    </th>
                                    <th>Rp {{ number_format($total, 0, ',', '.') }}</th>
                                    <th></th>
                                </tr>
                            @endslot
                        @endif
                    </x-table>
                @endif
            </x-card-body>
        </x-card>
    </x-content>
</x-kepsek-layout>
