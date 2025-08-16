<x-admin-layout>
    <x-breadcrumb title="Operator" route="{{ route('admin.dashboard') }}"></x-breadcrumb>
    <x-content>
        <x-card>
            <x-card-header title="Data Operator">
                <div class="ibox-tools">
                    <a class="ibox-collapse">
                        <i class="fa fa-minus"></i>
                    </a>
                </div>
            </x-card-header>
            <x-card-body>
                <x-input-search route="{{ route('admin.operator') }}">
                    <x-button-add target="tambahOperator"></x-button-add>
                </x-input-search>
                <x-table>
                    @slot('thead')
                        <tr>
                            <th width="1%">No</th>
                            <th>Operator</th>
                            <th>TTL</th>
                            <th>Agama</th>
                            <th>Jenis Kelamin</th>
                            <th>Kontak</th>
                            <th>Alamat</th>
                            <th>Aksi</th>
                        </tr>
                    @endslot
                    @if (count($operator) > 0)
                        @foreach ($operator as $index => $data)
                            <tr>
                                <td class="text-center align-middle">{{ $operator->firstItem() + $index }}</td>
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
                                                <div class="font-13">{{ $data->nip }}</div>
                                            </div>
                                        </li>
                                    </ul>
                                </td>
                                <td class="align-middle">
                                    {{ $data->tempat_lahir }}, {{ \Carbon\Carbon::parse($data->tanggal_lahir)->translatedFormat('d F Y') }}
                                </td>
                                <td class="align-middle">{{ ucwords($data->agama) }}</td>
                                <td class="align-middle">
                                    {{ str_replace(' ', '-', ucwords(str_replace('-', ' ', $data->jenis_kelamin))) }}
                                </td>
                                <td class="align-middle">
                                    <ul class="media-list media-list-divider m-0">
                                        <li class="media">
                                            <div class="media-body">
                                                <div class="font-13">
                                                    Tel:
                                                    <a href="https://wa.me/{{ $data->getNoHp() }}" target="_blank" class="text-info">
                                                        {{ $data->getNoHp() }}
                                                    </a>
                                                </div>
                                                <div class="font-13">
                                                    Email:
                                                    <a href="#" target="_blank" class="text-info">
                                                        {{ $data->email }}
                                                    </a>
                                                </div>
                                            </div>
                                        </li>
                                    </ul>
                                </td>
                                <td class="align-middle">{{ $data->alamat ?? '-' }}</td>
                                <td class="align-middle">
                                    <div class="d-flex justify-content-center align-items-center">
                                        <x-button-edit target="editOperator" id="{{ $data->id }}"></x-button-edit>
                                        <x-button-delete id="{{ $data->id }}" resource="admin/operator"></x-button-delete>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="10" class="text-center">Tidak ada data operator</td>
                        </tr>
                    @endif
                </x-table>
                <x-pagination :paginator="$operator"></x-pagination>
            </x-card-body>
        </x-card>
    </x-content>

    @push('modal')
        <x-modal target="tambahOperator" title="Tambah Operator" size="modal-lg">
            <form method="POST" action="{{ route('admin.tambahOperator') }}" enctype="multipart/form-data">
                @csrf
                <div class="row mb-2">
                    <div class="col-md-6 mb-3">
                        <label for="tambah_nip">NIP (Nomor Induk Pegawai)<span class="text-danger">*</span></label>
                        <input type="text" name="tambah_nip" id="tambah_nip" class="form-control" value="{{ old('tambah_nip') }}"
                            placeholder="Nomor Induk Pegawai" maxlength="18"
                            oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 18);" required>
                        @error('tambah_nip') <span class="text-danger small">{{ $message }}</span> @enderror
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
                        </div>
                        @error('tambah_no_hp') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="tambah_email">Email</label>
                        <input type="email" name="tambah_email" id="tambah_email" class="form-control" value="{{ old('tambah_email') }}" placeholder="Contoh: ahmad_dahlan12@example.com">
                        @error('tambah_email') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="tambah_tempat_lahir">Tempat Lahir<span class="text-danger">*</span></label>
                        <input type="text" name="tambah_tempat_lahir" id="tambah_tempat_lahir" class="form-control" value="{{ old('tambah_tempat_lahir') }}" placeholder="Tempat Lahir" required>
                        @error('tambah_tempat_lahir') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="tambah_tanggal_lahir">Tanggal Lahir<span class="text-danger">*</span></label>
                        <input type="date" name="tambah_tanggal_lahir" id="tambah_tanggal_lahir" class="form-control" value="{{ old('tambah_tanggal_lahir') }}" placeholder="Tanggal Lahir" required>
                        @error('tambah_tanggal_lahir') <span class="text-danger small">{{ $message }}</span> @enderror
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

        <x-modal target="editOperator" title="Edit Operator" size="modal-lg">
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
                        <label for="edit_nip">NIP (Nomor Induk Pegawai)<span class="text-danger">*</span></label>
                        <input type="text" name="edit_nip" id="edit_nip" class="form-control" value="{{ old('edit_nip') }}"
                            placeholder="Nomor Induk Pegawai" maxlength="18"
                            oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 18);" required>
                        @error('edit_nip') <span class="text-danger small">{{ $message }}</span> @enderror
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
                        <label for="edit_email">Email</label>
                        <input type="email" name="edit_email" id="edit_email" class="form-control" value="{{ old('edit_email') }}" placeholder="Contoh: ahmad_dahlan12@example.com">
                        @error('edit_email') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="edit_tempat_lahir">Tempat Lahir<span class="text-danger">*</span></label>
                        <input type="text" name="edit_tempat_lahir" id="edit_tempat_lahir" class="form-control" value="{{ old('edit_tempat_lahir') }}" placeholder="Tempat Lahir" required>
                        @error('edit_tempat_lahir') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="edit_tanggal_lahir">Tanggal Lahir<span class="text-danger">*</span></label>
                        <input type="date" name="edit_tanggal_lahir" id="edit_tanggal_lahir" class="form-control" value="{{ old('edit_tanggal_lahir') }}" placeholder="Tanggal Lahir" required>
                        @error('edit_tanggal_lahir') <span class="text-danger small">{{ $message }}</span> @enderror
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
            $('#editOperator').on('show.bs.modal', function(event) {
                var button = $(event.relatedTarget);
                var id = button.data('id');

                $.get('/admin/operator/' + id + '/edit', function(data) {
                    var modal = $(this);
                    modal.find('#user_id').val(data.user_id);
                    modal.find('#edit_username').val(data.user.username);
                    modal.find('#edit_nip').val(data.nip);
                    modal.find('#edit_nama').val(data.nama);
                    modal.find('#edit_no_hp').val(data.no_hp);
                    modal.find('#edit_tempat_lahir').val(data.tempat_lahir);
                    modal.find('#edit_tanggal_lahir').val(data.tanggal_lahir);
                    modal.find('#edit_jenis_kelamin').val(data.jenis_kelamin);
                    modal.find('#edit_agama').val(data.agama);
                    modal.find('#edit_email').val(data.email);
                    modal.find('#edit_alamat').val(data.alamat);

                    var previewContainer = modal.find('#preview-foto');
                    previewContainer.empty();
                    if (data.foto) {
                        var imgUrl = '../storage/' + data.foto;
                        previewContainer.append(`
                            <img src="${imgUrl}" alt="Foto" width="300" class="img-fluid">
                        `);
                    }

                    modal.find('form').attr('action', '/admin/operator/' + id + '/update');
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
