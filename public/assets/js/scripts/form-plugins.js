$(document).ready(function () {
    $('#tambahSiswa').on('shown.bs.modal', function () {
        if (!$('.select2_kelas').hasClass("select2-hidden-accessible")) {
            $('.select2_kelas').select2({
                placeholder: 'Pilih salah satu',
                allowClear: true,
                width: '100%',
                dropdownParent: $('#tambahSiswa')
            });
        }

        if (!$('.select2_wali').hasClass("select2-hidden-accessible")) {
            $('.select2_wali').select2({
                placeholder: 'Pilih salah satu',
                allowClear: true,
                width: '100%',
                dropdownParent: $('#tambahSiswa')
            });
        }
    });

    $('#tambahWali').on('shown.bs.modal', function () {
        if (!$('.select2_siswa').hasClass("select2-hidden-accessible")) {
            $('.select2_siswa').select2({
                placeholder: 'Pilih salah satu',
                allowClear: true,
                width: '100%',
                dropdownParent: $('#tambahWali')
            });
        }
    });
});
