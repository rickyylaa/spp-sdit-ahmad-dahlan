<x-admin-layout>
    <x-breadcrumb title="Siswa" route="{{ route('admin.dashboard') }}"></x-breadcrumb>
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
                <x-input-search route="{{ route('admin.siswa') }}">
                    <x-button-add target="tambahSiswa"></x-button-add>
                </x-input-search>
                <x-table>
                    @slot('thead')
                        <tr>
                            <th width="1%">No</th>
                            <th>Siswa</th>
                            <th>Kelas</th>
                            <th>TTL</th>
                            <th>Jenis Kelamin</th>
                            <th>Agama</th>
                            <th>Angkatan</th>
                            <th>Aksi</th>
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
                                <td class="align-middle">{{ ucwords($data->kelas->nama_kelas) }}</td>
                                <td class="align-middle">{{ $data->tempat_lahir }}, {{ \Carbon\Carbon::parse($data->tanggal_lahir)->translatedFormat('d F Y') }}</td>
                                <td class="align-middle">
                                    {{ str_replace(' ', '-', ucwords(str_replace('-', ' ', $data->jenis_kelamin))) }}
                                </td>
                                <td class="align-middle">{{ ucwords($data->agama) }}</td>
                                <td class="align-middle">{{ $data->angkatan }}</td>
                                <td class="align-middle">
                                    <div class="d-flex justify-content-center align-items-center">
                                        <x-button-edit target="editSiswa" id="{{ $data->id }}"></x-button-edit>
                                        <x-button-delete id="{{ $data->id }}" resource="admin/siswa"></x-button-delete>
                                    </div>
                                </td>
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

    @push('modal')
        <x-modal target="tambahSiswa" title="Tambah Siswa" size="modal-lg">
            <form method="POST" action="{{ route('admin.tambahSiswa') }}" enctype="multipart/form-data">
                @csrf
                <div class="row mb-2">
                    <div class="col-md-6 mb-3">
                        <label for="tambah_nisn">NISN (Nomor Induk Siswa Nasional)<span class="text-danger">*</span></label>
                        <input type="text" name="tambah_nisn" id="tambah_nisn" class="form-control" value="{{ old('tambah_nisn') }}"
                            placeholder="Nomor Induk Pegawai" maxlength="10"
                            oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);" required>
                        @error('tambah_nisn') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="tambah_nama">Nama<span class="text-danger">*</span></label>
                        <input type="text" name="tambah_nama" id="tambah_nama" class="form-control" value="{{ old('tambah_nama') }}" placeholder="Nama" required>
                        @error('tambah_nama') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="tambah_tempat_lahir">Tempat Lahir<span class="text-danger">*</span></label>
                        <input type="text" name="tambah_tempat_lahir" id="tambah_tempat_lahir" class="form-control" value="{{ old('tambah_tempat_lahir') }}" placeholder="Tempat Lahir" required>
                        @error('tambah_tempat_lahir') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="tambah_tanggal_lahir">Tanggal Lahir<span class="text-danger">*</span></label>
                        <input type="date" name="tambah_tanggal_lahir" id="tambah_tanggal_lahir" class="form-control" value="{{ old('tambah_tanggal_lahir') }}" required>
                        @error('tambah_tanggal_lahir') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="tambah_kelas_id">Kelas<span class="text-danger">*</span></label>
                        <select name="tambah_kelas_id" id="tambah_kelas_id" class="form-control" required>
                            <option value="" disabled {{ old('tambah_kelas_id') == '' ? 'selected' : '' }}>Pilih salah satu</option>
                            @foreach ($kelas as $item)
                                <option value="{{ $item->id }}">{{ $item->nama_kelas }}</option>
                            @endforeach
                        </select>
                        @error('tambah_kelas_id') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="tambah_wali_id">Wali<span class="text-danger">*</span></label>
                        <select name="tambah_wali_id" id="tambah_wali_id" class="form-control" required>
                            <option value="" disabled {{ old('tambah_wali_id') == '' ? 'selected' : '' }}>Pilih salah satu</option>
                            @foreach ($wali as $item)
                                <option value="{{ $item->id }}">{{ $item->nama }}</option>
                            @endforeach
                        </select>
                        @error('tambah_wali_id') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="tambah_jenis_kelamin">Jenis Kelamin<span class="text-danger">*</span></label>
                        <select name="tambah_jenis_kelamin" id="tambah_jenis_kelamin" class="form-control" required>
                            <option value="laki-laki" {{ old('tambah_jenis_kelamin') == 'laki-laki' ? 'selected' : '' }}>Laki-Laki</option>
                            <option value="perempuan" {{ old('tambah_jenis_kelamin') == 'perempuan' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                        @error('tambah_jenis_kelamin') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="tambah_agama">Agama<span class="text-danger">*</span></label>
                        <select name="tambah_agama" id="tambah_agama" class="form-control" required>
                            <option value="islam" {{ old('tambah_agama') == 'islam' ? 'selected' : '' }}>Islam</option>
                            <option value="kristen" {{ old('tambah_agama') == 'kristen' ? 'selected' : '' }}>Kristen</option>
                            <option value="katolik" {{ old('tambah_agama') == 'katolik' ? 'selected' : '' }}>Katolik</option>
                            <option value="hindu" {{ old('tambah_agama') == 'hindu' ? 'selected' : '' }}>Hindu</option>
                            <option value="budha" {{ old('tambah_agama') == 'budha' ? 'selected' : '' }}>Budha</option>
                            <option value="konghucu" {{ old('tambah_agama') == 'konghucu' ? 'selected' : '' }}>Konghucu</option>
                        </select>
                        @error('tambah_agama') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="tambah_angkatan">Angkatan<span class="text-danger">*</span></label>
                        <input type="text" name="tambah_angkatan" id="tambah_angkatan" class="form-control" value="{{ old('tambah_angkatan') }}"
                            placeholder="Angkatan" maxlength="4"
                            oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 4);" required>
                        @error('tambah_angkatan') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="tambah_asal_sekolah">Asal Sekolah</label>
                        <input type="text" name="tambah_asal_sekolah" id="tambah_asal_sekolah" class="form-control" value="{{ old('tambah_asal_sekolah') }}" placeholder="Untuk siswa pindahan, jadi dikosongkan saja">
                        @error('tambah_asal_sekolah') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-12 mb-3">
                        <label for="tambah_foto">Foto</label>
                        <input type="file" name="tambah_foto" id="tambah_foto" class="form-control">
                        @error('tambah_foto') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                </div>
                <x-button-modal></x-button-modal>
            </form>
        </x-modal>

        <x-modal target="editSiswa" title="Edit Siswa" size="modal-lg">
            <form method="POST" enctype="multipart/form-data">
                @csrf @method('PUT')
                <div class="row mb-2">
                    <div class="col-md-6 mb-3">
                        <label for="edit_nisn">NISN (Nomor Induk Siswa Nasional)<span class="text-danger">*</span></label>
                        <input type="text" name="edit_nisn" id="edit_nisn" class="form-control" value="{{ old('edit_nisn') }}"
                            placeholder="Nomor Induk Pegawai" maxlength="10"
                            oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);" required>
                        @error('edit_nisn') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="edit_nama">Nama<span class="text-danger">*</span></label>
                        <input type="text" name="edit_nama" id="edit_nama" class="form-control" value="{{ old('edit_nama') }}" placeholder="Nama" required>
                        @error('edit_nama') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="edit_tempat_lahir">Tempat Lahir<span class="text-danger">*</span></label>
                        <input type="text" name="edit_tempat_lahir" id="edit_tempat_lahir" class="form-control" value="{{ old('edit_tempat_lahir') }}" placeholder="Tempat Lahir" required>
                        @error('edit_tempat_lahir') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="edit_tanggal_lahir">Tanggal Lahir<span class="text-danger">*</span></label>
                        <input type="date" name="edit_tanggal_lahir" id="edit_tanggal_lahir" class="form-control" value="{{ old('edit_tanggal_lahir') }}" required>
                        @error('edit_tanggal_lahir') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="edit_kelas_id">Kelas<span class="text-danger">*</span></label>
                        <select name="edit_kelas_id" id="edit_kelas_id" class="form-control" required>
                            <option value="" disabled {{ old('edit_kelas_id') == '' ? 'selected' : '' }}>Pilih salah satu</option>
                            @foreach ($kelas as $item)
                                <option value="{{ $item->id }}">{{ $item->nama_kelas }}</option>
                            @endforeach
                        </select>
                        @error('edit_kelas_id') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="edit_wali_id">Wali<span class="text-danger">*</span></label>
                        <select name="edit_wali_id" id="edit_wali_id" class="form-control" required>
                            <option value="" disabled {{ old('edit_wali_id') == '' ? 'selected' : '' }}>Pilih salah satu</option>
                            @foreach ($wali as $item)
                                <option value="{{ $item->id }}">{{ $item->nama }}</option>
                            @endforeach
                        </select>
                        @error('edit_wali_id') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="edit_jenis_kelamin">Jenis Kelamin<span class="text-danger">*</span></label>
                        <select name="edit_jenis_kelamin" id="edit_jenis_kelamin" class="form-control" required>
                            <option value="laki-laki" {{ old('edit_jenis_kelamin') == 'laki-laki' ? 'selected' : '' }}>Laki-Laki</option>
                            <option value="perempuan" {{ old('edit_jenis_kelamin') == 'perempuan' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                        @error('edit_jenis_kelamin') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="edit_agama">Agama<span class="text-danger">*</span></label>
                        <select name="edit_agama" id="edit_agama" class="form-control" required>
                            <option value="islam" {{ old('edit_agama') == 'islam' ? 'selected' : '' }}>Islam</option>
                            <option value="kristen" {{ old('edit_agama') == 'kristen' ? 'selected' : '' }}>Kristen</option>
                            <option value="katolik" {{ old('edit_agama') == 'katolik' ? 'selected' : '' }}>Katolik</option>
                            <option value="hindu" {{ old('edit_agama') == 'hindu' ? 'selected' : '' }}>Hindu</option>
                            <option value="budha" {{ old('edit_agama') == 'budha' ? 'selected' : '' }}>Budha</option>
                            <option value="konghucu" {{ old('edit_agama') == 'konghucu' ? 'selected' : '' }}>Konghucu</option>
                        </select>
                        @error('edit_agama') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="edit_angkatan">Angkatan<span class="text-danger">*</span></label>
                        <input type="text" name="edit_angkatan" id="edit_angkatan" class="form-control" value="{{ old('edit_angkatan') }}"
                            placeholder="Angkatan" maxlength="4"
                            oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 4);" required>
                        @error('edit_angkatan') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="edit_asal_sekolah">Asal Sekolah</label>
                        <input type="text" name="edit_asal_sekolah" id="edit_asal_sekolah" class="form-control" value="{{ old('edit_asal_sekolah') }}" placeholder="Untuk siswa pindahan, jadi dikosongkan saja">
                        @error('edit_asal_sekolah') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-12 mb-3">
                        <label for="edit_foto">Foto</label>
                        <input type="file" name="edit_foto" id="edit_foto" class="form-control">
                        @error('edit_foto') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-12 mb-3">
                        <label>Foto Sebelumnya</label>
                        <div class="text-center" id="preview-foto"></div>
                    </div>
                </div>
                <x-button-modal></x-button-modal>
            </form>
        </x-modal>
    @endpush

    @push('script')
        <x-confirm-delete></x-confirm-delete>

        <script>
            $('#editSiswa').on('show.bs.modal', function(event) {
                var button = $(event.relatedTarget);
                var id = button.data('id');

                $.get('/admin/siswa/' + id + '/edit', function(data) {
                    var modal = $(this);
                    modal.find('#edit_kelas_id').val(data.kelas_id);
                    modal.find('#edit_wali_id').val(data.wali_id);
                    modal.find('#edit_nisn').val(data.nisn);
                    modal.find('#edit_nama').val(data.nama);
                    modal.find('#edit_tempat_lahir').val(data.tempat_lahir);
                    modal.find('#edit_tanggal_lahir').val(data.tanggal_lahir);
                    modal.find('#edit_jenis_kelamin').val(data.jenis_kelamin);
                    modal.find('#edit_agama').val(data.agama);
                    modal.find('#edit_angkatan').val(data.angkatan);
                    modal.find('#edit_asal_sekolah').val(data.asal_sekolah);

                    var previewContainer = modal.find('#preview-foto');
                    previewContainer.empty();
                    if (data.foto) {
                        var imgUrl = '../storage/' + data.foto;
                        previewContainer.append(`
                            <img src="${imgUrl}" alt="Foto" width="300" class="img-fluid">
                        `);
                    }

                    modal.find('form').attr('action', '/admin/siswa/' + id + '/update');
                }.bind(this));
            });
        </script>
    @endpush
</x-admin-layout>
