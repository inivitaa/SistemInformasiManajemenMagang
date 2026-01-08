@extends('layouts.mahasiswa')

@section('content')
<div class="container">
    <h4>Upload Laporan</h4>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('mahasiswa.storelaporan') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-group mb-3">
            <label for="peserta">Peserta</label>
            <select name="peserta_id" class="form-control" required>
               @if ($pesertas->count() > 0)
                    @foreach($pesertas as $peserta)
                        <option value="{{ $peserta->id }}">{{ $peserta->nama_lengkap }}</option>
                    @endforeach
                @else
                    <option value="">Data tidak tersedia</option>
               @endif
            </select>
        </div>
        <div class="form-group mb-3">
            <label for="jenis_laporan">Jenis Laporan</label>
            <select name="jenis_laporan" class="form-control" required>
                <option value="mingguan">Laporan Mingguan</option>
                <option value="akhir">Laporan Akhir</option>
            </select>
        </div>

        <div class="form-group mb-3">
            <label for="laporan">Pilih File (PDF/DOC)</label>
            <input type="file" name="laporan" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">Upload</button>
    </form>
</div>
@endsection
