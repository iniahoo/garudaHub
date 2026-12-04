@extends('layouts.app')

@section('title', 'Tambah Proyek - Garuda-Hub')

@section('content')

    <h2>Tambah Proyek Baru</h2>

    <p>Isi formulir berikut untuk menambahkan proyek.</p>

    <form action="{{ route('projects.store') }}" method="POST">
        @csrf

        <label>Klien</label>
        <select name="client_id" required>
            <option value="">-- Pilih Klien --</option>
            @foreach ($clients as $client)
                <option value="{{ $client->id }}"
                    {{ old('client_id') == $client->id ? 'selected' : '' }}>
                    {{ $client->nama }}
                </option>
            @endforeach
        </select>
        @error('client_id')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Judul Proyek</label>
        <input type="text" name="judul" value="{{ old('judul') }}" required>
        @error('judul')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Deskripsi</label>
        <textarea name="deskripsi" rows="4" required>{{ old('deskripsi') }}</textarea>
        @error('deskripsi')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Kategori</label>
        <input type="text" name="kategori" value="{{ old('kategori') }}" required>
        @error('kategori')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Budget Minimum (Rp)</label>
        <input type="number" name="budget_min" min="0"
               value="{{ old('budget_min', 0) }}" required>
        @error('budget_min')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Budget Maksimum (Rp)</label>
        <input type="number" name="budget_max" min="0"
               value="{{ old('budget_max', 0) }}" required>
        @error('budget_max')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Batas Lelang</label>
        <input type="date" name="batas_lelang"
               value="{{ old('batas_lelang') }}" required>
        @error('batas_lelang')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Status</label>
        <select name="status" required>
            <option value="terbuka">Terbuka</option>
            <option value="ditutup">Ditutup</option>
        </select>

        <br><br>

        <button type="submit" class="btn">Simpan Proyek</button>
        <a href="{{ route('projects.index') }}">Kembali</a>
    </form>

@endsection