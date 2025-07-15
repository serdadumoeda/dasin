<?php

namespace App\Http\Controllers;

use App\Models\DataInduk;
use App\Models\AccessRequest;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Auth;

class DataIndukController extends Controller
{
    public function index()
    {
        // Untuk dropdown provinsi & filter default
        $filterOptions = [
            'provinsi_ktp' => DataInduk::select('provinsi_ktp')->whereNotNull('provinsi_ktp')->distinct()->orderBy('provinsi_ktp')->pluck('provinsi_ktp'),
            'bekerja' => ['t' => 'Ya', 'f' => 'Tidak', 'null' => 'N/A'],
            'memiliki_sertifikasi_profesi' => ['t' => 'Ya', 'f' => 'Tidak', 'null' => 'N/A'],
            'pernah_ikut_pbk' => ['t' => 'Ya', 'f' => 'Tidak', 'null' => 'N/A'],
            'memiliki_usaha' => ['t' => 'Ya', 'f' => 'Tidak', 'null' => 'N/A'],
        ];
        return view('data.index', compact('filterOptions'));
    }

    public function ajax(Request $request)
    {
        $user = Auth::user();
        $query = DataInduk::query();

        // Filtering
        if ($request->filled('provinsi_ktp')) $query->where('provinsi_ktp', $request->provinsi_ktp);
        if ($request->filled('kabupaten_kota_ktp')) $query->where('kabupaten_kota_ktp', $request->kabupaten_kota_ktp);
        if ($request->filled('bekerja')) $request->bekerja === 'null' ? $query->whereNull('bekerja') : $query->where('bekerja', $request->bekerja);
        if ($request->filled('memiliki_sertifikasi_profesi')) $request->memiliki_sertifikasi_profesi === 'null' ? $query->whereNull('memiliki_sertifikasi_profesi') : $query->where('memiliki_sertifikasi_profesi', $request->memiliki_sertifikasi_profesi);
        if ($request->filled('pernah_ikut_pbk')) $request->pernah_ikut_pbk === 'null' ? $query->whereNull('pernah_ikut_pbk') : $query->where('pernah_ikut_pbk', $request->pernah_ikut_pbk);
        if ($request->filled('memiliki_usaha')) $request->memiliki_usaha === 'null' ? $query->whereNull('memiliki_usaha') : $query->where('memiliki_usaha', $request->memiliki_usaha);

        // Masking
        $hasTemporaryAccess = AccessRequest::where('user_id', $user->id)
            ->where('status', 'approved')
            ->where('expires_at', '>', now())
            ->exists();
        $unmaskNik = $user->can('view unmasked data') || $hasTemporaryAccess;

        return DataTables::of($query)
            ->addColumn('nik', fn($row) => $unmaskNik ? $row->nik : $row->masked_nik)
            ->addColumn('nama', fn($row) => $unmaskNik ? $row->nama : $row->masked_nama)
            ->addColumn('action', fn($row) => '<a href="#">Detail</a>')
            ->rawColumns(['action'])
            ->toJson();
    }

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
}
