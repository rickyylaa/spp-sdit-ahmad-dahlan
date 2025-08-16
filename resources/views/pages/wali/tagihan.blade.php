<x-wali-layout>
    <x-breadcrumb title="Tagihan" route="{{ route('wali.dashboard') }}"></x-breadcrumb>
    <x-content>
        <x-card>
            <x-card-header title="Data Tagihan">
                <div class="ibox-tools">
                    <a class="ibox-collapse"><i class="fa fa-minus"></i></a>
                </div>
            </x-card-header>
            <x-card-body>
                <x-tagihan-search route="{{ route('wali.tagihan') }}">
                    @slot('option')
                        <option value="sudah_dibayar" {{ request('status') == 'sudah_dibayar' ? 'selected' : '' }}>Sudah Dibayar</option>
                        <option value="belum_dibayar" {{ request('status') == 'belum_dibayar' ? 'selected' : '' }}>Belum Dibayar</option>
                    @endslot
                </x-tagihan-search>
                <x-table>
                    @slot('thead')
                        <tr>
                            <th width="1%">No</th>
                            <th>Siswa</th>
                            <th>Angkatan</th>
                            <th>Periode</th>
                            <th>Bulan/Tahun</th>
                            <th>Jatuh Tempo</th>
                            <th>Jumlah Tagihan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    @endslot
                    @forelse ($tagihan as $index => $data)
                        <tr>
                            <td class="text-center align-middle">{{ $loop->iteration }}</td>
                            <td class="align-middle">
                                <ul class="media-list media-list-divider m-0">
                                        <li class="media">
                                            <a class="media-img" href="javascript:;">
                                                <img src="{{ asset($data->siswa->getFoto()) }}" width="50px;">
                                            </a>
                                            <div class="media-body">
                                                <div class="media-heading">
                                                    <a href="javascript:;">{{ $data->siswa->nama }}</a>
                                                </div>
                                                <div class="font-13">{{ ucwords($data->siswa->nisn) }}</div>
                                            </div>
                                        </li>
                                    </ul>
                                </td>
                            <td class="align-middle">{{ $data->spp->angkatan }}</td>
                            <td class="align-middle">{{ $data->spp->periode }}</td>
                            <td class="align-middle">{{ ucwords($data->bulan) }}</td>
                            <td class="align-middle">
                                {{ \Carbon\Carbon::parse($data->jatuh_tempo)->translatedFormat('d F Y') }}
                            </td>
                            <td class="align-middle">Rp{{ number_format($data->jumlah_tagihan, 0, ',', '.') }},-</td>
                            <td class="align-middle">
                                <span class="badge badge-{{ $data->status == 'sudah_dibayar' ? 'success' : 'danger' }}">
                                    {{ ucwords(str_replace('_', ' ', $data->status)) }}
                                </span>
                            </td>
                            <td class="align-middle">
                                <a href="{{ route('wali.pembayaran') }}" class="btn btn-info btn-sm">Bayar</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center">Tidak ada tagihan</td>
                        </tr>
                    @endforelse
                </x-table>
            </x-card-body>
        </x-card>
    </x-content>
</x-wali-layout>
