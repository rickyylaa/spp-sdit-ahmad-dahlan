<x-operator-layout>
    <x-breadcrumb title="Siswa" route="{{ route('operator.dashboard') }}"></x-breadcrumb>
    <x-content>
        <x-card>
            <x-card-header title="Data Siswa">
                <div class="ibox-tools">
                    <a class="ibox-collapse">
                        <i class="fa fa-minus"></i>
                    </a>
                </div>
            </x-card-header>
            <x-card-body>
                <x-input-search route="{{ route('operator.siswa') }}">
                </x-input-search>
                <x-table>
                    @slot('thead')
                        <tr>
                            <th width="1%">No</th>
                            <th>Siswa</th>
                            <th>Wali</th>
                            <th>Kelas</th>
                            <th>TTL</th>
                            <th>Jenis Kelamin</th>
                            <th>Agama</th>
                            <th>Angkatan</th>
                        </tr>
                    @endslot
                    @if (count($siswa) > 0)
                        @foreach ($siswa as $index => $data)
                            <tr>
                                <td class="text-center align-middle">{{ $siswa->firstItem() + $index }}</td>
                                <td class="align-middle">
                                    <ul class="media-list media-list-divider m-0">
                                        <li class="media">
                                            <a class="media-img" href="javascript:;">
                                                <img src="{{ asset($data->getFoto()) }}" width="50px;">
                                            </a>
                                            <div class="media-body">
                                                <div class="media-heading">
                                                    <a href="javascript:;">{{ $data->nama }}</a>
                                                </div>
                                                <div class="font-13">{{ ucwords($data->nisn) }}</div>
                                            </div>
                                        </li>
                                    </ul>
                                </td>
                                <td class="align-middle">
                                    <ul class="media-list media-list-divider m-0">
                                        <li class="media">
                                            <div class="media-body">
                                                <div class="media-heading">
                                                    <a href="javascript:;">{{ $data->wali->nama }}</a>
                                                </div>
                                                <div class="font-13">{{ ucwords($data->wali->pekerjaan) }}</div>
                                            </div>
                                        </li>
                                    </ul>
                                </td>
                                <td class="align-middle">{{ ucwords($data->kelas->nama_kelas) }}</td>
                                <td class="align-middle">{{ $data->tempat_lahir }}, {{ \Carbon\Carbon::parse($data->tanggal_lahir)->translatedFormat('d F Y') }}</td>
                                <td class="align-middle">{{ ucwords($data->agama) }}</td>
                                <td class="align-middle">
                                    {{ str_replace(' ', '-', ucwords(str_replace('-', ' ', $data->jenis_kelamin))) }}
                                </td>
                                <td class="align-middle">{{ $data->angkatan }}</td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="10" class="text-center">Tidak ada data siswa</td>
                        </tr>
                    @endif
                </x-table>
                <x-pagination :paginator="$siswa"></x-pagination>
            </x-card-body>
        </x-card>
    </x-content>
</x-operator-layout>
