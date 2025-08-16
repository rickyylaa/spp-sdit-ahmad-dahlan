<script src="{{ asset('assets/vendors/select2/dist/js/select2.full.min.js') }}" type="text/javascript"></script>
<script>
    $(document).ready(function () {
        $('#tambahSiswa').on('shown.bs.modal', function () {
            if (!$('.select2_kelas').hasClass("select2-hidden-accessible")) {
                $('.select2_kelas').select2({
                    placeholder: 'Pilih salah satu',
                    allowClear: true,
                    dropdownParent: $('#tambahSiswa')
                });
            }

            if (!$('.select2_wali').hasClass("select2-hidden-accessible")) {
                $('.select2_wali').select2({
                    placeholder: 'Pilih salah satu',
                    allowClear: true,
                    dropdownParent: $('#tambahSiswa')
                });
            }
        });

        $('#editSiswa').on('shown.bs.modal', function () {
            if (!$('.select2_kelas').hasClass("select2-hidden-accessible")) {
                $('.select2_kelas').select2({
                    placeholder: 'Pilih salah satu',
                    allowClear: true,
                    dropdownParent: $('#editSiswa')
                });
            }

            if (!$('.select2_wali').hasClass("select2-hidden-accessible")) {
                $('.select2_wali').select2({
                    placeholder: 'Pilih salah satu',
                    allowClear: true,
                    dropdownParent: $('#editSiswa')
                });
            }
        });

        $('#tambahWali').on('shown.bs.modal', function () {
            var selectSiswa = $('.select2_siswa');
            if (!selectSiswa.hasClass("select2-hidden-accessible")) {
                selectSiswa.select2({
                    placeholder: 'Pilih salah satu',
                    allowClear: true,
                    dropdownParent: $('#tambahWali')
                });
            }
        });

        $('#editWali').on('shown.bs.modal', function () {
            var selectSiswa = $('.select2_siswa');
            if (!selectSiswa.hasClass("select2-hidden-accessible")) {
                selectSiswa.select2({
                    placeholder: 'Pilih salah satu',
                    allowClear: true,
                    dropdownParent: $('#editWali')
                });
            }
        });

        $(".select2_siswa").select2({
            placeholder: "Select a state",
            allowClear: true
        });
    });
</script>
