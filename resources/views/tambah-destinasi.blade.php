@extends('layouts.app')

@section('content')
<div class="wadah">
    <h1>Catat Temuan Flora & Fauna</h1>
    <p class="lead">Catat temuan flora atau fauna baru yang Anda jumpai di sekitar Cikampek.</p>

    <form action="{{ route('temuan.store') }}" method="POST" class="formulir-temuan">
        @csrf
        <div class="grup-input">
            <label for="nama">Nama Temuan</label>
            <input type="text" id="nama" name="nama" placeholder="Contoh: Bunga Anggrek, Burung Kutilang" required>
        </div>
        <div class="grup-input">
            <label for="jenis">Jenis Temuan</label>
            <select id="jenis" name="jenis" required>
                <option value="" disabled selected>-- Pilih Jenis --</option>
                <option value="Flora">Flora (Tumbuhan)</option>
                <option value="Fauna">Fauna (Hewan)</option>
            </select>
        </div>
        <div class="grup-input">
            <label for="lokasi">Lokasi Penemuan</label>
            <input type="text" id="lokasi" name="lokasi" placeholder="Contoh: Hutan Kota Cikampek" required>
        </div>
        <div class="grup-input">
            <button type="submit" class="tombol-aksi">Catat Temuan</button>
        </div>
    </form>
</div>
@endsection