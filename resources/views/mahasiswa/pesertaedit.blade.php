@extends('layouts.mahasiswa')

@section('content')
<div class="container">
    <h3>Edit Data Peserta</h3>

    <!-- Form mengarah ke route update -->
    <form action="{{ route('mahasiswa.peserta.update', $peserta->id) }}" method="POST">
         @if ($errors->any())
            <p class="text-danger">{{ $errors->first() }}.</p>
        @endif

        @csrf
        @method('PUT') <!-- wajib untuk update -->

        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $peserta->nama_lengkap) }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email', $peserta->email) }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>No HP</label>
            <input type="text" name="no_hp" value="{{ old('no_hp', $peserta->no_hp) }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Alamat</label>
            <input type="text" name="alamat" value="{{ old('alamat', $peserta->alamat) }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Prodi</label>
            <input type="text" name="prodi" value="{{ old('prodi', $peserta->prodi) }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Bidang Magang</label>
            <select name="bidang_magang" class="form-control bidang-select" required>
                <option value="" disabled {{ (old('bidang_magang') ?? $peserta->bidang_magang) == '' ? 'selected' : '' }}>
                    Pilih Bidang
                </option>

                @php
                    $bidang = [
                        'Teknologi Informasi',
                        'Administrasi',
                        'Keuangan',
                        'Komunikasi',
                        'Humas',
                        'Kearsipan',
                        'Pelayanan Publik'
                    ];

                    $selected = old('bidang_magang') ?? $peserta->bidang_magang;
                @endphp

                @foreach($bidang as $b)
                    <option value="{{ $b }}" {{ $selected == $b ? 'selected' : '' }}>{{ $b }}</option>
                @endforeach
            </select>
        </div>


        <div class="mb-3">
            <label>Instansi</label>
            <input type="text" name="instansi" value="{{ old('instansi', $peserta->instansi) }}" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-success">Simpan Perubahan</button>
        <a href="{{ route('mahasiswa.peserta.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection