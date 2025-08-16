<x-operator-layout>
    <x-breadcrumb title="Pembayaran" route="{{ route('operator.dashboard') }}"></x-breadcrumb>
    <x-content>
        <x-card>
            <x-card-header title="Pembayaran">
                <div class="ibox-tools">
                    <a class="ibox-collapse">
                        <i class="fa fa-minus"></i>
                    </a>
                </div>
            </x-card-header>
            <x-card-body>
                <x-input-search route="{{ route('operator.pembayaran') }}">
                </x-input-search>
                <x-table>
                    @slot('thead')
                        <tr>
                            <th width="1%">Kode</th>
                            <th>Siswa</th>
                            <th>Pembayaran</th>
                            <th>Jumlah</th>
                            <th>Bukti</th>
                            <th>Keterangan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    @endslot
                    @if (count($pembayaran) > 0)
                        @foreach ($pembayaran as $index => $data)
                            <tr>
                                <td class="text-center align-middle">{{ $data->kode_pembayaran }}</td>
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
                                <td class="align-middle">
                                    <ul class="media-list media-list-divider m-0">
                                        <li class="media">
                                            <div class="media-body">
                                                <div class="font-13">Tagihan: SPP Bulan {{ $data->tagihan->bulan }}</div>
                                                <div class="font-13">Periode: {{ $data->tagihan->spp->periode ?? '-' }}</div>
                                                <div class="font-13">Tanggal: {{ $data->tanggal_bayar }}</div>
                                            </div>
                                        </li>
                                    </ul>
                                </td>
                                <td class="align-middle">Rp{{ number_format($data->jumlah_bayar, 0, ',', '.') }},-</td>
                                <td class="align-middle">
                                    @if($data->bukti_pembayaran)
                                        <a href="{{ asset('storage/'. $data->bukti_pembayaran) }}" target="_blank">
                                            Lihat
                                        </a>
                                    @endif
                                </td>
                                <td class="align-middle">{{ $data->keterangan ?? '-' }}</td>
                                <td class="align-middle">
                                    <span class="badge badge-{{
                                        $data->status == 'diterima' ? 'success' :
                                        ($data->status == 'ditolak' ? 'danger' : 'info')
                                    }}">
                                        {{ ucwords(str_replace('_', ' ', $data->status)) }}
                                    </span>
                                </td>
                                <td class="align-middle">
                                    @if($data->status == 'pending')
                                        <div class="d-flex justify-content-center align-items-center">
                                            <x-button-accept id="{{ $data->id }}" resource="operator/pembayaran"></x-button-accept>
                                            <x-button-reject target="tolakPembayaran" id="{{ $data->id }}"></x-button-reject>
                                        </div>
                                    @endif
                                    @if ($data->status == 'diterima')
                                        <div class="d-flex justify-content-left align-items-left">
                                            <x-button-download route="{{ route('admin.kwitansi', $data->kode_pembayaran) }}"></x-button-download>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="10" class="text-center">Tidak ada data pembayaran</td>
                        </tr>
                    @endif
                </x-table>
                <x-pagination :paginator="$pembayaran"></x-pagination>
            </x-card-body>
        </x-card>
    </x-content>

    @push('modal')
        <x-modal target="tolakPembayaran" title="Tolak Pembayaran" size="modal-lg">
            <form method="POST" enctype="multipart/form-data">
                @csrf @method('PUT')
                <div class="row mb-2">
                    <div class="col-12 mb-3">
                        <label for="keterangan">Keterangan</label>
                        <textarea name="keterangan" id="keterangan" class="form-control" rows="3" required>{{ old('keterangan') }}</textarea>
                        @error('keterangan') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                </div>
                <x-button-modal></x-button-modal>
            </form>
        </x-modal>
    @endpush

    @push('script')
        <x-confirm-accept></x-confirm-accept>

        <script>
            $('#tolakPembayaran').on('show.bs.modal', function(event) {
                var button = $(event.relatedTarget);
                var id = button.data('id');

                $.get('/operator/pembayaran/' + id + '/data', function(data) {
                    var modal = $(this);
                    modal.find('#keterangan').val(data.keterangan);

                    modal.find('form').attr('action', '/operator/pembayaran/' + id + '/tolak');
                }.bind(this));
            });
        </script>
    @endpush
</x-operator-layout>
