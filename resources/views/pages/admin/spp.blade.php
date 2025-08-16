<x-admin-layout>
    <x-breadcrumb title="Spp" route="{{ route('admin.dashboard') }}"></x-breadcrumb>
    <x-content>
        <x-card>
            <x-card-header title="Data Spp">
                <div class="ibox-tools">
                    <a class="ibox-collapse">
                        <i class="fa fa-minus"></i>
                    </a>
                </div>
            </x-card-header>
            <x-card-body>
                <x-input-search route="{{ route('admin.spp') }}">
                    <x-button-add target="tambahSpp"></x-button-add>
                </x-input-search>
                <x-table>
                    @slot('thead')
                        <tr>
                            <th width="1%">No</th>
                            <th>Angkatan</th>
                            <th>Periode</th>
                            <th>Nominal</th>
                            <th>Informasi</th>
                            <th>Aksi</th>
                        </tr>
                    @endslot
                    @if (count($spp) > 0)
                        @foreach ($spp as $index => $data)
                            <tr>
                                <td class="text-center align-middle">{{ $spp->firstItem() + $index }}</td>
                                <td class="align-middle">{{ $data->angkatan }}</td>
                                <td class="align-middle">{{ $data->periode }}</td>
                                <td class="align-middle">Rp{{ number_format($data->nominal, 0, ',', '.') }},-</td>
                                <td class="align-middle">{{ $data->info ?? '-' }}</td>
                                <td class="align-middle">
                                    <div class="d-flex justify-content-center align-items-center">
                                        <x-button-edit target="editSpp" id="{{ $data->id }}"></x-button-edit>
                                        <x-button-delete id="{{ $data->id }}" resource="admin/spp"></x-button-delete>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="10" class="text-center">Tidak ada data spp</td>
                        </tr>
                    @endif
                </x-table>
                <x-pagination :paginator="$spp"></x-pagination>
            </x-card-body>
        </x-card>
    </x-content>

    @push('modal')
        <x-modal target="tambahSpp" title="Tambah Spp" size="modal-lg">
            <form method="POST" action="{{ route('admin.tambahSpp') }}" enctype="multipart/form-data">
                @csrf
                <div class="row mb-2">
                    <div class="col-12 mb-3">
                        <label for="tambah_angkatan">Angkatan<span class="text-danger">*</span></label>
                        <input type="text" name="tambah_angkatan" id="tambah_angkatan" class="form-control" value="{{ old('tambah_angkatan') }}"
                            placeholder="Angkatan" maxlength="4"
                            oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 4);" required>
                        @error('tambah_angkatan') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-12 mb-3">
                        <label for="tambah_periode">Periode<span class="text-danger">*</span></label>
                        <input type="text" name="tambah_periode" id="tambah_periode" class="form-control" value="{{ old('tambah_periode') }}" placeholder="Contoh: 2020/2021" maxlength="9" required>
                        @error('tambah_periode') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-12">
                        <label for="tambah_nominal">Nominal<span class="text-danger">*</span></label>
                        <div class="form-group">
                            <div class="input-group">
                                <div class="input-group-addon">Rp</div>
                                <input type="text" name="tambah_nominal" id="tambah_nominal" class="form-control" value="{{ old('tambah_nominal') }}"
                                placeholder="Nominal" maxlength="15"
                                oninput="formatNominal(this);"
                                onblur="removeDotAndSave(this);" required>
                                <div class="input-group-addon">,-</div>
                            </div>
                        </div>
                        @error('tambah_nominal') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-12 mb-3">
                        <label for="tambah_info">Informasi</label>
                        <input type="text" name="tambah_info" id="tambah_info" class="form-control" value="{{ old('tambah_info') }}" placeholder="Informasi">
                        @error('tambah_info') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                </div>
                <x-button-modal></x-button-modal>
            </form>
        </x-modal>

        <x-modal target="editSpp" title="Edit Spp" size="modal-lg">
            <form method="POST" enctype="multipart/form-data">
                @csrf @method('PUT')
                <div class="row mb-2">
                    <div class="col-12 mb-3">
                        <label for="edit_angkatan">Angkatan<span class="text-danger">*</span></label>
                        <input type="text" name="edit_angkatan" id="edit_angkatan" class="form-control" value="{{ old('edit_angkatan') }}"
                            placeholder="Angkatan" maxlength="4"
                            oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 4);" required>
                        @error('edit_angkatan') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-12 mb-3">
                        <label for="edit_periode">Periode<span class="text-danger">*</span></label>
                        <input type="text" name="edit_periode" id="edit_periode" class="form-control" value="{{ old('edit_periode') }}" placeholder="Contoh: 2020/2021" required>
                        @error('edit_periode') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-12">
                        <label for="edit_nominal">Nominal<span class="text-danger">*</span></label>
                        <div class="form-group">
                            <div class="input-group">
                                <div class="input-group-addon">Rp</div>
                                <input type="text" name="edit_nominal" id="edit_nominal" class="form-control" value="{{ old('edit_nominal') }}"
                                placeholder="Nominal" maxlength="8"
                                oninput="formatNominal(this);"
                                onblur="removeDotAndSave(this);" required>
                                <div class="input-group-addon">,-</div>
                            </div>
                        </div>
                        @error('edit_nominal') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-12 mb-3">
                        <label for="edit_info">Informasi<span class="text-danger">*</span></label>
                        <input type="text" name="edit_info" id="edit_info" class="form-control" value="{{ old('edit_info') }}" placeholder="Informasi">
                        @error('edit_info') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                </div>
                <x-button-modal></x-button-modal>
            </form>
        </x-modal>
    @endpush

    @push('script')
        <x-confirm-delete></x-confirm-delete>

        <script>
            $('#editSpp').on('show.bs.modal', function(event) {
                var button = $(event.relatedTarget);
                var id = button.data('id');

                $.get('/admin/spp/' + id + '/edit', function(data) {
                    var modal = $(this);
                    modal.find('#edit_angkatan').val(data.angkatan);
                    modal.find('#edit_periode').val(data.periode);
                    modal.find('#edit_nominal').val(data.nominal);
                    modal.find('#edit_nominal_raw').val(data.nominal);
                    modal.find('#edit_info').val(data.info);

                    modal.find('form').attr('action', '/admin/spp/' + id + '/update');
                }.bind(this));
            });
        </script>

        <script>
            function formatNominal(input) {
                let value = input.value.replace(/[^0-9]/g, '');
                if (value) {
                    value = value.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
                }
                input.value = value;
            }

            function removeDotAndSave(input) {
                let rawValue = input.value.replace(/\./g, '');
                input.value = rawValue;
            }
        </script>
    @endpush
</x-admin-layout>
