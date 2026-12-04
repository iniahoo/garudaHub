@extends('layouts.app')

@section('title', 'Detail Penawaran - Garuda-Hub')

@section('content')

    <h2>Detail Penawaran</h2>

    <p><strong>Proyek:</strong> {{ $bid->project->judul }}</p>

    <p><strong>Developer:</strong> {{ $bid->developer->nama }}</p>

    <p><strong>Harga Penawaran:</strong>
        Rp{{ number_format($bid->harga) }}
    </p>

    <p><strong>Durasi Pengerjaan:</strong>
        {{ $bid->durasi }} hari
    </p>

    <p><strong>Proposal:</strong></p>
    <p>{{ $bid->proposal }}</p>

    <p><strong>Status:</strong>
        {{ $bid->is_winner ? 'Terpilih' : 'Belum Terpilih' }}
    </p>

    <br>

    <a href="{{ route('bids.index') }}" class="btn">
        Kembali ke Daftar Penawaran
    </a>

@endsection