<x-app-layout>
    <x-slot name="header">
        Data Detail Ketenagakerjaan
    </x-slot>

    {{-- Menambahkan CSS yang hilang untuk filter dan header --}}
    @push('styles')
    <style>
        .dashboard-header-container {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 24px;
            flex-wrap: wrap;
            margin-bottom: 1.5rem;
        }
        .filters-modern {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            gap: 1rem;
            flex-grow: 1; /* Biarkan filter mengisi ruang yang tersedia */
        }
        .filters-modern select {
            width: 100%;
            border: 1px solid #d1d5db;
            border-radius: 0.375rem;
            padding: 0.6rem 1rem;
            background-color: #fff;
            font-size: 0.875rem;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .filters-modern select:focus {
            border-color: #007bff;
            box-shadow: 0 0 0 2px rgba(0, 123, 255, 0.25);
            outline: none;
        }
        .reset-button {
            text-decoration: none;
            padding: 0.6rem 1rem;
            border-radius: 0.375rem;
            background-color: #e5e7eb;
            color: #374151;
            text-align: center;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 0.875rem;
            transition: background-color 0.2s;
        }
        .reset-button:hover {
            background-color: #d1d5db;
        }
    </style>
    @endpush

    <div class="content-card">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('warning') || session('error'))
            <div class="alert alert-danger">{{ session('warning') ?: session('error') }}</div>
        @endif

        {{-- FORMULIR FILTER --}}
        <div class="card-header" style="display: block; border-bottom: none; padding-bottom: 0;">
             <form method="GET" action="{{ route('data.index') }}" id="filter-form-detail">
                {{-- Menggunakan class yang sama dengan dashboard --}}
                <div class="dashboard-header-container">
                    <div class="filters-modern">
                        @foreach($filterOptions as $key => $options)
                        <select name="{{ $key }}" onchange="this.form.submit();">
                            <option value="">{{ ucwords(str_replace('_', ' ', $key)) }}</option>
                            @foreach($options as $value => $label)
                                <option value="{{ $value }}" @selected(isset($currentFilters[$key]) && $currentFilters[$key] == $value)>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        @endforeach
                        
                        @if(count(array_filter($currentFilters)) > 0)
                            <a href="{{ route('data.index') }}" class="reset-button">Reset Filter</a>
                        @endif
                    </div>
                </div>
            </form>
            <h3 style="border-top: 1px solid #e5e7eb; padding-top: 20px; margin-top:20px;">
                Daftar Lengkap Tenaga Kerja (Halaman {{ $data->currentPage() }} dari {{ $data->lastPage() }})
            </h3>
        </div>

        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="min-width: 280px;">NIK</th>
                        <th>Nama</th>
                        <th>Jenis Kelamin</th>
                        <th>Umur</th>
                        <th>Provinsi KTP</th>
                        <th>Kab/Kot KTP</th>
                        <th>Kecamatan KTP</th>
                        <th>Provinsi Domisili</th>
                        <th>Kab/Kot Domisili</th>
                        <th>Kecamatan Domisili</th>
                        <th>Pendidikan</th>
                        <th>Kesulitan Penglihatan</th>
                        <th>Kesulitan Pendengaran</th>
                        <th>Kesulitan Berjalan Naik Tangga</th>
                        <th>Kesulitan Menggunakan Tangan Jari</th>
                        <th>Kesulitan Belajar Pentelektual</th>
                        <th>Kesulitan Mengendalikan Perilaku</th>
                        <th>Kesulitan Berbicara Berkomunikasi</th>
                        <th>Kesulitan Mengurus Diri</th>
                        <th>Kesulitan Mengingat Berkonsentrasi</th>
                        <th>Desil Kesejahteraan</th>
                        <th>Pernah Ikut PBK</th>
                        <th>Penerima Kartu Prakerja</th>
                        <th>Pernah Ikut Pemagangan</th>
                        <th>Memiliki Sertifikasi Profesi</th>
                        <th>Bekerja</th>
                        <th>Sektor Pekerjaan</th>
                        <th>Gaji/Upah</th>
                        <th>Status ASN</th>
                        <th>Status TNI/POLRI</th>
                        <th>Profesi Guru</th>
                        <th>Kepesertaan BPJS TK</th>
                        <th>Status Aktifasi BPJS TK</th>
                        <th>Tanggal Kepesertaan</th>
                        <th>Tanggal Nonaktif</th>
                        <th>Segmen BPJS TK</th>
                        <th>Terdaftar JKK</th>
                        <th>Terdaftar JKMK</th>
                        <th>Terdaftar JHTK</th>
                        <th>Terdaftar JKPK</th>
                        <th>Terdaftar JPK</th>
                        <th>Mencari Kerja di Karirhub</th>
                        <th>Memiliki Usaha</th>
                        <th>Pernah Menerima Bantuan Sembako</th>
                        <th>Menerima PKH</th>
                        <th>Pernah Menerima BPUM</th>
                        <th>Pernah Menerima BST</th>
                        <th>Pernah Menerima Cadangan Pangan Pemerintah</th>
                        <th>Pernah Menerima Iuran</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($data as $item)
                        <tr>
                            {{-- NIK dengan Masking & Logika Tombol Minta Akses --}}
                            <td style="font-family: monospace;">
                                @if($unmaskNik)
                                    <span>{{ $item->nik }}</span>
                                @else
                                    <div class="action-cell" style="justify-content: space-between; gap: 1rem;">
                                        <span>{{ $item->masked_nik }}</span>
                                        @can('request unmasked data')
                                            @if(in_array($item->nik, $requestedNiks))
                                                <button type="button" class="btn btn-secondary" style="padding: 4px 10px; font-size: 0.75rem; white-space: nowrap; cursor: not-allowed;" disabled>
                                                    <i class="fas fa-check"></i> Diminta
                                                </button>
                                            @else
                                                <form action="{{ route('access.request.store') }}" method="POST" style="margin: 0;">
                                                    @csrf
                                                    <input type="hidden" name="nik_requested" value="{{ $item->nik }}">
                                                    <button type="submit" class="btn btn-primary" style="padding: 4px 10px; font-size: 0.75rem; white-space: nowrap;">
                                                        <i class="fas fa-unlock-alt"></i> Minta Akses
                                                    </button>
                                                </form>
                                            @endif
                                        @endcan
                                    </div>
                                @endif
                            </td>
                            {{-- Data Kolom Lainnya --}}
                            <td>{{ $item->nama }}</td>
                            <td>{{ $item->jenis_kelamin }}</td>
                            <td>{{ $item->umur }}</td>
                            <td>{{ $item->provinsi_ktp }}</td>
                            <td>{{ $item->kabupaten_kota_ktp }}</td>
                            <td>{{ $item->kecamatan_ktp }}</td>
                            <td>{{ $item->provinsi_domisili }}</td>
                            <td>{{ $item->kabupaten_kota_domisili }}</td>
                            <td>{{ $item->kecamatan_domisili }}</td>
                            <td>{{ $item->pendidikan_formal }}</td>
                            <td>{{ $item->kesulitan_penglihatan == 't' ? 'Ya' : ($item->kesulitan_penglihatan == 'f' ? 'Tidak' : 'N/A') }}</td>
                            <td>{{ $item->kesulitan_pendengaran == 't' ? 'Ya' : ($item->kesulitan_pendengaran == 'f' ? 'Tidak' : 'N/A') }}</td>
                            <td>{{ $item->kesulitan_berjalan_naik_tangga == 't' ? 'Ya' : ($item->kesulitan_berjalan_naik_tangga == 'f' ? 'Tidak' : 'N/A') }}</td>
                            <td>{{ $item->kesulitan_menggunakan_tangan_jari == 't' ? 'Ya' : ($item->kesulitan_menggunakan_tangan_jari == 'f' ? 'Tidak' : 'N/A') }}</td>
                            <td>{{ $item->kesulitan_belajar_pentelektual == 't' ? 'Ya' : ($item->kesulitan_belajar_pentelektual == 'f' ? 'Tidak' : 'N/A') }}</td>
                            <td>{{ $item->kesulitan_mengendalikan_perilaku == 't' ? 'Ya' : ($item->kesulitan_mengendalikan_perilaku == 'f' ? 'Tidak' : 'N/A') }}</td>
                            <td>{{ $item->kesulitan_berbicara_berkomunikasi == 't' ? 'Ya' : ($item->kesulitan_berbicara_berkomunikasi == 'f' ? 'Tidak' : 'N/A') }}</td>
                            <td>{{ $item->kesulitan_mengurus_diri == 't' ? 'Ya' : ($item->kesulitan_mengurus_diri == 'f' ? 'Tidak' : 'N/A') }}</td>
                            <td>{{ $item->kesulitan_mengingat_berkonsentrasi == 't' ? 'Ya' : ($item->kesulitan_mengingat_berkonsentrasi == 'f' ? 'Tidak' : 'N/A') }}</td>
                            <td>{{ $item->desil_kesejahteraan }}</td>
                            <td>{{ $item->pernah_ikut_pbk == 't' ? 'Ya' : ($item->pernah_ikut_pbk == 'f' ? 'Tidak' : 'N/A') }}</td>
                            <td>{{ $item->penerima_kartu_prakerja == 't' ? 'Ya' : ($item->penerima_kartu_prakerja == 'f' ? 'Tidak' : 'N/A') }}</td>
                            <td>{{ $item->pernah_ikut_pemagangan == 't' ? 'Ya' : ($item->pernah_ikut_pemagangan == 'f' ? 'Tidak' : 'N/A') }}</td>
                            <td>{{ $item->memiliki_sertifikasi_profesi == 't' ? 'Ya' : ($item->memiliki_sertifikasi_profesi == 'f' ? 'Tidak' : 'N/A') }}</td>
                            <td>{{ $item->bekerja == 't' ? 'Bekerja' : ($item->bekerja == 'f' ? 'Tidak' : 'N/A') }}</td>
                            <td>{{ $item->sektor_pekerjaan }}</td>  
                            <td>{{ $item->gaji_upah ? 'Rp ' . number_format($item->gaji_upah, 0, ',', '.') : 'N/A' }}</td>
                            <td>{{ $item->status_asn == 't' ? 'Ya' : ($item->status_asn == 'f' ? 'Bukan ASN' : 'N/A') }}</td>
                            <td>{{ $item->status_tni_polri == 't' ? 'Ya' : ($item->status_tni_polri == 'f' ? 'Bukan TNI/POLRI' : 'N/A') }}</td>
                            <td>{{ $item->profesi_guru == 't' ? 'Ya' : ($item->profesi_guru == 'f' ? 'Tidak' : 'N/A') }}</td>
                            <td>{{ $item->kepesertaan_bpjs_tk == 't' ? 'Ya' : ($item->kepesertaan_bpjs_tk == 'f' ? 'Tidak' : 'N/A') }}</td>
                            <td>{{ $item->status_aktifasi_bpjs_tk == 't' ? 'Ya' : ($item->status_aktifasi_bpjs_tk == 'f' ? 'Tidak' : 'N/A') }}</td>
                            <td>{{ $item->tgl_kepesertaan }}</td>
                            <td>{{ $item->tgl_nonaktif }}</td>
                            <td>{{ $item->segmen_bpjs_tk }}</td>
                            <td>{{ $item->terdaftar_jkkk == 't' ? 'Ya' : ($item->terdaftar_jkkk == 'f' ? 'Tidak' : 'N/A') }}</td>
                            <td>{{ $item->terdaftar_jkmk == 't' ? 'Ya' : ($item->terdaftar_jkmk == 'f' ? 'Tidak' : 'N/A') }}</td>
                            <td>{{ $item->terdaftar_jhtk == 't' ? 'Ya' : ($item->terdaftar_jhtk == 'f' ? 'Tidak' : 'N/A') }}</td>
                            <td>{{ $item->terdaftar_jkpk == 't' ? 'Ya' : ($item->terdaftar_jkpk == 'f' ? 'Tidak' : 'N/A') }}</td>
                            <td>{{ $item->terdaftar_jpk == 't' ? 'Ya' : ($item->terdaftar_jpk == 'f' ? 'Tidak' : 'N/A') }}</td>
                            <td>{{ $item->mencari_kerja_di_karirhub == 't' ? 'Ya' : ($item->mencari_kerja_di_karirhub == 'f' ? 'Tidak' : 'N/A') }}</td>
                            <td>{{ $item->memiliki_usaha == 't' ? 'Ya' : ($item->memiliki_usaha == 'f' ? 'Tidak' : 'N/A') }}</td>
                            <td>{{ $item->pernah_menerima_bantuan_sembako == 't' ? 'Ya' : ($item->pernah_menerima_bantuan_sembako == 'f' ? 'Tidak' : 'N/A') }}</td>
                            <td>{{ $item->menerima_pkh == 't' ? 'Ya' : ($item->menerima_pkh == 'f' ? 'Tidak' : 'N/A') }}</td>
                            <td>{{ $item->pernah_menerima_bpum == 't' ? 'Ya' : ($item->pernah_menerima_bpum == 'f' ? 'Tidak' : 'N/A') }}</td>
                            <td>{{ $item->pernah_menerima_bst == 't' ? 'Ya' : ($item->pernah_menerima_bst == 'f' ? 'Tidak' : 'N/A') }}</td>
                            <td>{{ $item->pernah_menerima_cadangan_pangan_pemerintah == 't' ? 'Ya' : ($item->pernah_menerima_cadangan_pangan_pemerintah == 'f' ? 'Tidak' : 'N/A') }}</td>   
                            <td>{{ $item->pernah_menerima_iuran == 't' ? 'Ya' : ($item->pernah_menerima_iuran == 'f' ? 'Tidak' : 'N/A') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" style="text-align: center; padding: 20px;">
                                Tidak ada data yang cocok dengan filter Anda.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if ($data->hasPages())
            <div class="pagination-container">
                {{ $data->appends(request()->query())->links() }}
            </div>
        @endif
    </div>
</x-app-layout>