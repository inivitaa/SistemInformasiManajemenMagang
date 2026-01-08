<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Peserta;

class PendaftaranMagangController extends Controller
{
    // Menampilkan semua data pendaftar magang
    public function index()
    {
        $pendaftar = Peserta::latest()->get();
        return view('admin.pendaftaran', compact('pendaftar'));
    }

     public function edit(Request $request, $id)
     {
        $pendaftar = Peserta::findOrFail($id);
        return view('admin.manajemen_pendaftar', compact('pendaftar'));
     }

   public function update(Request $request, $id)
    {
        $request->validate([
            'surat_balasan' => 'nullable|file|mimes:pdf,jpg,png|max:2048',
            'surat_selesai' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:2048',
        ]);

        $peserta = Peserta::findOrFail($id);

        $dataUpdate = [
            'status' => 'diterima',
        ];

        if ($request->hasFile('surat_balasan')) {
            $file = $request->file('surat_balasan');
            $filename = time().'_'.$file->getClientOriginalName();
            $file->storeAs('public/surat_balasan', $filename);

            if ($peserta->surat_balasan && \Storage::exists('public/surat_balasan/'.$peserta->surat_balasan)) {
                \Storage::delete('public/surat_balasan/'.$peserta->surat_balasan);
            }

            $dataUpdate['surat_balasan'] = $filename;
        }

        if ($request->hasFile('surat_selesai')) {
            $file = $request->file('surat_selesai');
            $filename = time().'_'.$file->getClientOriginalName();
            $file->storeAs('public/surat_selesai', $filename);

            if ($peserta->surat_selesai && \Storage::exists('public/surat_selesai/'.$peserta->surat_selesai)) {
                \Storage::delete('public/surat_selesai/'.$peserta->surat_selesai);
            }

            $dataUpdate['surat_selesai'] = $filename;
            $dataUpdate['status'] = 'selesai';
        }

        $peserta->update($dataUpdate);

        return redirect()->back()->with('success', 'Data peserta berhasil diperbarui.');
    }


    // Memproses aksi terima/tolak pendaftaran
    public function proses(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:diterima,ditolak',
        ]);


        $pendaftar = Peserta::findOrFail($id);
        $pendaftar->status = $request->status;
        $pendaftar->save();

        // Jika pendaftaran diterima, buat data peserta
        if ($request->status === 'diterima') {
            Peserta::create([
                'id' => $pendaftar->id, // ambil dari pendaftar
                'nama' => $pendaftar->nama_lengkap,
                'email' => $pendaftar->email,
                'no_hp' => $pendaftar->no_hp,
                'alamat' => $pendaftar->alamat,
                'jurusan' => $pendaftar->prodi,
                'instansi' => $pendaftar->instansi,
                'bidang_magang' => $pendaftar->bidang_magang,
                'status' => 'diterima',
                'surat_balasan' => null,
                'surat_selesai' => null,
            ]);
            return redirect()->back()->with('success', 'Status pendaftaran berhasil diperbarui.');
        } else {
            $pendaftar = Peserta::latest()->get();
            return view('admin.pendaftaran', compact('pendaftar'))->with('danger', 'Status pendaftaran ditolak.');
        }
    }
}
