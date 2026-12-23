<?php

namespace App\Http\Controllers\Keuangan;

use App\Http\Controllers\Controller;
use App\Models\TagihanMahasiswa;
use Illuminate\Support\Facades\Storage;

class BuktiPembayaranController extends Controller
{
    public function show(int $tagihan)
    {
        $data = TagihanMahasiswa::with('mahasiswa')->findOrFail($tagihan);
        $user = auth()->user();
        $bolehMelihat = in_array($user->peran, ['admin', 'keuangan'], true)
            || $data->mahasiswa?->user_id === $user->id;

        abort_unless($bolehMelihat, 403, 'Anda tidak memiliki akses melihat bukti pembayaran ini.');

        if (!$data->bukti_pembayaran || !Storage::disk('public')->exists($data->bukti_pembayaran)) {
            abort(404, 'Bukti pembayaran tidak ditemukan.');
        }

        return response()->file(Storage::disk('public')->path($data->bukti_pembayaran));
    }
}
