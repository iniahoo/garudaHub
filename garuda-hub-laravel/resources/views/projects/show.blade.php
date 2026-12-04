@extends('layouts.app')

@section('title', 'Detail Proyek - Garuda-Hub')

@section('content')

    <h2>Detail Proyek</h2>

    <p><strong>Judul Proyek:</strong> {{ $project->judul }}</p>

    <p><strong>Klien:</strong> {{ $project->client->nama }}</p>

    {{-- NIM: 252410102095 - Output deskripsi menggunakan Blade escaping untuk mencegah XSS --}}
    <p><strong>Deskripsi:</strong></p>
    <p>{{ $project->deskripsi }}</p>

    <p><strong>Kategori:</strong> {{ $project->kategori }}</p>

    <p><strong>Budget Minimum:</strong>
        Rp{{ number_format($project->budget_min) }}
    </p>

    <p><strong>Budget Maksimum:</strong>
        Rp{{ number_format($project->budget_max) }}
    </p>

    <p><strong>Batas Lelang:</strong>
        {{ $project->batas_lelang->format('d-m-Y') }}
    </p>

    <p><strong>Status:</strong> {{ ucfirst($project->status) }}</p>

    <hr>

    <h3>Daftar Penawaran</h3>

    @forelse ($project->bids as $bid)
        <div style="border: 1px solid #ddd; padding: 15px; margin-bottom: 10px;">
            <p><strong>Developer:</strong> {{ $bid->developer->nama }}</p>
            <p><strong>Harga Penawaran:</strong>
                Rp{{ number_format($bid->harga) }}
            </p>
            <p><strong>Durasi:</strong> {{ $bid->durasi }} hari</p>
            <p><strong>Proposal:</strong> {{ $bid->proposal }}</p>

            @if ($bid->is_winner)
                <strong style="color: green;">Penawaran Terpilih</strong>
            @endif
        </div>
    @empty
        <p>Belum ada penawaran untuk proyek ini.</p>
    @endforelse

    <br>

    <a href="{{ route('projects.index') }}" class="btn">
        Kembali ke Daftar Proyek
    </a>

@endsection