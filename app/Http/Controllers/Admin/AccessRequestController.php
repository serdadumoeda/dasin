<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AccessRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AccessRequestController extends Controller
{
    /**
     * Menampilkan daftar permintaan yang masuk untuk Operator.
     */
    public function index()
    {
        $requests = AccessRequest::with('user') // Ambil juga data user yang me-request
            ->where('status', 'pending')
            ->latest()
            ->paginate(20);

        return view('admin.requests.index', ['requests' => $requests]);
    }

    /**
     * Menyimpan permintaan baru dari pengguna Mikro.
     */
    public function store(Request $request)
    {
        $request->validate(['nik_requested' => 'required|string']);

        // Cek jika sudah ada request pending untuk NIK ini dari user ini
        $existingRequest = AccessRequest::where('user_id', Auth::id())
            ->where('nik_requested', $request->nik_requested)
            ->where('status', 'pending')
            ->exists();

        if ($existingRequest) {
            return back()->with('warning', 'Anda sudah memiliki permintaan yang sedang diproses untuk NIK ini.');
        }

        AccessRequest::create([
            'user_id' => Auth::id(),
            'nik_requested' => $request->nik_requested,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Permintaan Anda telah dikirim dan sedang menunggu persetujuan.');
    }

    /**
     * Menyetujui sebuah permintaan.
     */
    public function approve(AccessRequest $accessRequest)
    {
        $accessRequest->update([
            'status' => 'approved',
            'processed_by' => Auth::id(),
            // Akses akan kedaluwarsa dalam 8 jam setelah disetujui
            'expires_at' => now()->addHours(8),
        ]);

        return back()->with('success', 'Permintaan berhasil disetujui.');
    }

    /**
     * Menolak sebuah permintaan.
     */
    public function reject(AccessRequest $accessRequest)
    {
        $accessRequest->update([
            'status' => 'rejected',
            'processed_by' => Auth::id(),
        ]);

        return back()->with('warning', 'Permintaan telah ditolak.');
    }
}