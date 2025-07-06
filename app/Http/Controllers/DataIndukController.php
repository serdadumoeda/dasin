<?php

namespace App\Http\Controllers;

use App\Models\DataInduk;
use App\Models\AccessRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DataIndukController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        // Cek permission dasar
        if (!$user->can('view masked data') && !$user->can('view unmasked data')) {
            abort(403);
        }
        
        // Opsi filter
        $filterOptions = [
            'bekerja' => ['t' => 'Bekerja', 'f' => 'Tidak Bekerja', 'null' => 'N/A'],
            'memiliki_sertifikasi_profesi' => ['t' => 'Ya', 'f' => 'Tidak', 'null' => 'N/A'],
            'pernah_ikut_pbk' => ['t' => 'Ya', 'f' => 'Tidak', 'null' => 'N/A'],
            'memiliki_usaha' => ['t' => 'Ya', 'f' => 'Tidak', 'null' => 'N/A'],
            // Tambahkan filter lain jika perlu
        ];

        // Query dasar ke tabel master
        $query = DataInduk::query();

        // Terapkan filter dari request ke query
        foreach ($filterOptions as $key => $options) {
            if ($request->filled($key)) {
                $value = $request->input($key);
                if ($value === 'null') {
                    $query->whereNull($key);
                } else {
                    $query->where($key, $value);
                }
            }
        }
        
        // KUNCI PERFORMA: Gunakan paginate() setelah query difilter
        // Ini hanya akan mengambil 15 baris data per halaman
        $data = $query->paginate(15)->withQueryString(); // withQueryString() untuk membawa parameter filter saat pindah halaman

        // Ambil NIK yang sudah pernah di-request oleh user ini untuk menonaktifkan tombol
        $requestedNiks = AccessRequest::where('user_id', $user->id)
            ->whereIn('nik_requested', $data->pluck('nik'))
            ->pluck('nik_requested')
            ->toArray();
        
        // Cek apakah user Mikro punya akses temporer yang masih aktif
        $hasTemporaryAccess = AccessRequest::where('user_id', $user->id)
                                ->where('status', 'approved')
                                ->where('expires_at', '>', now())
                                ->exists();

        $unmaskNik = $user->can('view unmasked data') || $hasTemporaryAccess;

        return view('data.index', [
            'data' => $data,
            'unmaskNik' => $unmaskNik,
            'filterOptions' => $filterOptions,
            'currentFilters' => $request->all(),
            'requestedNiks' => $requestedNiks
        ]);
    }
}