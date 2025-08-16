<x-kepsek-layout>
    <x-content>
        <x-col-lg-3>
            <x-widget color="ebony" icon="ti-user" title="Kepala Sekolah" subtitle="Total Kepala Sekolah">
                {{ $totalKepsek }}
            </x-widget>
        </x-col-lg-3>

        <x-col-lg-3>
            <x-widget color="teal" icon="ti-user" title="Operator" subtitle="Total Operator">
                {{ $totalOperator }}
            </x-widget>
        </x-col-lg-3>

        <x-col-lg-3>
            <x-widget color="primary" icon="ti-user" title="Siswa" subtitle="Total Siswa">
                {{ $totalSiswa }}
            </x-widget>
        </x-col-lg-3>

        <x-col-lg-3>
            <x-widget color="info" icon="ti-user" title="Wali" subtitle="Total Wali">
                {{ $totalWali }}
            </x-widget>
        </x-col-lg-3>

        <x-col-lg-6>
            <x-widget color="danger" icon="ti-agenda" title="Tagihan" subtitle="Tagihan Belum Dibayar Bulan Ini">
                {{ $totalTagihan }}
            </x-widget>
        </x-col-lg-6>

        <x-col-lg-6>
            <x-widget color="pink" icon="ti-pie-chart" title="Nominal" subtitle="Tagihan Bulan Ini">
                Rp{{ number_format($jumlahTagihan, 0, ',', '.') }},-
            </x-widget>
        </x-col-lg-6>

        <x-card-6>
            <x-card-header title="Rangkuman Laporan Perbulan">
                <div class="ibox-tools">
                    <a class="ibox-collapse">
                        <i class="fa fa-minus"></i>
                    </a>
                </div>
            </x-card-header>
            <x-card-body>
                <x-table>
                    @slot('thead')
                        <tr>
                            <th width="1%">No</th>
                            <th>Nama Siswa</th>
                            <th>Total Sudah Dibayar</th>
                            <th>Jumlah Tagihan</th>
                        </tr>
                    @endslot
                    @php $no = 1; @endphp
                    @foreach($laporanPerbulan as $siswaId => $tagihans)
                        <tr>
                            <td>{{ $no++ }}</td>
                            <td>{{ $tagihans->first()->siswa->nama ?? '-' }}</td>
                            <td>Rp{{ number_format($tagihans->sum('jumlah_tagihan'), 0, ',', '.') }},-</td>
                            <td>{{ $tagihans->count() }}</td>
                        </tr>
                    @endforeach
                </x-table>
            </x-card-body>
        </x-card-6>

        <x-card-6>
            <x-card-header title="Rangkuman Tunggakan Perbulan">
                <div class="ibox-tools">
                    <a class="ibox-collapse">
                        <i class="fa fa-minus"></i>
                    </a>
                </div>
            </x-card-header>
            <x-card-body>
                <x-table>
                    @slot('thead')
                        <tr>
                            <th width="1%">No</th>
                            <th>Nama Siswa</th>
                            <th>Total Tunggakan</th>
                            <th>Jumlah Tagihan</th>
                        </tr>
                    @endslot
                    @php $no = 1; @endphp
                    @foreach($tunggakanPerbulan as $siswaId => $tagihans)
                        <tr>
                            <td>{{ $no++ }}</td>
                            <td>{{ $tagihans->first()->siswa->nama ?? '-' }}</td>
                            <td>Rp{{ number_format($tagihans->sum('jumlah_tagihan'), 0, ',', '.') }},-</td>
                            <td>{{ $tagihans->count() }}</td>
                        </tr>
                    @endforeach
                </x-table>
            </x-card-body>
        </x-card-6>
    </x-content>
</x-kepsek-layout>
