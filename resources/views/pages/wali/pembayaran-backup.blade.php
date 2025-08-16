<x-wali-layout>
    <x-breadcrumb title="Pembayaran SPP" route="{{ route('wali.dashboard') }}"></x-breadcrumb>
    @if ($pendingPembayaran)
        <div class="alert alert-info mt-3 mb-0">
            <strong>Info!</strong> Telah berhasil melakukan pembayaran, tunggu konfirmasi dari operator.
        </div>
    @endif
    <x-content>
        <x-card>
            <x-card-header title="Pembayaran SPP">
                <div class="ibox-tools">
                    <a class="ibox-collapse"><i class="fa fa-minus"></i></a>
                </div>
            </x-card-header>
            <x-card-body>
                <form method="POST" action="{{ route('wali.pembayaranStore') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="siswa_id">Siswa<span class="text-danger">*</span></label>
                            <select name="siswa_id" id="siswa_id" class="form-control" required>
                                <option value="" disabled {{ old('siswa_id') == '' ? 'selected' : '' }}>Pilih salah satu</option>
                                @foreach ($siswa as $item)
                                    <option value="{{ $item->id }}" {{ old('siswa_id') == $item->id ? 'selected' : '' }}>{{ $item->nama }}</option>
                                @endforeach
                            </select>
                            @error('siswa_id') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="tagihan_id">Tagihan<span class="text-danger">*</span></label>
                            <select name="tagihan_id" id="tagihan_id" class="form-control" required>
                                <option value="" disabled {{ old('tagihan_id') == '' ? 'selected' : '' }}>Pilih salah satu</option>
                            </select>
                            @error('tagihan_id') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="metode_pembayaran">Metode Pembayaran<span class="text-danger">*</span></label>
                            <select name="metode_pembayaran" id="metode_pembayaran" class="form-control" required>
                                <option value="" disabled {{ old('metode_pembayaran') == '' ? 'selected' : '' }}>Pilih salah satu</option>
                                <option value="transfer" {{ old('metode_pembayaran') == 'transfer' ? 'selected' : '' }}>Transfer</option>
                            </select>
                            @error('metode_pembayaran') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-md-6 mb-3 d-none" id="bank-tujuan">
                            <label for="tujuan">Bank Tujuan<span class="text-danger">*</span></label>
                            <select name="tujuan" id="tujuan" class="form-control">
                                <option value="" disabled {{ old('tujuan') == '' ? 'selected' : '' }}>Pilih salah satu</option>
                                @foreach ($rekening as $item)
                                    <option value="{{ $item->nama_bank }}" {{ old('tujuan') == $item->nama_bank ? 'selected' : '' }}>
                                        {{ strtoupper($item->nama_bank) }} - {{ $item->rekening_akun }} a.n {{ $item->pemilik_akun }}
                                    </option>
                                @endforeach
                            </select>
                            @error('tujuan') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="tanggal_bayar">Tanggal Bayar (bln/tgl/thn)<span class="text-danger">*</span></label>
                            <input type="date" name="tanggal_bayar" id="tanggal_bayar" class="form-control" required>
                            @error('tanggal_bayar') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="jumlah_bayar_display">Jumlah Bayar<span class="text-danger">*</span></label>
                            <div class="input-group">
                                <div class="input-group-addon">Rp</div>
                                <input type="hidden" name="jumlah_bayar" id="jumlah_bayar">
                                <input type="text" id="jumlah_bayar_display" class="form-control" placeholder="Nominal" maxlength="15" oninput="formatNominal(this);" readonly required>
                                <div class="input-group-addon">,-</div>
                            </div>
                            @error('jumlah_bayar') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="bukti_pembayaran">Bukti Pembayaran<span class="text-danger">*</span></label>
                            <input type="file" name="bukti_pembayaran" id="bukti_pembayaran" class="form-control" required>
                            @error('bukti_pembayaran') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-12 mb-3">
                            <label for="keterangan">Keterangan</label>
                            <textarea name="keterangan" id="keterangan" class="form-control" placeholder="Keterangan" rows="3"></textarea>
                            @error('keterangan') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary">Bayar</button>
                    </div>
                </form>
            </x-card-body>
        </x-card>
    </x-content>

    @push('script')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const metode = document.getElementById('metode_pembayaran');
                const bankTujuan = document.getElementById('bank-tujuan');
                const tujuan = document.getElementById('tujuan');

                metode.addEventListener('change', function () {
                    if (this.value === 'transfer') {
                        bankTujuan.classList.remove('d-none');
                    } else {
                        bankTujuan.classList.add('d-none');
                    }
                    tujuan.value = "";
                });

                if (metode.value === 'transfer') {
                    bankTujuan.classList.remove('d-none');
                }
            });
        </script>

        <script>
            function formatNominal(input) {
                let rawValue = input.value.replace(/[^0-9]/g, '');
                if (rawValue) {
                    input.value = rawValue.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
                }
                document.getElementById('jumlah_bayar').value = rawValue;
            }

            document.addEventListener('DOMContentLoaded', function () {
                const siswaSelect = document.getElementById('siswa_id');
                const tagihanSelect = document.getElementById('tagihan_id');
                const jumlahBayarDisplay = document.getElementById('jumlah_bayar_display');
                const jumlahBayarHidden = document.getElementById('jumlah_bayar');

                siswaSelect.addEventListener('change', function () {
                    const siswaId = this.value;
                    tagihanSelect.innerHTML = '<option disabled selected>Memuat...</option>';

                    fetch(`/wali/getTagihan/${siswaId}`)
                        .then(response => response.json())
                        .then(data => {
                            tagihanSelect.innerHTML = '<option value="" disabled selected>Pilih salah satu</option>';

                            if (data.length > 0) {
                                data.forEach(tagihan => {
                                    const disabled = tagihan.sudah_dibayar ? 'disabled' : '';
                                    const label = `${tagihan.bulan} - Rp${parseInt(tagihan.jumlah_tagihan).toLocaleString('id-ID')} (Jatuh tempo: ${tagihan.jatuh_tempo})`;

                                    tagihanSelect.innerHTML += `
                                        <option value="${tagihan.id}" data-jumlah="${tagihan.jumlah_tagihan}" ${disabled}>
                                            ${label} ${tagihan.sudah_dibayar ? '[Sudah dibayar]' : ''}
                                        </option>`;
                                });
                            } else {
                                tagihanSelect.innerHTML = '<option disabled selected>Tidak ada tagihan bulan ini</option>';
                            }
                        })
                        .catch(error => {
                            console.error('Gagal mengambil data tagihan:', error);
                            tagihanSelect.innerHTML = '<option disabled selected>Gagal memuat tagihan</option>';
                        });
                });

                tagihanSelect.addEventListener('change', function () {
                    const selectedOption = this.options[this.selectedIndex];
                    const nominal = selectedOption.getAttribute('data-jumlah');

                    if (nominal) {
                        const formatted = nominal.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
                        jumlahBayarDisplay.value = formatted;
                        jumlahBayarHidden.value = nominal;
                    } else {
                        jumlahBayarDisplay.value = '';
                        jumlahBayarHidden.value = '';
                    }
                });
            });
        </script>
    @endpush
</x-wali-layout>
