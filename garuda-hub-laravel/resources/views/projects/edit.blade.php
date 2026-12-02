@extends('layouts.app')

@section('title', 'Edit Proyek - Garuda-Hub')

@section('content')

    <h2>Edit Proyek</h2>

    <p>Ubah informasi proyek melalui formulir berikut.</p>

    <form action="{{ route('projects.update', $project->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Judul Proyek</label>
        <input type="text" name="judul"
               value="{{ old('judul', $project->judul) }}" required>
        @error('judul')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Deskripsi</label>
        <textarea name="deskripsi" rows="4" required>{{ old('deskripsi', $project->deskripsi) }}</textarea>
        @error('deskripsi')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Kategori</label>
        <input type="text" name="kategori"
               value="{{ old('kategori', $project->kategori) }}" required>
        @error('kategori')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Budget Minimum (Rp)</label>
        <input type="number" name="budget_min" min="0"
               value="{{ old('budget_min', $project->budget_min) }}" required>
        @error('budget_min')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Budget Maksimum (Rp)</label>
        <input type="number" name="budget_max" min="0"
               value="{{ old('budget_max', $project->budget_max) }}" required>
        @error('budget_max')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Batas Lelang</label>
        <input type="date" name="batas_lelang"
               value="{{ old('batas_lelang', $project->batas_lelang->format('Y-m-d')) }}" required>
        @error('batas_lelang')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Status</label>
        <select name="status" required>
            <option value="terbuka"
                {{ old('status', $project->status) == 'terbuka' ? 'selected' : '' }}>
                Terbuka
            </option>
            <option value="ditutup"
                {{ old('status', $project->status) == 'ditutup' ? 'selected' : '' }}>
                Ditutup
            </option>
        </select>

        <br><br>

        <button type="submit" class="btn">Simpan Perubahan</button>

        <a href="{{ route('projects.index') }}">Batal</a>
    </form>

@endsection