<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Events\AbsenHadir; // Pastikan event ini ada untuk real-time guru
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Carbon;

class AbsensiController extends Controller
{
    /**
     * Tampilan kamera untuk siswa dengan riwayat hari ini.
     */
    public function index()
    {
        $riwayat = Absensi::where('user_id', Auth::id())
                    ->whereDate('tanggal', Carbon::today())
                    ->latest()
                    ->get();

        return view('siswa.absen', compact('riwayat'));
    }

    /**
     * Proses simpan foto absen.
     */
    public function store(Request $request)
    {
        // 1. Validasi input
        $request->validate([
            'image' => 'required'
        ]);

        try {
            $img = $request->image;
            
            // 2. Olah Data Gambar (Base64) - Tambahkan pengecekan format
            if (!str_contains($img, ';base64,')) {
                return redirect()->back()->with('error', 'Format gambar tidak valid.');
            }

            $image_parts = explode(";base64,", $img);
            $image_base64 = base64_decode($image_parts[1]);

            // 3. Buat Nama File Unik (NIS_Timestamp.png)
            $nis = Auth::user()->nis ?? 'user_' . Auth::id();
            $fileName = $nis . '_' . time() . '.png';

            // 4. Simpan ke Storage (Gunakan disk 'public' agar otomatis masuk ke public/storage)
            Storage::disk('public')->put('absensi/' . $fileName, $image_base64);

            // 5. Simpan Data ke Database
            $now = Carbon::now();
            $absen = Absensi::create([
                'user_id'    => Auth::id(),
                'tanggal'    => $now->toDateString(),
                'jam_masuk'  => $now->toTimeString(),
                'foto_absen' => $fileName,
                // Status terlambat jika lewat jam 07:15
                'status'     => $now->format('H:i') > '07:15' ? 'terlambat' : 'hadir',
            ]);

            // 6. Trigger Event untuk Dashboard Guru (Real-time)
            // Pastikan Anda sudah membuat event: php artisan make:event AbsenHadir
            broadcast(new AbsenHadir($absen))->toOthers();

            return redirect()->back()->with('success', 'Absensi berhasil dikirim!');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menyimpan absensi: ' . $e->getMessage());
        }
    }

    /**
     * Method tambahan untuk Monitoring Guru.
     */
    public function monitoring()
    {
        $data_absen = Absensi::with('user')
            ->whereDate('tanggal', Carbon::today())
            ->latest()
            ->get();

        return view('guru.dashboard', compact('data_absen'));
    }
}