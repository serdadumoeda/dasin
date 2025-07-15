<x-app-layout>
    <x-slot name="header">
        Akses Jaminan Sosial Tenaga Kerja (Jamsos TK)
    </x-slot>

    {{-- Header dengan Filter, Card, dan Periode Data --}}
    <div class="dashboard-header-container">
        <form method="GET" action="{{ route('jamsostk.index') }}" class="filters-modern">
            @foreach($filterOptions as $key => $options)
            <select name="{{ $key }}" onchange="this.form.submit();">
                <option value="">{{ ucwords(str_replace('_', ' ', $key)) }}</option>
                @foreach($options as $value => $label)
                    <option value="{{ $value }}" @selected(isset($currentFilters[$key]) && $currentFilters[$key] == $value)>{{ $label }}</option>
                @endforeach
            </select>
            @endforeach
            @if(count(array_filter($currentFilters)) > 0)
                <a href="{{ route('jamsostk.index') }}" class="reset-button">Reset</a>
            @endif
        </form>
        <div class="summary-card-container">
            <div class="card">
                <div class="card-icon"><i class="fas fa-shield-alt"></i></div>
                <div class="card-content">
                    <p>Jumlah Tenaga Kerja Terdata</p>
                    <h2>{{ number_format($totalPekerja) }}</h2>
                </div>
            </div>
        </div>
        <div class="periode-data-container">
            <p>Periode Pemutakhiran Data</p>
            <h4>{{ now()->format('d F Y') }}</h4>
        </div>
    </div>

    {{-- Navigasi Tab --}}
    <div class="tabs">
        <button class="tab-button active" data-tab="Nasional">Nasional</button>
        {{-- Tab Provinsi & Kab/Kot dapat ditambahkan nanti jika diperlukan --}}
    </div>

    {{-- Konten Chart --}}
    <div id="Nasional" class="tab-content active">
        <div class="charts-grid-jamsostk">
            <div class="chart-container">
                <h3>Segmen Kepesertaan BPJS TK</h3>
                <canvas id="segmenChart"></canvas>
            </div>
            <div class="chart-container">
                <h3>Terdaftar Program JKM</h3>
                <canvas id="jkmChart"></canvas>
            </div>
            <div class="chart-container">
                <h3>Terdaftar Program JP</h3>
                <canvas id="jpChart"></canvas>
            </div>
            <div class="chart-container">
                <h3>Terdaftar Program JKK</h3>
                <canvas id="jkkChart"></canvas>
            </div>
            <div class="chart-container">
                <h3>Terdaftar Program JKP</h3>
                <canvas id="jkpChart"></canvas>
            </div>
            <div class="chart-container">
                <h3>Terdaftar Program JHT</h3>
                <canvas id="jhtChart"></canvas>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Fungsi pembantu untuk render Donut Chart
            const renderDonutChart = (chartId, chartData, chartTitle) => {
                const dataValues = Object.values(chartData).map(val => Number(val));
                if(dataValues.reduce((a, b) => a + b, 0) > 0) {
                    new Chart(document.getElementById(chartId), {
                        type: 'doughnut',
                        data: {
                            labels: Object.keys(chartData),
                            datasets: [{
                                label: chartTitle,
                                data: dataValues,
                                backgroundColor: ['#2980b9', '#2ecc71', '#e74c3c', '#95a5a6'],
                                hoverOffset: 4
                            }]
                        },
                        options: {
                            responsive: true,
                            plugins: { legend: { position: 'top' } }
                        }
                    });
                } else {
                    const ctx = document.getElementById(chartId).getContext('2d');
                    ctx.font = '16px Segoe UI';
                    ctx.fillStyle = '#95a5a6';
                    ctx.textAlign = 'center';
                    ctx.fillText('Tidak ada data untuk filter ini', 150, 100);
                }
            };

            // Render semua chart
            renderDonutChart('segmenChart', @json($segmenData), 'Segmen Kepesertaan');
            renderDonutChart('jkmChart', @json($jkmData), 'Program JKM');
            renderDonutChart('jpChart', @json($jpData), 'Program JP');
            renderDonutChart('jkkChart', @json($jkkData), 'Program JKK');
            renderDonutChart('jkpChart', @json($jkpData), 'Program JKP');
            renderDonutChart('jhtChart', @json($jhtData), 'Program JHT');
        });
    </script>
    @endpush
</x-app-layout>