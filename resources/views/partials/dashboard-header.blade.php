<form method="GET" action="{{ route('dashboard') }}" id="filter-form">
    {{-- Input tersembunyi untuk menyimpan dan mengirimkan tab yang sedang aktif saat filter diubah --}}
    <input type="hidden" name="active_tab" id="active_tab_input" value="{{ $active_tab ?? 'Nasional' }}">

    <div class="dashboard-header-container">
        
        {{-- Kolom Filter --}}
        <div class="filters-modern">
            @foreach($filterOptions as $key => $options)
            <select name="{{ $key }}" onchange="document.getElementById('filter-form').submit();">
                <option value="">{{ ucwords(str_replace('_', ' ', $key)) }}</option>
                @foreach($options as $value => $label)
                    <option value="{{ $value }}" @selected(isset($currentFilters[$key]) && $currentFilters[$key] == $value)>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
            @endforeach

            {{-- Tombol Reset akan muncul hanya jika ada filter yang diterapkan --}}
            @if(count(array_filter($currentFilters)) > 0)
                <a href="{{ route('dashboard') }}" class="reset-button">Reset Filter</a>
            @endif
        </div>

        {{-- Kolom Kartu Ringkasan --}}
        <div class="summary-container">
            <div class="dashboard-summary">
                <div class="card">
                    <div class="card-icon"><i class="fas fa-users"></i></div>
                    <div class="card-content">
                        <p>Jumlah Tenaga Kerja Terdata</p>
                        <h2>{{ number_format($totalPekerja) }}</h2>
                    </div>
                </div>
            </div>
        </div>

        {{-- Kolom Periode Pemutakhiran Data --}}
        <div class="periode-data">
            <p>Periode Pemutakhiran Data</p>
            <h4>{{ now()->format('d/m/Y') }}</h4>
        </div>

    </div>
</form>

{{-- CSS khusus untuk menata layout header ini --}}
@push('styles')
<style>
    .dashboard-header-container {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 24px;
        flex-wrap: wrap;
    }
    .filters-modern {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
        gap: 16px;
        flex: 3; /* Filter mengambil porsi lebih besar */
        min-width: 400px;
    }
    .filters-modern select, .reset-button {
        width: 100%;
        border: 1px solid #ced4da;
        border-radius: 6px;
        padding: 10px 14px;
        background-color: #fff;
        font-size: 14px;
        height: 42px; /* Menyamakan tinggi */
    }
    .summary-container {
        flex: 2; /* Kartu mengambil porsi menengah */
        display: flex;
        justify-content: center;
        min-width: 320px;
    }
    .dashboard-summary {
        margin: 0;
        width: 100%;
        max-width: 400px;
    }
    .periode-data {
        flex: 1; /* Periode data mengambil porsi terkecil */
        text-align: right;
        color: #6c757d;
        padding-top: 5px;
        min-width: 180px;
    }
    .periode-data p {
        font-size: 12px;
        margin-bottom: 5px;
        white-space: nowrap;
    }
    .periode-data h4 {
        font-weight: 600;
        color: #343a40;
    }
    .reset-button {
        text-decoration: none;
        background-color: #f8d7da;
        color: #721c24;
        text-align: center;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 500;
        transition: background-color 0.2s;
    }
    .reset-button:hover {
        background-color: #f1b0b7;
    }
</style>
@endpush