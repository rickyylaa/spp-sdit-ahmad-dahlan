<x-admin-layout>
    <x-breadcrumb title="Wali" route="{{ route('admin.dashboard') }}"></x-breadcrumb>
    <x-content>
        <x-card>
            <x-card-header title="Data Wali">
                <div class="ibox-tools">
                    <a class="ibox-collapse">
                        <i class="fa fa-minus"></i>
                    </a>
                </div>
            </x-card-header>
            <x-card-body>
                <x-input-search route="{{ route('admin.wali') }}">
                    <x-button-add target="tambahWali"></x-button-add>
                </x-input-search>
                <x-table>
                    @slot('thead')
                        <tr>
                            <th width="1%">No</th>
                            <th>Wali</th>
                            <th>Jenis Kelamin</th>
                            <th>Agama</th>
                            <th>Telepon</th>
                            <th>Pekerjaan</th>
                            <th>Aksi</th>
                        </tr>
                    @endslot
                    @if (count($wali) > 0)
                        @foreach ($wali as $index => $data)
                            <tr>
                                <td class="text-center align-middle">{{ $wali->firstItem() + $index }}</td>
                                <td class="align-middle">
                                    <ul class="media-list media-list-divider m-0">
                                        <li class="media">
                                            <a class="media-img" href="javascript:;">
                                                <img src="{{ asset($data->getFoto()) }}" width="50px;">
                                            </a>
                                            <div class="media-body">
                                                <div class="media-heading">
                                                    <a href="javascript:;">{{ $data->nama }} ({{ ucwords($data->hubungan) }})</a>
                                                </div>
                                                <div class="font-13">{{ $data->nik }}</div>
                                            </div>
                                        </li>
                                    </ul>
                                </td>
                                <td class="align-middle">{{ str_replace(' ', '-', ucwords(str_replace('-', ' ', $data->jenis_kelamin))) }}</td>
                                <td class="align-middle">{{ ucwords($data->agama) }}</td>
                                <td class="align-middle">
                                    <a href="https://wa.me/{{ $data->getNoHP() }}" target="_blank" class="text-info">
                                        {{ $data->getNoHP() }}
                                    </a>
                                </td>
                                <td class="align-middle">{{ ucwords($data->pekerjaan) }}</td>
                                <td class="align-middle">
                                    <div class="d-flex justify-content-center align-items-center">
                                        <x-button-edit target="editWali" id="{{ $data->id }}"></x-button-edit>
                                        <x-button-delete id="{{ $data->id }}" resource="admin/wali"></x-button-delete>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="10" class="text-center">Tidak ada data wali</td>
                        </tr>
                    @endif
                </x-table>
                <x-pagination :paginator="$wali"></x-pagination>
            </x-card-body>
        </x-card>
    </x-content>

    @push('modal')
        <x-modal target="tambahWali" title="TambahWali" size="modal-lg">
            <form method="POST" action="{{ route('admin.tambahWali') }}" enctype="multipart/form-data">
                @csrf
                <div class="row mb-2">
                    <div class="col-md-6 mb-3">
                        <label for="tambah_nik">NIK (Nomor Induk Kependudukan)<span class="text-danger">*</span></label>
                        <input type="text" name="tambah_nik" id="tambah_nik" class="form-control" value="{{ old('tambah_nik') }}" placeholder="Nomor Induk Kependudukan" maxlength="16" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 16);" required>
                        @error('tambah_nik') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="tambah_nama">Nama<span class="text-danger">*</span></label>
                        <input type="text" name="tambah_nama" id="tambah_nama" class="form-control" value="{{ old('tambah_nama') }}" placeholder="Nama" required>
                        @error('tambah_nama') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="tambah_no_hp">No HP<span class="text-danger">*</span></label>
                        <div class="form-group">
                            <div class="input-group">
                                <div class="input-group-addon">+62</div>
                                <input type="text" name="tambah_no_hp" id="tambah_no_hp" class="form-control" value="{{ old('tambah_no_hp') }}" placeholder="Contoh: 81234****" maxlength="15" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 15);" required>
                            </div>
                            @error('tambah_no_hp') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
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
                        <label for="tambah_pekerjaan">Pekerjaan <span class="text-danger">*</span></label>
                        <select name="tambah_pekerjaan" id="tambah_pekerjaan" class="form-control" required>
                            @php
                                $daftarPekerjaan = [
                                    'Tidak Bekerja',
                                    'Petani/Nelayan',
                                    'Buruh',
                                    'Karyawan Swasta',
                                    'Pegawai Negeri (PNS/TNI/Polri)',
                                    'Wiraswasta',
                                    'Guru/Dosen',
                                    'Tenaga Kesehatan',
                                    'Ibu Rumah Tangga',
                                    'Pensiunan',
                                    'Lainnya'
                                ];
                            @endphp
                            <option value="" disabled {{ old('tambah_pekerjaan') == '' ? 'selected' : '' }}>Pilih salah satu</option>
                            @foreach ($daftarPekerjaan as $pekerjaan)
                                <option value="{{ $pekerjaan }}" {{ old('tambah_pekerjaan') == $pekerjaan ? 'selected' : '' }}>
                                    {{ $pekerjaan }}
                                </option>
                            @endforeach
                        </select>
                        @error('tambah_pekerjaan') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="tambah_hubungan">Hubungan<span class="text-danger">*</span></label>
                        <select name="tambah_hubungan" id="tambah_hubungan" class="form-control" required>
                            <option value="" disabled {{ old('tambah_hubungan') == '' ? 'selected' : '' }}>Pilih salah satu</option>
                            <option value="ayah" {{ old('tambah_hubungan') == 'ayah' ? 'selected' : '' }}>Ayah</option>
                            <option value="ibu" {{ old('tambah_hubungan') == 'ibu' ? 'selected' : '' }}>Ibu</option>
                            <option value="wali" {{ old('tambah_hubungan') == 'wali' ? 'selected' : '' }}>Wali</option>
                        </select>
                        @error('tambah_hubungan') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-12 mb-3">
                        <label for="tambah_foto">Foto</label>
                        <input type="file" name="tambah_foto" id="tambah_foto" class="form-control">
                        @error('tambah_foto') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-12 mb-3">
                        <label for="tambah_alamat">Alamat</label>
                        <textarea name="tambah_alamat" id="tambah_alamat" class="form-control" rows="3">{{ old('tambah_alamat') }}</textarea>
                        @error('tambah_alamat') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                </div>
                <x-button-modal></x-button-modal>
            </form>
        </x-modal>

        <x-modal target="editWali" title="EditWali" size="modal-lg">
            <form method="POST" enctype="multipart/form-data">
                @csrf @method('PUT') <input type="hidden" name="user_id" id="user_id" value="{{ old('user_id') }}">
                <div class="row mb-2">
                    <div class="col-12 mb-3">
                        <label for="edit_username">Username<span class="text-danger">*</span></label>
                        <input type="text" name="edit_username" id="edit_username" class="form-control" value="{{ old('edit_username') }}" placeholder="Username" required>
                        @error('edit_username') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="edit_password">Password<span class="text-danger">*</span></label>
                        <input type="password" name="edit_password" id="edit_password" class="form-control" placeholder="Kosongkan jika tidak ingin mengganti password">
                        @error('edit_password') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="edit_password_confirmation">Konfirmasi Password<span class="text-danger">*</span></label>
                        <input type="password" name="edit_password_confirmation" id="edit_password_confirmation" class="form-control" placeholder="Kosongkan jika tidak ingin mengganti password">
                        @error('edit_password_confirmation') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-12 mb-3">
                        <caption> <hr> </caption>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="edit_nik">NIK (Nomor Induk Kependudukan)<span class="text-danger">*</span></label>
                        <input type="text" name="edit_nik" id="edit_nik" class="form-control" value="{{ old('edit_nik') }}" placeholder="Nomor Induk Kependudukan" maxlength="16" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 16);" required>
                        @error('edit_nik') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="edit_nama">Nama<span class="text-danger">*</span></label>
                        <input type="text" name="edit_nama" id="edit_nama" class="form-control" value="{{ old('edit_nama') }}" placeholder="Nama" required>
                        @error('edit_nama') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="edit_no_hp">No HP<span class="text-danger">*</span></label>
                        <div class="form-group">
                            <div class="input-group">
                                <div class="input-group-addon">+62</div>
                                <input type="text" name="edit_no_hp" id="edit_no_hp" class="form-control" value="{{ old('edit_no_hp') }}" placeholder="Contoh: 81234****" maxlength="15" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 15);" required>
                            </div>
                            @error('edit_no_hp') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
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
                        <label for="edit_pekerjaan">Pekerjaan <span class="text-danger">*</span></label>
                        <select name="edit_pekerjaan" id="edit_pekerjaan" class="form-control" required>
                            @php
                                $daftarPekerjaan = [
                                    'Tidak Bekerja',
                                    'Petani/Nelayan',
                                    'Buruh',
                                    'Karyawan Swasta',
                                    'Pegawai Negeri (PNS/TNI/Polri)',
                                    'Wiraswasta',
                                    'Guru/Dosen',
                                    'Tenaga Kesehatan',
                                    'Ibu Rumah Tangga',
                                    'Pensiunan',
                                    'Lainnya'
                                ];
                            @endphp
                            <option value="" disabled {{ old('edit_pekerjaan') == '' ? 'selected' : '' }}>Pilih salah satu</option>
                            @foreach ($daftarPekerjaan as $pekerjaan)
                                <option value="{{ $pekerjaan }}" {{ old('edit_pekerjaan') == $pekerjaan ? 'selected' : '' }}>
                                    {{ $pekerjaan }}
                                </option>
                            @endforeach
                        </select>
                        @error('edit_pekerjaan') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="edit_hubungan">Hubungan<span class="text-danger">*</span></label>
                        <select name="edit_hubungan" id="edit_hubungan" class="form-control" required>
                            <option value="" disabled {{ old('edit_hubungan') == '' ? 'selected' : '' }}>Pilih salah satu</option>
                            <option value="ayah" {{ old('edit_hubungan') == 'ayah' ? 'selected' : '' }}>Ayah</option>
                            <option value="ibu" {{ old('edit_hubungan') == 'ibu' ? 'selected' : '' }}>Ibu</option>
                            <option value="wali" {{ old('edit_hubungan') == 'wali' ? 'selected' : '' }}>Wali</option>
                        </select>
                        @error('edit_hubungan') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-12 mb-3">
                        <label for="edit_foto">Foto</label>
                        <input type="file" name="edit_foto" id="edit_foto" class="form-control">
                        @error('edit_foto') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-12 mb-3">
                        <label for="edit_alamat">Alamat</label>
                        <textarea name="edit_alamat" id="edit_alamat" class="form-control" rows="3">{{ old('edit_alamat') }}</textarea>
                        @error('edit_alamat') <span class="text-danger small">{{ $message }}</span> @enderror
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
            $('#editWali').on('show.bs.modal', function(event) {
                var button = $(event.relatedTarget);
                var id = button.data('id');

                $.get('/admin/wali/' + id + '/edit', function(data) {
                    var modal = $(this);
                    modal.find('#user_id').val(data.user_id);
                    modal.find('#edit_username').val(data.user.username);
                    modal.find('#edit_nik').val(data.nik);
                    modal.find('#edit_nama').val(data.nama);
                    modal.find('#edit_no_hp').val(data.no_hp);
                    modal.find('#edit_jenis_kelamin').val(data.jenis_kelamin);
                    modal.find('#edit_agama').val(data.agama);
                    modal.find('#edit_pekerjaan').val(data.pekerjaan);
                    modal.find('#edit_hubungan').val(data.hubungan);
                    modal.find('#edit_alamat').val(data.alamat);

                    var previewContainer = modal.find('#preview-foto');
                    previewContainer.empty();
                    if (data.foto) {
                        var imgUrl = '../storage/' + data.foto;
                        previewContainer.append(`
                            <img src="${imgUrl}" alt="Foto" width="300" class="img-fluid">
                        `);
                    }

                    modal.find('form').attr('action', '/admin/wali/' + id + '/update');
                }.bind(this));
            });

            $(document).ready(function () {
                $('#edit_password_confirmation').on('input', function () {
                    var password = $('#edit_password').val();
                    var confirmPassword = $('#edit_password_confirmation').val();

                    if (password !== confirmPassword) {
                        $('#edit_password_confirmation').addClass('is-invalid');
                    } else {
                        $('#edit_password_confirmation').removeClass('is-invalid');
                    }
                });

                $('form').on('submit', function(e) {
                    var password = $('#edit_password').val();
                    var confirmPassword = $('#edit_password_confirmation').val();

                    if (password !== confirmPassword) {
                        e.preventDefault();
                        alert('Password dan Konfirmasi Password tidak cocok.');
                    }
                });
            });
        </script>
    @endpush
</x-admin-layout>
