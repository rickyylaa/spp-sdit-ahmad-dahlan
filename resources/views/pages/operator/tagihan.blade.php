<x-operator-layout>
    <x-breadcrumb title="Tagihan" route="{{ route('operator.dashboard') }}"></x-breadcrumb>
    <x-content>
        <x-card>
            <x-card-header title="Periode">
                <div class="ibox-tools">
                    <a class="ibox-collapse">
                        <i class="fa fa-minus"></i>
                    </a>
                </div>
            </x-card-header>
            <x-card-body>
                <form method="GET" action="{{ route('operator.tagihan') }}">
                    <div class="d-flex justify-content-between align-items-center gap-2">
                        <input type="hidden" name="cari" value="{{ request('cari') }}">
                        <select name="angkatan" id="angkatan" class="form-control mr-3">
                            <option value="">-- Pilih Angkatan --</option>
                            @foreach($angkatanList as $tahun)
                                <option value="{{ $tahun }}" {{ request('angkatan') == $tahun ? 'selected' : '' }}>
                                    {{ $tahun }}
                                </option>
                            @endforeach
                        </select>
                        <select name="periode" id="periode" class="form-control mr-3">
                            <option value="">-- Pilih Periode --</option>
                        </select>
                        <select name="bulan" id="bulan" class="form-control mr-3">
                            <option value="">-- Pilih Bulan --</option>
                        </select>
                        <button class="btn btn-primary">Filter</button>
                    </div>
                </form>
            </x-card-body>
        </x-card>
        <x-card>
            <x-card-header title="Data Tagihan">
                <div class="ibox-tools">
                    <a class="ibox-collapse">
                        <i class="fa fa-minus"></i>
                    </a>
                </div>
            </x-card-header>
            <x-card-body>
                <x-tagihan-search route="{{ route('operator.tagihan') }}">
                    @slot('option')
                        <option value="sudah_dibayar" {{ request('status') == 'sudah_dibayar' ? 'selected' : '' }}>Sudah Dibayar</option>
                        <option value="belum_dibayar" {{ request('status') == 'belum_dibayar' ? 'selected' : '' }}>Belum Dibayar</option>
                    @endslot
                    <x-button-generate target="generateTagihan"></x-button-generate>
                </x-tagihan-search>
                <x-table>
                    @slot('thead')
                        <tr>
                            <th width="1%">No</th>
                            <th>Siswa</th>
                            <th>Tahun Ajaran</th>
                            <th>Periode</th>
                            <th>Bulan/Tahun</th>
                            <th>Jatuh Tempo</th>
                            <th>Jumlah Tagihan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    @endslot
                    @forelse ($tagihan as $data)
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
                                <a href="{{ route('operator.tambahPembayaran') }}" class="btn btn-info btn-sm">Bayar</a>
                            </td>
                        </tr>
                    @empty
                        <tr class="align-middle">
                            <td colspan="10" class="text-center">Tidak ada data tagihan</td>
                        </tr>
                    @endforelse
                </x-table>
            </x-card-body>
        </x-card>
    </x-content>

    @push('modal')
        <x-modal target="generateTagihan" title="Generate Tagihan Baru" size="modal-lg">
            <ul class="nav nav-tabs tabs-line">
                <li class="nav-item">
                    <a href="#keseluruhan" class="nav-link active" data-toggle="tab">
                        Tagihan Keseluruhan
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#siswa_tertentu" class="nav-link" data-toggle="tab">
                        Siswa Tertentu
                    </a>
                </li>
            </ul>
            <div class="tab-content">
                <div class="tab-pane fade show active" id="keseluruhan">
                    <form method="POST" action="{{ route('operator.generate_tagihanKeseluruhan') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="row mb-2">
                            <div class="col-12 mb-3">
                                <label for="spp_id">Pilih Periode<span class="text-danger">*</span></label>
                                <select name="spp_id" id="spp_id" class="form-control" required>
                                    <option value="" disabled {{ old('spp_id') == '' ? 'selected' : '' }}>Pilih salah satu</option>
                                    @foreach ($spp as $item)
                                        <option value="{{ $item->id }}">{{ $item->periode }}</option>
                                    @endforeach
                                </select>
                                @error('spp_id') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <x-button-modal></x-button-modal>
                    </form>
                </div>
                <div class="tab-pane fade" id="siswa_tertentu">
                    <form method="POST" action="{{ route('operator.generate_tagihanSiswaTertentu') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="row mb-2">
                            <div class="col-12 mb-3">
                                <label for="spp_id">Pilih Periode<span class="text-danger">*</span></label>
                                <select name="spp_id" id="spp_id" class="form-control" required>
                                    <option value="" disabled {{ old('spp_id') == '' ? 'selected' : '' }}>Pilih salah satu</option>
                                    @foreach ($spp as $item)
                                        <option value="{{ $item->id }}">{{ $item->periode }}</option>
                                    @endforeach
                                </select>
                                @error('spp_id') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>
                            <div class="col-12 mb-3">
                                <label for="siswa_id">Pilih Siswa<span class="text-danger">*</span></label>
                                <select name="siswa_id" id="siswa_id" class="form-control" required>
                                    <option value="" disabled {{ old('siswa_id') == '' ? 'selected' : '' }}>Pilih salah satu</option>
                                    @foreach ($siswa as $item)
                                        <option value="{{ $item->id }}">{{ $item->nama }}</option>
                                    @endforeach
                                </select>
                                @error('siswa_id') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <x-button-modal></x-button-modal>
                    </form>
                </div>
            </div>
        </x-modal>
    @endpush

    @push('script')
        <script>
            const dataFilter = @json($dataFilter);

            const tahunSelect = document.querySelector('#angkatan');
            const periodeSelect = document.querySelector('#periode');
            const bulanSelect = document.querySelector('#bulan');

            tahunSelect.addEventListener('change', function () {
                const selectedTahun = this.value;

                periodeSelect.innerHTML = '<option value="">-- Pilih Periode --</option>';
                bulanSelect.innerHTML = '<option value="">-- Pilih Bulan --</option>';

                if (selectedTahun && dataFilter[selectedTahun]) {
                    const periodeSet = new Set();
                    const bulanSet = new Set();

                    dataFilter[selectedTahun].forEach(item => {
                        periodeSet.add(item.periode);
                        item.bulan.forEach(b => bulanSet.add(b));
                    });

                    Array.from(periodeSet).forEach(p => {
                        const option = document.createElement('option');
                        option.value = p;
                        option.textContent = p;
                        if (p === "{{ request('periode') }}") option.selected = true;
                        periodeSelect.appendChild(option);
                    });

                    Array.from(bulanSet).forEach(b => {
                        const option = document.createElement('option');
                        option.value = b;
                        option.textContent = b;
                        if (b === "{{ request('bulan') }}") option.selected = true;
                        bulanSelect.appendChild(option);
                    });
                }
            });

            document.addEventListener('DOMContentLoaded', function () {
                if (tahunSelect.value) {
                    tahunSelect.dispatchEvent(new Event('change'));
                }
            });
        </script>
    @endpush
</x-operator-layout>
