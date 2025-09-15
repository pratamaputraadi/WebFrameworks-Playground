@extends('layouts.app')

@section('content')
    <h1>Tambah Destinasi Alam Baru</h1>
    <p>Lengkapi formulir di bawah ini untuk menambahkan destinasi alam baru, khususnya di sekitar Cikampek atau Jawa Barat.</p>
    <hr>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('destinasi.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="nama" class="form-label">Nama Destinasi</label>
                    <input type="text" class="form-control" id="nama" name="nama" placeholder="Contoh: Curug Cigentis, Gunung Sanggabuana" required>
                </div>
                <div class="mb-3">
                    <label for="kategori" class="form-label">Kategori Destinasi</label>
                    <input type="text" class="form-control" id="kategori" name="kategori" placeholder="Contoh: Air Terjun, Gunung, Hutan Lindung" required>
                </div>
                <div class="mb-3">
                    <label for="lokasi" class="form-label">Lokasi</label>
                    <input type="text" class="form-control" id="lokasi" name="lokasi" placeholder="Contoh: Mekarbuana, Tegalwaru, Karawang" required>
                </div>
                <button type="submit" class="btn btn-success">Simpan Data</button>
                <a href="{{ route('destinasi.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
@endsection