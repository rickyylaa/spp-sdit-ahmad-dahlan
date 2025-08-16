<x-operator-layout>
    <x-content>
        <x-col-lg-3>
            <x-widget color="danger" icon="ti-wallet" title="Tagihan Yang Belum Dibayar" subtitle="Tagihan Bulan Ini">
                Rp{{ number_format($belumDibayar, 0, ',', '.') }},-
            </x-widget>
        </x-col-lg-3>

        <x-col-lg-3>
            <x-widget color="primary" icon="ti-check-box" title="Tagihan Yang Sudah Dibayar" subtitle="Tagihan Bulan Ini">
                Rp{{ number_format($sudahDibayar, 0, ',', '.') }},-
            </x-widget>
        </x-col-lg-3>

        <x-col-lg-3>
            <x-widget color="warning" icon="ti-timer" title="Pembayaran Pending" subtitle="Pembayaran Bulan Ini">
                {{ $pending }}
            </x-widget>
        </x-col-lg-3>

        <x-col-lg-3>
            <x-widget color="success" icon="ti-check" title="Pembayaran Diterima" subtitle="Pembayaran Bulan Ini">
                {{ $diterima }}
            </x-widget>
        </x-col-lg-3>

        <x-card>
            <x-card-header title="Grafik Pemasukan Pertahun">
                <div class="ibox-tools">
                    <a class="ibox-collapse"><i class="fa fa-minus"></i></a>
                </div>
            </x-card-header>
            <x-card-body>
                <div id="pemasukanChart" style="width: 100%; height: 350px;"></div>
            </x-card-body>
        </x-card>
    </x-content>

    @push('script')
        <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
        <script>
            document.addEventListener("DOMContentLoaded", function () {
                var options = {
                    chart: {
                        height: 350,
                        width: '100%',
                        type: 'line',
                        zoom: {
                            enabled: false
                        }
                    },
                    series: [{
                        name: "Total Pemasukan",
                        data: @json($total)
                    }],
                    stroke: {
                        curve: 'smooth'
                    },
                    xaxis: {
                        categories: @json($tahun),
                    },
                    yaxis: {
                        labels: {
                            formatter: function (val) {
                                return val + ' jt';
                            }
                        }
                    },
                    tooltip: {
                        y: {
                            formatter: function(val) {
                                return 'Rp' + (val * 1000000).toLocaleString('id-ID') + ',-';
                            }
                        }
                    },
                    markers: {
                        size: 5
                    }
                };

                var chart = new ApexCharts(document.querySelector("#pemasukanChart"), options);
                chart.render();
            });
        </script>
    @endpush
</x-operator-layout>
