@extends('layouts.app')

@section('content')

<div class="wadah-sorotan">
    <div class="bagian-sorotan">
        <h1>Jelajahi Kekayaan Alam Nusantara</h1>
    </div>
</div>

<div class="wadah">
    <div class="kepala-halaman">
        <div>
            <h1>Daftar Destinasi Alam</h1>
            <p>Berikut adalah daftar destinasi alam di Jawa Barat yang telah tercatat.</p>
        </div>
        <a href="{{ route('destinasi.create') }}" class="btn btn-primary">Tambah Destinasi</a>
    </div>

    @if(session('success'))
        <div class="notif-sukses">
            {{ session('success') }}
        </div>
    @endif

    <table class="tabel-data">
        <thead>
            <tr>
                <th>#</th>
                <th>Nama Destinasi</th>
                <th>Kategori</th>
                <th>Lokasi</th>
                <th>Tanggal Dicatat</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($destinasi as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->nama }}</td>
                    <td>{{ $item->kategori }}</td>
                    <td>{{ $item->lokasi }}</td>
                    <td>{{ $item->created_at->format('d F Y') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center;">Belum ada data destinasi yang ditambahkan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection