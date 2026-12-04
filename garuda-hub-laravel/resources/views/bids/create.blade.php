@extends('layouts.app')

@section('title', 'Tambah Penawaran - Garuda-Hub')

@section('content')

    <h2>Tambah Penawaran</h2>

    <p>Isi formulir berikut untuk mengajukan penawaran proyek.</p>

    <form action="{{ route('bids.store') }}" method="POST">
        @csrf

        <label>Pilih Proyek</label>
        <select name="project_id" required>
            <option value="">-- Pilih Proyek --</option>
            @foreach ($projects as $project)
                <option value="{{ $project->id }}"
                    {{ old('project_id') == $project->id ? 'selected' : '' }}>
                    {{ $project->judul }}
                </option>
            @endforeach
        </select>
        @error('project_id')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Pilih Developer</label>
        <select name="developer_id" required>
            <option value="">-- Pilih Developer --</option>
            @foreach ($developers as $developer)
                <option value="{{ $developer->id }}"
                    {{ old('developer_id') == $developer->id ? 'selected' : '' }}>
                    {{ $developer->nama }}
                </option>
            @endforeach
        </select>
        @error('developer_id')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Harga Penawaran (Rp)</label>
        <input type="number" name="harga" min="1"
               value="{{ old('harga') }}" required>
        @error('harga')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Durasi Pengerjaan (Hari)</label>
        <input type="number" name="durasi" min="1"
               value="{{ old('durasi') }}" required>
        @error('durasi')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Proposal</label>
        <textarea name="proposal" rows="5" required>{{ old('proposal') }}</textarea>
        @error('proposal')
            <div class="error">{{ $message }}</div>
        @enderror

        <br><br>

        <button type="submit" class="btn">Kirim Penawaran</button>
        <a href="{{ route('bids.index') }}">Kembali</a>
    </form>

@endsection