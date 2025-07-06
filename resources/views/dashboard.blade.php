<x-app-layout>
    <x-slot name="header">
        Dashboard Data Induk Ketenagakerjaan
    </x-slot>

    @push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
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
    </style>
    @endpush

    <form method="GET" action="{{ route('dashboard') }}" id="dashboard-form">
        <input type="hidden" name="active_tab" id="active_tab_input" value="{{ $active_tab }}">

        <div class="dashboard-header-container">
            <div class="filters-modern">
                @foreach($filterOptions as $key => $options)
                <select name="{{ $key }}" onchange="document.getElementById('dashboard-form').submit();">
                    <option value="">{{ ucwords(str_replace('_', ' ', $key)) }}</option>
                    @foreach($options as $value => $label)
                        <option value="{{ $value }}" @selected(isset($currentFilters[$key]) && $currentFilters[$key] == $value)>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
                @endforeach
                
                @if(count(array_filter(Arr::except($currentFilters, 'active_tab'))) > 0)
                    <a href="{{ route('dashboard', ['active_tab' => $active_tab]) }}" class="reset-button">Reset Filter</a>
                @endif
            </div>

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
    </form>

    <div class="tabs">
        <button class="tab-button" data-tab="Nasional">Nasional</button>
        <button class="tab-button" data-tab="Provinsi">Provinsi</button>
        <button class="tab-button" data-tab="KabupatenKota">Kabupaten/Kota</button>
    </div>

    <div class="tab-content-container">
        @php $tabs = ['Nasional', 'Provinsi', 'KabupatenKota']; @endphp
        @foreach($tabs as $tab)
        <div id="{{ $tab }}" class="tab-content">
            <section class="data-section">
                <div id="map-{{ strtolower($tab) }}" class="map-container"></div>
            </section>
        </div>
        @endforeach
    </div>

    @push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        try {
            const activeTabFromBackend = @json($active_tab ?? 'Nasional');
            const mainForm = document.getElementById('dashboard-form');
            const activeTabInput = document.getElementById('active_tab_input');
            const tabs = document.querySelectorAll('.tab-button');
            const tabContents = document.querySelectorAll('.tab-content');
            let maps = { nasional: null, provinsi: null, kabupatenkota: null };
            
            const mapConfig = {
                center: [-2.5, 118.0],
                zoom: 5,
                tileLayer: 'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
                attribution: '&copy; OpenStreetMap contributors'
            };
            
            const provinsiData = @json($provinsiData);
            const kabupatenData = @json($kabupatenData);

            function openTab(tabName, shouldSubmit = false) {
                tabContents.forEach(c => c.classList.remove('active'));
                tabs.forEach(t => t.classList.remove('active'));
                const activeContent = document.getElementById(tabName);
                const activeTabButton = document.querySelector(`.tab-button[data-tab="${tabName}"]`);
                if (activeContent) activeContent.classList.add('active');
                if (activeTabButton) activeTabButton.classList.add('active');
                
                activeTabInput.value = tabName;

                const mapId = tabName.toLowerCase();
                if (!maps[mapId]) {
                    if (tabName === 'Nasional') initNasionalMap();
                    else if (tabName === 'Provinsi') initProvinsiMap();
                    else if (tabName === 'KabupatenKota') initKabupatenMap();
                } else {
                    setTimeout(() => { if (maps[mapId]) maps[mapId].invalidateSize() }, 10);
                }
                
                if (shouldSubmit) {
                    mainForm.submit();
                }
            }
            
            tabs.forEach(tab => {
                tab.addEventListener('click', (e) => {
                    openTab(e.currentTarget.dataset.tab, true);
                });
            });
            
            const getColor = (value, max) => !value || value <= 0 ? '#ECEFF1' : value > max * 0.8 ? '#800026' : value > max * 0.6 ? '#BD0026' : value > max * 0.4 ? '#E31A1C' : value > max * 0.2 ? '#FC4E2A' : value > 0.1 ? '#FD8D3C' : value > 0.05 ? '#FEB24C' : '#FFEDA0';
            
            const createLegend = (map, maxVal) => {
                if (map.legend) map.removeControl(map.legend);
                const legend = L.control({position: 'bottomright'});
                legend.onAdd = function () {
                    const div = L.DomUtil.create('div', 'info legend');
                    const grades = [0, maxVal * 0.05, maxVal * 0.1, maxVal * 0.2, maxVal * 0.4, maxVal * 0.6, maxVal * 0.8].map(v => Math.round(v));
                    div.innerHTML += '<h4>Jumlah Data</h4>';
                    for (let i = 0; i < grades.length; i++) {
                        div.innerHTML += `<i style="background:${getColor(grades[i] + 1, maxVal)}"></i> ${grades[i].toLocaleString('id-ID')}${grades[i + 1] ? ' &ndash; ' + grades[i + 1].toLocaleString('id-ID') + '<br>' : '+'}`;
                    }
                    return div;
                };
                map.legend = legend;
                legend.addTo(map);
            };

            const initNasionalMap = () => {
                maps.nasional = L.map('map-nasional').setView(mapConfig.center, mapConfig.zoom);
                L.tileLayer(mapConfig.tileLayer, { attribution: mapConfig.attribution }).addTo(maps.nasional);
                fetch('{{ asset('data/38 Provinsi Indonesia - Provinsi.json') }}')
                    .then(res => res.json()).then(data => {
                        L.geoJson(data, { style: { fillColor: '#3498db', weight: 0.5, color: '#3498db', fillOpacity: 0.7 } }).addTo(maps.nasional);
                    });
            };

            const initProvinsiMap = () => {
                maps.provinsi = L.map('map-provinsi').setView(mapConfig.center, mapConfig.zoom);
                L.tileLayer(mapConfig.tileLayer, { attribution: mapConfig.attribution }).addTo(maps.provinsi);
                fetch('{{ asset('data/38 Provinsi Indonesia - Provinsi.json') }}')
                    .then(res => res.json()).then(geoData => {
                        const values = Object.values(provinsiData).map(d => d.total);
                        const maxVal = values.length > 0 ? Math.max(...values) : 1;
                        const geojsonLayer = L.geoJson(geoData, {
                            style: f => ({ fillColor: getColor((provinsiData[String(f.properties.KODE_PROV)] || {}).total, maxVal), weight: 1, color: 'white', fillOpacity: 0.9 }),
                            onEachFeature: (f, l) => {
                                const provData = provinsiData[String(f.properties.KODE_PROV)] || {total: 0};
                                l.bindTooltip(`<b>${f.properties.PROVINSI}</b><br>Jumlah: ${provData.total.toLocaleString('id-ID')}`);
                                l.on({ mouseover: e => e.target.setStyle({ weight: 3, color: '#333' }), mouseout: e => geojsonLayer.resetStyle(e.target), click: e => maps.provinsi.fitBounds(e.target.getBounds()) });
                            }
                        }).addTo(maps.provinsi);
                        if (maxVal > 0) createLegend(maps.provinsi, maxVal);
                    });
            };
            
            const initKabupatenMap = () => {
                maps.kabupatenkota = L.map('map-kabupatenkota').setView(mapConfig.center, mapConfig.zoom);
                L.tileLayer(mapConfig.tileLayer, { attribution: mapConfig.attribution }).addTo(maps.kabupatenkota);
                fetch('{{ asset('data/38 Provinsi Indonesia - Kabupaten.json') }}')
                    .then(res => res.json()).then(geoData => {
                        const values = Object.values(kabupatenData).map(d => d.total);
                        const maxVal = values.length > 0 ? Math.max(...values) : 1;
                        const geojsonLayer = L.geoJson(geoData, {
                            style: f => ({ fillColor: getColor((kabupatenData[String(f.properties.KDPKAB).replace('.','')] || {}).total, maxVal), weight: 1, color: 'white', fillOpacity: 0.9 }),
                            onEachFeature: (f, l) => {
                                const geoCode = String(f.properties.KDPKAB).replace('.','');
                                const kabData = kabupatenData[geoCode] || {total: 0};
                                l.bindTooltip(`<b>${f.properties.WADMKK}</b><br>${f.properties.WADMPR}<br>Jumlah: ${kabData.total.toLocaleString('id-ID')}`);
                                l.on({ mouseover: e => e.target.setStyle({ weight: 2, color: '#333' }), mouseout: e => geojsonLayer.resetStyle(e.target), click: e => maps.kabupatenkota.fitBounds(e.target.getBounds()) });
                            }
                        }).addTo(maps.kabupatenkota);
                        if (maxVal > 0) createLegend(maps.kabupatenkota, maxVal);
                    });
            };

            openTab(activeTabFromBackend, false);

        } catch (error) {
            console.error("Terjadi error pada skrip dashboard:", error);
            document.body.innerHTML = `<div style="padding:20px;"><h1>Terjadi Kesalahan Kritis</h1><p>Halaman tidak dapat dimuat karena ada error pada skrip. Silakan periksa console log browser (F12) untuk melihat detail error.</p><pre>${error.stack}</pre></div>`;
        }
    });
    </script>
    @endpush
</x-app-layout>