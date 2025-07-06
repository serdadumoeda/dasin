<x-app-layout>
    <x-slot name="header">
        Demografi Tenaga Kerja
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
        <form method="GET" action="{{ route('demografi.index') }}" class="filters-modern">
            @foreach($filterOptions as $key => $options)
            <select name="{{ $key }}" onchange="this.form.submit();">
                <option value="">{{ ucwords(str_replace('_', ' ', $key)) }}</option>
                @foreach($options as $value => $label)
                    <option value="{{ $value }}" @selected(isset($currentFilters[$key]) && $currentFilters[$key] == $value)>{{ $label }}</option>
                @endforeach
            </select>
            @endforeach
            @if(count(array_filter($currentFilters)) > 0)
                <a href="{{ route('demografi.index') }}" class="reset-button">Reset</a>
            @endif
        </form>
        <div class="summary-card-container">
            <div class="card">
                <div class="card-icon"><i class="fas fa-users"></i></div>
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
        {{-- Tambahkan tab Provinsi & Kab/Kot jika data per wilayah sudah siap --}}
    </div>

    {{-- Konten Chart --}}
    <div id="Nasional" class="tab-content active">
        <div class="charts-grid">
            <div class="chart-container">
                <h3>Komposisi Jenis Kelamin</h3>
                <canvas id="jenisKelaminChart"></canvas>
            </div>
            <div class="chart-container">
                <h3>Komposisi Kelompok Umur</h3>
                <canvas id="kelompokUmurChart"></canvas>
            </div>
            <div class="chart-container">
                <h3>Komposisi Pendidikan</h3>
                <canvas id="pendidikanChart"></canvas>
            </div>
            <div class="chart-container">
                <h3>Tingkat Kesejahteraan (Desil)</h3>
                <canvas id="kesejahteraanChart"></canvas>
            </div>
        </div>
    </div>
    
    @push('styles')
    <style>
        .charts-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 1.5rem; }
        .chart-container { background: #fff; padding: 1.5rem; border-radius: 0.5rem; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); }
        .chart-container h3 { font-size: 1.125rem; font-weight: 600; margin-bottom: 1rem; color: #1f2937; }
    </style>
    @endpush

    @push('scripts')
    {{-- Memuat Chart.js dan plugin Treemap dari CDN --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-chart-treemap@2.3.0/dist/chartjs-chart-treemap.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Mengambil data dari controller
            const jenisKelaminData = @json($jenisKelaminData);
            const kelompokUmurData = @json($kelompokUmurData);
            const pendidikanData = @json($pendidikanData);
            const kesejahteraanData = @json($kesejahteraanData);

            // 1. Render Pie Chart Jenis Kelamin
            new Chart(document.getElementById('jenisKelaminChart'), {
                type: 'pie',
                data: {
                    labels: Object.keys(jenisKelaminData),
                    datasets: [{
                        label: 'Jumlah',
                        data: Object.values(jenisKelaminData),
                        backgroundColor: ['#3498db', '#e74c3c', '#95a5a6'],
                    }]
                }
            });

            // 2. Render Piramida Penduduk
            const umurLabels = Object.keys(kelompokUmurData).sort();
            new Chart(document.getElementById('kelompokUmurChart'), {
                type: 'bar',
                data: {
                    labels: umurLabels,
                    datasets: [
                        {
                            label: 'Laki-laki',
                            data: umurLabels.map(l => (kelompokUmurData[l]['Laki-laki'] || 0) * -1), // data negatif untuk sisi kiri
                            backgroundColor: '#3498db',
                            barPercentage: 0.9,
                            categoryPercentage: 0.8
                        },
                        {
                            label: 'Perempuan',
                            data: umurLabels.map(l => kelompokUmurData[l]['Perempuan'] || 0),
                            backgroundColor: '#e74c3c',
                            barPercentage: 0.9,
                            categoryPercentage: 0.8
                        }
                    ]
                },
                options: {
                    indexAxis: 'y', // Membuat bar menjadi horizontal
                    scales: {
                        x: {
                            ticks: {
                                callback: value => Math.abs(value) // Tampilkan label sumbu x sebagai nilai absolut
                            }
                        },
                        y: { stacked: true }
                    },
                    plugins: {
                        tooltip: {
                            callbacks: {
                                label: context => `${context.dataset.label}: ${Math.abs(context.raw).toLocaleString('id-ID')}`
                            }
                        }
                    }
                }
            });

            // 3. Render Treemap Pendidikan
            new Chart(document.getElementById('pendidikanChart'), {
                type: 'treemap',
                data: {
                    datasets: [{
                        tree: Object.entries(pendidikanData).map(([key, value]) => ({nama: key, total: value})),
                        key: 'total',
                        groups: ['nama'],
                        backgroundColor: (ctx) => ['#2980b9', '#27ae60', '#f1c40f', '#e67e22', '#c0392b', '#8e44ad', '#16a085'][ctx.index % 7]
                    }]
                },
                options: {
                     plugins: {
                        tooltip: {
                            callbacks: {
                                label: context => `${context.raw.g}: ${context.raw.v.toLocaleString('id-ID')}`
                            }
                        }
                    }
                }
            });

            // 4. Render Bar Chart Kesejahteraan
            new Chart(document.getElementById('kesejahteraanChart'), {
                type: 'bar',
                data: {
                    labels: Object.keys(kesejahteraanData).map(k => `Desil ${k}`),
                    datasets: [{
                        label: 'Jumlah Rumah Tangga',
                        data: Object.values(kesejahteraanData),
                        backgroundColor: '#16a085'
                    }]
                },
                options: { scales: { y: { beginAtZero: true } } }
            });
        });
    </script>
    @endpush
</x-app-layout>