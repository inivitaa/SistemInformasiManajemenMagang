<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Laporan;
use App\Models\MonitoringPenilaian;
use App\Models\Peserta;
use Illuminate\Support\Str;



class PesertaController extends Controller
{
    public function index()
    {
        $totalLaporan = Laporan::where('id', Auth::id())->count();
        $status = 'Tidak DIketahui';
        if(auth()->user()->status_akun == "pending"){
            $status = 'Menunggu Verifikasi';
        }elseif(auth()->user()->status_akun == "diterima"){
            $status = 'Diterima';
        }elseif(auth()->user()->status_akun == "ditolak"){
            $status = 'Ditolak';
        }else{
            $status = 'Tidak DIketahui';
        }
        return view('mahasiswa.dashboard', [
            'statusPendaftaran' => $status,
            'jumlahLaporan' =>  $totalLaporan,
            'penilaian' => 'B',
            'progressMagang' => 40
        ]);
    }

    public function profile()
    {
        return view('mahasiswa.profile');
    }

public function formPendaftaran()
{
    return view('mahasiswa.pendaftaran');
}

public function storePendaftaran(Request $request)
{
    $request->validate([
        'nama_lengkap' => 'required|string|max:100',
        'nim' => 'required|string|max:20',
        'prodi' => 'required|string|max:100',
        'nama_sekolah' => 'required|string|max:150',
        'mulai_magang' => 'required|date',
        'selesai_magang' => 'required|date|after:mulai_magang',
        'surat' => 'required|file|mimes:pdf,jpg,png|max:2048', // validasi file
        'no_hp' => 'required',
        'email' => 'required|email',
        'alamat' => 'required|string',
        'bidang_magang' => 'required|string|max:100',
        'semester' => 'required|string|max:10',
    ]);

    // === Upload file surat pengantar ===
    $pathSurat = null;
    if ($request->hasFile('surat')) {
        // Simpan ke storage/app/public/surat_pengantar
        $pathSurat = $request->file('surat')->store('surat_pengantar', 'public');
    }


    // === Simpan ke database peserta ===
    \DB::table('peserta')->insert([
        'nama_lengkap' => $request->nama_lengkap,
        'nim' => $request->nim,
        'semester' => $request->semester,
        'prodi' => $request->prodi,
        'instansi' => $request->nama_sekolah,
        'no_hp' => $request->no_hp,
        'email' => $request->email,
        'alamat' => $request->alamat,
        'surat_pengantar' => $pathSurat, // simpan path file
        'bidang_magang' => $request->bidang_magang,
        'mulai_magang' => $request->mulai_magang,
        'selesai_magang' => $request->selesai_magang,
        'status' => 'pending',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    return redirect()->route('mahasiswa.peserta.index')->with('success', 'Pendaftaran berhasil dikirim, tunggu verifikasi.');
}

public function uploadLaporan()
{
    $pesertas = Peserta::where('status', 'diterima')->get();
    return view('mahasiswa.uploadlaporan', compact('pesertas'));
}

public function storeLaporan(Request $request)
{
    try {
        $validatedData = $request->validate([
            'peserta_id'      => 'required|exists:peserta,id',
            'laporan'         => 'required|mimes:pdf,doc,docx,jpg|max:2048',
            'jenis_laporan'   => 'required',
            'minggu_ke'       => 'nullable|integer|min:1'
        ]);

        $pathLaporan = null;
        if ($request->hasFile('laporan')) {
            $pathLaporan = $request->file('laporan')->store('laporan', 'public');
        }

        // simpan database
        Laporan::create([
            'peserta_id'     => $request->peserta_id,
            'jenis_laporan'  => $request->jenis_laporan,
            'minggu_ke'      => $request->minggu_ke,
            'laporan'        => $pathLaporan,
        ]);

        return redirect()->route('mahasiswa.uploadlaporan')
            ->with('success', 'Laporan berhasil diupload!');
    } 
    catch (\Illuminate\Validation\ValidationException $e) {
        return back()
            ->withErrors($e->errors())
            ->with('error', 'Upload gagal! Periksa kembali inputan Anda.')
            ->withInput();
    } 
    catch (\Exception $e) {
        return back()
            ->with('error', 'Terjadi kesalahan saat upload file, coba lagi.')
            ->withInput();
    }
}

public function dokumen()
{
    $peserta = Peserta::whereNotNull('surat_balasan')->orWhereNotNull('surat_selesai')
                  ->get();
    return view('mahasiswa.dokumen', compact('peserta'));
}

public function cetakBalasan()
{
    // Sementara contoh generate PDF
    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('mahasiswa.dokumen_balasan', [
        'nama' => auth()->user()->name,
        'nim' => auth()->user()->nim ?? 'NIM12345',
        'jurusan' => auth()->user()->jurusan ?? 'Teknik Informatika',
    ]);

    return $pdf->download($peserta->surat_balasan);
}

public function cetakSelesai()
{
    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('mahasiswa.dokumen_selesai', [
        'nama' => auth()->user()->name,
        'nim' => auth()->user()->nim ?? 'NIM12345',
        'jurusan' => auth()->user()->jurusan ?? 'Teknik Informatika',
    ]);

   $peserta = Peserta::where('id', auth()->id())->first();
    return $pdf->download($peserta->surat_selesai);
}


public function pesertaTerdaftar()
    {
        // Ambil peserta milik mahasiswa yang sedang login
        $pesertas = Peserta::latest()->get();
        return view('mahasiswa.pesertaterdaftar', compact('pesertas'));
    }

    // Form tambah peserta baru
    public function createPeserta()
    {
        return view('mahasiswa.pesertadaftarbaru');
    }

    // Simpan peserta baru
    public function storePeserta(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email',
            'no_hp' => 'required',
            'alamat' => 'required',
            'instansi' => 'required',   // ✅ Tambah validasi instansi
            'jurusan' => 'required',
        ]);

        Peserta::create([
            'id' => Auth::id(),
            'nama' => $request->nama,
            'email' => $request->email,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
            'instansi' => $request->instansi,  // ✅ Simpan instansi
            'jurusan' => $request->jurusan,
            'status' => 'Menunggu'
        ]);

        return redirect()->route('mahasiswa.peserta.index')->with('success', 'Peserta berhasil ditambahkan!');

    }

     public function edit($id)
    {
        $peserta = Peserta::findOrFail($id);
        return view('mahasiswa.pesertaedit', compact('peserta'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:100',
            'email' => 'required|email',
            'no_hp' => 'required',
            'alamat' => 'required',
            'instansi' => 'required',
            'prodi' => 'required',
            'bidang_magang' => 'required',
        ]);

        $peserta = Peserta::findOrFail($id);
        $peserta->update([
            'nama_lengkap' => $request->nama_lengkap,
            'email' => $request->email,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
            'instansi' => $request->instansi,
            'prodi' => $request->prodi,
            'bidang_magang' => $request->bidang_magang,
        ]);

        return redirect()->route('mahasiswa.peserta.index')->with('success', 'Data peserta berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $peserta = Peserta::findOrFail($id);
        $peserta->delete();

        return redirect()->route('mahasiswa.peserta.index')
                         ->with('success', 'Peserta berhasil dihapus.');
    }


    public function beranda()
    {
        return view('mahasiswa.beranda');
    }

}


