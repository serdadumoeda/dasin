<?php
namespace App\Http\Controllers;

use App\Models\DataInduk;
use App\Models\AccessRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DataIndukController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        if (!$user->can('view masked data') && !$user->can('view unmasked data')) {
            abort(403);
        }

        $filterOptions = [
            'provinsi_ktp' => DataInduk::select('provinsi_ktp')->whereNotNull('provinsi_ktp')->distinct()->orderBy('provinsi_ktp')->pluck('provinsi_ktp'),
            'bekerja' => ['t' => 'Bekerja', 'f' => 'Tidak Bekerja', 'null' => 'N/A'],
            'memiliki_sertifikasi_profesi' => ['t' => 'Ya', 'f' => 'Tidak', 'null' => 'N/A'],
            'pernah_ikut_pbk' => ['t' => 'Ya', 'f' => 'Tidak', 'null' => 'N/A'],
            'memiliki_usaha' => ['t' => 'Ya', 'f' => 'Tidak', 'null' => 'N/A'],
        ];

        $query = DataInduk::query();

        // Terapkan semua filter
        if ($request->filled('provinsi_ktp')) $query->where('provinsi_ktp', $request->provinsi_ktp);
        if ($request->filled('kabupaten_kota_ktp')) $query->where('kabupaten_kota_ktp', $request->kabupaten_kota_ktp);
        if ($request->filled('bekerja')) $request->bekerja === 'null' ? $query->whereNull('bekerja') : $query->where('bekerja', $request->bekerja);
        if ($request->filled('memiliki_sertifikasi_profesi')) $request->memiliki_sertifikasi_profesi === 'null' ? $query->whereNull('memiliki_sertifikasi_profesi') : $query->where('memiliki_sertifikasi_profesi', $request->memiliki_sertifikasi_profesi);
        if ($request->filled('pernah_ikut_pbk')) $request->pernah_ikut_pbk === 'null' ? $query->whereNull('pernah_ikut_pbk') : $query->where('pernah_ikut_pbk', $request->pernah_ikut_pbk);
        if ($request->filled('memiliki_usaha')) $request->memiliki_usaha === 'null' ? $query->whereNull('memiliki_usaha') : $query->where('memiliki_usaha', $request->memiliki_usaha);

        // Logika Pencarian (hanya jika akses sudah dibuka)
        $hasTemporaryAccess = AccessRequest::where('user_id', $user->id)->where('status', 'approved')->where('expires_at', '>', now())->exists();
        $unmaskNik = $user->can('view unmasked data') || $hasTemporaryAccess;

        if ($unmaskNik && $request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('nik', 'like', "%{$searchTerm}%")
                  ->orWhere('nama', 'like', "%{$searchTerm}%");
            });
        }

        // Gunakan simplePaginate untuk performa maksimal
        $data = $query->simplePaginate(15)->withQueryString();

        return view('data.index', compact('data', 'unmaskNik', 'filterOptions', 'hasTemporaryAccess'));
    }

    // Method baru untuk API cascading dropdown
    public function getKabupaten(Request $request)
    {
        $kabupaten = DataInduk::select('kabupaten_kota_ktp')
            ->where('provinsi_ktp', $request->provinsi)
            ->whereNotNull('kabupaten_kota_ktp')
            ->distinct()
            ->orderBy('kabupaten_kota_ktp')
            ->pluck('kabupaten_kota_ktp');
        return response()->json($kabupaten);
    }

    // Method baru untuk permintaan akses berdasarkan filter
    public function requestAccessByFilter(Request $request)
    {
        $filters = $request->except(['_token']);
        AccessRequest::create([
            'user_id' => Auth::id(),
            'nik_requested' => 'FILTERS: ' . json_encode($filters), // Simpan filter sebagai deskripsi
            'status' => 'pending',
        ]);
        return back()->with('success', 'Permintaan akses untuk data terfilter telah dikirim.');
    }
}