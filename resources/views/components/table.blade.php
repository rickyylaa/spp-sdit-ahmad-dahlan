<div class="table-responsive">
    <table class="table table-hover text-nowrap align-middle" id="tabel-siswa">
        <thead class="bg-ebony text-white">
            {{ $thead }}
        </thead>
        <tbody>
            {{ $slot }}
        </tbody>
        <tfoot>
            {{ $tfoot ?? '' }}
        </tfoot>
    </table>
</div>
