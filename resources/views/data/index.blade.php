<x-app-layout>
    <x-slot name="header">
        Data Detail Ketenagakerjaan
    </x-slot>

    <div class="dashboard-header-container">
        <div class="filters-modern">
            <form id="filter-form">
                <select name="provinsi_ktp" id="provinsi-filter">
                    <option value="">Pilih Provinsi</option>
                    @foreach($filterOptions['provinsi_ktp'] as $prov)
                    <option value="{{ $prov }}">{{ $prov }}</option>
                    @endforeach
                </select>
                <select name="kabupaten_kota_ktp" id="kabupaten-filter">
                    <option value="">Pilih Kabupaten/Kota</option>
                </select>
                <!-- @foreach(Arr::except($filterOptions, 'provinsi_ktp') as $key => $options)
                <select name="{{ $key }}">
                    <option value="">{{ ucwords(str_replace('_', ' ', $key)) }}</option>
                    @foreach($options as $value => $label)
                    <option value="{{ $value }}">{{ $label }}</option>
                    @endforeach
                </select>
                @endforeach -->
            </form>
        </div>
    </div>

    <table id="data-table" class="display" style="width:100%">
        <thead>
            <tr>
                <th>NIK</th>
                <th>Nama</th>
                <th>Jenis Kelamin</th>
                <th>Provinsi KTP</th>
                <th>Kab/Kota KTP</th>
                <th>Action</th>
            </tr>
        </thead>
    </table>

    @push('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script>
        $(document).ready(function() {
            let table = $('#data-table').DataTable({
                processing: true,
                serverSide: true,
                searching: false,
                ajax: {
                    url: '{{ route("data.ajax") }}',
                    data: function(d) {
                        d.provinsi_ktp = $('select[name=provinsi_ktp]').val();
                        d.kabupaten_kota_ktp = $('select[name=kabupaten_kota_ktp]').val();
                        d.bekerja = $('select[name=bekerja]').val();
                        d.memiliki_sertifikasi_profesi = $('select[name=memiliki_sertifikasi_profesi]').val();
                        d.pernah_ikut_pbk = $('select[name=pernah_ikut_pbk]').val();
                        d.memiliki_usaha = $('select[name=memiliki_usaha]').val();
                    }
                },
                columns: [{
                        data: 'nik'
                    },
                    {
                        data: 'nama'
                    },
                    {
                        data: 'jenis_kelamin'
                    },
                    {
                        data: 'provinsi_ktp'
                    },
                    {
                        data: 'kabupaten_kota_ktp'
                    },
                    {
                        data: 'action',
                        orderable: false,
                        searchable: false
                    }
                ]
            });

            $('#filter-form select').on('change', function() {
                table.draw();
            });

            $('#provinsi-filter').on('change', function() {
                const provinsi = $(this).val();
                if (!provinsi) {
                    $('#kabupaten-filter').html('<option value="">Pilih Kabupaten/Kota</option>').prop('disabled', true);
                    return;
                }
                $('#kabupaten-filter').html('<option>Memuat...</option>').prop('disabled', true);
                $.get('{{ route("get.kabupaten") }}', {
                    provinsi: provinsi
                }, function(data) {
                    let options = '<option value="">Pilih Kabupaten/Kota</option>';
                    data.forEach(function(kab) {
                        options += `<option value="${kab}">${kab}</option>`;
                    });
                    $('#kabupaten-filter').html(options).prop('disabled', false);
                });
            });
        });
    </script>
    @endpush
</x-app-layout>