<x-admin-layout>
    <x-content>
        <x-col-lg-3>
            <x-widget color="ebony" icon="ti-user" title="Kepala Sekolah" subtitle="Total Kepala Sekolah">
                {{ $totalKepsek }}
            </x-widget>
        </x-col-lg-3>

        <x-col-lg-3>
            <x-widget color="teal" icon="ti-user" title="Operator" subtitle="Total Operator">
                {{ $totalOperator }}
            </x-widget>
        </x-col-lg-3>

        <x-col-lg-3>
            <x-widget color="primary" icon="ti-user" title="Siswa" subtitle="Total Siswa">
                {{ $totalSiswa }}
            </x-widget>
        </x-col-lg-3>

        <x-col-lg-3>
            <x-widget color="info" icon="ti-user" title="Wali" subtitle="Total Wali">
                {{ $totalWali }}
            </x-widget>
        </x-col-lg-3>

        <x-col-lg-6>
            <x-widget color="danger" icon="ti-agenda" title="Tagihan" subtitle="Tagihan Belum Dibayar Bulan Ini">
                {{ $totalTagihan }}
            </x-widget>
        </x-col-lg-6>

        <x-col-lg-6>
            <x-widget color="pink" icon="ti-pie-chart" title="Nominal" subtitle="Tagihan Bulan Ini">
                Rp{{ number_format($jumlahTagihan, 0, ',', '.') }},-
            </x-widget>
        </x-col-lg-6>
    </x-content>
</x-admin-layout>
