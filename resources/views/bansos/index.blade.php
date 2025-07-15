<x-app-layout>
    <x-slot name="header">
        Akses Bantuan Sosial (Bansos)
    </x-slot>

    {{-- Header dengan Filter, Card, dan Periode Data --}}
    <div class="dashboard-header-container">
        <form method="GET" action="{{ route('bansos.index') }}" class="filters-modern">
            @foreach($filterOptions as $key => $options)
            <select name="{{ $key }}" onchange="this.form.submit();">
                <option value="">{{ ucwords(str_replace('_', ' ', $key)) }}</option>
                @foreach($options as $value => $label)
                    <option value="{{ $value }}" @selected(isset($currentFilters[$key]) && $currentFilters[$key] == $value)>{{ $label }}</option>
                @endforeach
            </select>
            @endforeach
            @if(count(array_filter($currentFilters)) > 0)
                <a href="{{ route('bansos.index') }}" class="reset-button">Reset</a>
            @endif
        </form>
        <div class="summary-card-container">
            <div class="card">
                <div class="card-icon"><i class="fas fa-hand-holding-heart"></i></div>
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
        <div class="charts-grid-bansos">
            <div class="chart-container">
                <h3>Penerima PKH</h3>
                <canvas id="pkhChart"></canvas>
            </div>
            <div class="chart-container">
                <h3>Pernah Menerima Bantuan Sembako</h3>
                <canvas id="sembakoChart"></canvas>
            </div>
            <div class="chart-container">
                <h3>Pernah Menerima BPUM</h3>
                <canvas id="bpumChart"></canvas>
            </div>
            <div class="chart-container">
                <h3>Pernah Menerima BST</h3>
                <canvas id="bstChart"></canvas>
            </div>
            <div class="chart-container">
                <h3>PBI Jaminan Kesehatan</h3>
                <canvas id="pbiChart"></canvas>
            </div>
            <div class="chart-container">
                <h3>Pernah Menerima CPP</h3>
                <canvas id="cppChart"></canvas>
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
                // Hanya tampilkan chart jika ada data
                if(dataValues.reduce((a, b) => a + b, 0) > 0) {
                    new Chart(document.getElementById(chartId), {
                        type: 'doughnut',
                        data: {
                            labels: Object.keys(chartData),
                            datasets: [{
                                label: chartTitle,
                                data: dataValues,
                                backgroundColor: ['#2ecc71', '#e74c3c', '#95a5a6'], // Hijau untuk Ya, Merah untuk Tidak, Abu-abu untuk N/A
                                hoverOffset: 4
                            }]
                        },
                        options: {
                            responsive: true,
                            plugins: {
                                legend: {
                                    position: 'top',
                                },
                                title: {
                                    display: false,
                                    text: chartTitle
                                }
                            }
                        }
                    });
                } else {
                    // Tampilkan pesan jika tidak ada data
                    const ctx = document.getElementById(chartId).getContext('2d');
                    ctx.font = '16px Segoe UI';
                    ctx.fillStyle = '#95a5a6';
                    ctx.textAlign = 'center';
                    ctx.fillText('Tidak ada data untuk filter ini', 150, 100);
                }
            };

            // Render semua chart
            renderDonutChart('pkhChart', @json($pkhData), 'Penerima PKH');
            renderDonutChart('sembakoChart', @json($sembakoData), 'Penerima Bantuan Sembako');
            renderDonutChart('bpumChart', @json($bpumData), 'Penerima BPUM');
            renderDonutChart('bstChart', @json($bstData), 'Penerima BST');
            renderDonutChart('pbiChart', @json($pbiData), 'PBI Jaminan Kesehatan');
            renderDonutChart('cppChart', @json($cppData), 'Penerima CPP');
        });
    </script>
    @endpush
</x-app-layout>