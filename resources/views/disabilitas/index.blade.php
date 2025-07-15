<x-app-layout>
    <x-slot name="header">
        Data Disabilitas Tenaga Kerja
    </x-slot>

    <div class="dashboard-header-container">
        <form method="GET" action="{{ route('disabilitas.index') }}" class="filters-modern">
            @foreach($filterOptions as $key => $options)
            <select name="{{ $key }}" onchange="this.form.submit();">
                <option value="">{{ ucwords(str_replace('_', ' ', $key)) }}</option>
                @foreach($options as $value => $label)
                    <option value="{{ $value }}" @selected(isset($currentFilters[$key]) && $currentFilters[$key] == $value)>{{ $label }}</option>
                @endforeach
            </select>
            @endforeach
            @if(count(array_filter($currentFilters)) > 0)
                <a href="{{ route('disabilitas.index') }}" class="reset-button">Reset</a>
            @endif
        </form>
        <div class="summary-card-container">
            <div class="card">
                <div class="card-icon"><i class="fas fa-wheelchair"></i></div>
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
        {{-- Tambahkan tab Provinsi & Kab/Kot jika diperlukan --}}
    </div>

    {{-- Konten Chart --}}
    <div id="Nasional" class="tab-content active">
        <div class="charts-grid-disabilitas">
            <div class="chart-container">
                <h3>Kesulitan Penglihatan</h3>
                <canvas id="penglihatanChart"></canvas>
            </div>
            <div class="chart-container">
                <h3>Kesulitan Menggunakan Tangan/Jari</h3>
                <canvas id="tanganJariChart"></canvas>
            </div>
            <div class="chart-container">
                <h3>Kesulitan Berbicara/Komunikasi</h3>
                <canvas id="bicaraKomunikasiChart"></canvas>
            </div>
            <div class="chart-container">
                <h3>Kesulitan Pendengaran</h3>
                <canvas id="pendengaranChart"></canvas>
            </div>
            <div class="chart-container">
                <h3>Kesulitan Belajar/Intelektual</h3>
                <canvas id="belajarIntelektualChart"></canvas>
            </div>
            <div class="chart-container">
                <h3>Kesulitan Berjalan/Naik Tangga</h3>
                <canvas id="berjalanNaikTanggaChart"></canvas>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const renderBarChart = (chartId, chartData) => {
                new Chart(document.getElementById(chartId), {
                    type: 'bar',
                    data: {
                        labels: Object.keys(chartData),
                        datasets: [{
                            label: 'Jumlah Tenaga Kerja',
                            data: Object.values(chartData),
                            backgroundColor: '#2ecc71'
                        }]
                    },
                    options: {
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    precision: 0
                                }
                            }
                        }
                    }
                });
            };

            renderBarChart('penglihatanChart', @json($penglihatanData));
            renderBarChart('tanganJariChart', @json($tanganJariData));
            renderBarChart('bicaraKomunikasiChart', @json($bicaraKomunikasiData));
            renderBarChart('pendengaranChart', @json($pendengaranData));
            renderBarChart('belajarIntelektualChart', @json($belajarIntelektualData));
            renderBarChart('berjalanNaikTanggaChart', @json($berjalanNaikTanggaData));
        });
    </script>
    @endpush
</x-app-layout>