@extends('layouts.app')

@section('title', 'Edit Penawaran - Garuda-Hub')

@section('content')

    <h2>Edit Penawaran</h2>

    <p>Ubah informasi penawaran melalui formulir berikut.</p>

    <form action="{{ route('bids.update', $bid->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Proyek</label>
        <select name="project_id" disabled>
            <option value="{{ $bid->project_id }}">
                {{ $bid->project->judul }}
            </option>
        </select>

        <label>Developer</label>
        <select name="developer_id" disabled>
            <option value="{{ $bid->developer_id }}">
                {{ $bid->developer->nama }}
            </option>
        </select>

        <label>Harga Penawaran (Rp)</label>
        <input type="number" name="harga" min="1"
               value="{{ old('harga', $bid->harga) }}" required>
        @error('harga')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Durasi Pengerjaan (Hari)</label>
        <input type="number" name="durasi" min="1"
               value="{{ old('durasi', $bid->durasi) }}" required>
        @error('durasi')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Proposal</label>
        <textarea name="proposal" rows="5" required>{{ old('proposal', $bid->proposal) }}</textarea>
        @error('proposal')
            <div class="error">{{ $message }}</div>
        @enderror

        <br><br>

        <button type="submit" class="btn">Simpan Perubahan</button>

        <a href="{{ route('bids.index') }}">Batal</a>
    </form>

@endsection