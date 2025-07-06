<x-app-layout>
    <x-slot name="header">
        Akses Bantuan Sosial (Bansos)
    </x-slot>
    @push('styles')
    <style>
        /* Modern Tab Styling */
        .tabs { display: flex; border-bottom: 2px solid #e5e7eb; margin-bottom: 1.5rem; }
        .tab-button {
            padding: 12px 24px;
            cursor: pointer;
            border: none;
            background-color: transparent;
            font-size: 1rem;
            font-weight: 600;
            color: #6b7280;
            border-bottom: 3px solid transparent;
            margin-bottom: -2px;
            transition: all 0.2s ease-in-out;
        }
        .tab-button:hover { color: #374151; }
        .tab-button.active { color: #007bff; border-bottom-color: #007bff; }
        .tab-content { display: none; }
        .tab-content.active { display: block; animation: fadeIn 0.5s; }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }

        /* Modern Header & Filter Styling */
        .dashboard-header-container { display: flex; justify-content: space-between; align-items: flex-start; gap: 24px; flex-wrap: wrap; margin-bottom: 1.5rem; }
        .filters-modern { display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 1rem; flex: 3 1 500px; }
        .filters-modern select {
            width: 100%;
            border: 1px solid #d1d5db;
            border-radius: 0.375rem;
            padding: 0.6rem 1rem;
            background-color: #fff;
            font-size: 0.875rem;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .filters-modern select:focus { border-color: #007bff; box-shadow: 0 0 0 2px rgba(0, 123, 255, 0.25); outline: none; }
        .summary-card-container { flex: 2 1 320px; }
        .periode-data-container { flex: 1 1 180px; text-align: right; color: #6b7280; padding-top: 0.5rem; }
        .periode-data-container p { font-size: 0.75rem; margin-bottom: 0.25rem; text-transform: uppercase; letter-spacing: 0.5px; }
        .periode-data-container h4 { font-weight: 600; font-size: 1rem; color: #1f2937; }
        .reset-button { text-decoration:none; padding: 0.6rem 1rem; border-radius: 0.375rem; background-color: #e5e7eb; color: #374151; text-align:center; display:flex; align-items:center; justify-content:center; font-weight: 600; font-size: 0.875rem; transition: background-color 0.2s; }
        .reset-button:hover { background-color: #d1d5db; }

        /* Map & Legend */
        .map-container { height: 550px; width: 100%; border-radius: 0.5rem; background-color: #f3f4f6; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1), 0 2px 4px -2px rgba(0,0,0,0.1); }
        .legend { line-height: 18px; color: #555; background: white; padding: 6px 10px; border-radius: 5px; box-shadow: 0 1px 5px rgba(0,0,0,0.2); }
        .legend i { width: 18px; height: 18px; float: left; margin-right: 8px; opacity: 0.9; border: 1px solid #ccc; }
        .charts-grid { 
            display: grid;
            grid-template-columns: repeat(2, 1fr); /* 2 kolom */
            gap: 1.5rem;
        }
        @media (max-width: 992px) {
            .charts-grid {
                grid-template-columns: 1fr; /* 1 kolom di layar kecil */
            }
        }
        .chart-container { background: #fff; padding: 1.5rem; border-radius: 0.5rem; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); }
        .chart-container h3 { font-size: 1.125rem; font-weight: 600; margin-bottom: 1rem; color: #1f2937; }
    </style>
    @endpush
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

    @push('styles')
    <style>
        .charts-grid-bansos {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 1.5rem;
        }
        .chart-container { background: #fff; padding: 1.5rem; border-radius: 0.5rem; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); }
        .chart-container h3 { font-size: 1.125rem; font-weight: 600; margin-bottom: 1rem; color: #1f2937; }
    </style>
    @endpush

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