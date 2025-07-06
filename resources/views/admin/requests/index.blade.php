<x-app-layout>
    <x-slot name="header">
        Persetujuan Akses Data
    </x-slot>

    <div class="content-card">
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        @if (session('warning'))
            <div class="alert alert-danger">
                {{ session('warning') }}
            </div>
        @endif

        <div class="card-header" style="justify-content: flex-start;">
            <h3>Daftar Permintaan Tertunda</h3>
        </div>

        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Pemohon</th>
                        <th>NIK yang Diminta</th>
                        <th>Waktu Permintaan</th>
                        <th style="width: 20%;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($requests as $request)
                        <tr>
                            <td>
                                <div>{{ $request->user->name }}</div>
                                <div style="font-size: 0.8rem; color: #6c757d;">{{ $request->user->email }}</div>
                            </td>
                            <td style="font-family: monospace;">{{ $request->nik_requested }}</td>
                            <td>{{ $request->created_at->format('d F Y, H:i') }}</td>
                            <td class="action-cell">
                                {{-- Tombol Setujui --}}
                                <form method="POST" action="{{ route('admin.requests.approve', $request) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-approve">
                                        <i class="fas fa-check"></i> Setujui
                                    </button>
                                </form>
                                {{-- Tombol Tolak --}}
                                <form method="POST" action="{{ route('admin.requests.reject', $request) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-delete">
                                        <i class="fas fa-times"></i> Tolak
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align: center; padding: 20px;">Tidak ada permintaan akses yang sedang menunggu persetujuan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($requests->hasPages())
            <div class="pagination-container">
                {{ $requests->links() }}
            </div>
        @endif
    </div>

    {{-- Menambahkan sedikit style khusus untuk tombol Setujui --}}
    @push('styles')
    <style>
        .btn-approve {
            background-color: #28a745;
            color: white;
            border-color: #28a745;
        }
        .btn-approve:hover {
            background-color: #218838;
            border-color: #1e7e34;
        }
    </style>
    @endpush

</x-app-layout>