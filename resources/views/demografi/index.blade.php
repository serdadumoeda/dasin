<x-app-layout>
    <x-slot name="header">
        Demografi Tenaga Kerja
    </x-slot>

    {{-- Header dengan Filter, Card, dan Periode Data --}}
    <div class="dashboard-header-container">
        <form method="GET" action="{{ route('demografi.index') }}" class="filters-modern">
            @foreach($filterOptions as $key => $options)
            <select name="{{ $key }}" onchange="this.form.submit();">
                <option value="">{{ ucwords(str_replace('_', ' ', $key)) }}</option>
                @foreach($options as $value => $label)
                <option value="{{ $value }}" @selected(isset($currentFilters[$key]) && $currentFilters[$key]==$value)>{{ $label }}</option>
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
                    datasets: [{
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
                        y: {
                            stacked: true
                        }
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
                        tree: Object.entries(pendidikanData).map(([key, value]) => ({
                            nama: key,
                            total: value
                        })),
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
                options: {
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        });
    </script>
    @endpush
</x-app-layout>