@extends('layouts.app')

@section('title', 'Daftar Penawaran - Garuda-Hub')

@section('content')

    <h2>Daftar Penawaran</h2>

    <p>Berikut adalah daftar penawaran yang diajukan oleh developer.</p>

    <a href="{{ route('bids.create') }}" class="btn">
        + Tambah Penawaran
    </a>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Proyek</th>
                <th>Developer</th>
                <th>Harga</th>
                <th>Durasi</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($bids as $bid)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $bid->project->judul }}</td>
                    <td>{{ $bid->developer->nama }}</td>
                    <td>Rp{{ number_format($bid->harga) }}</td>
                    <td>{{ $bid->durasi }} hari</td>
                    <td>
                        {{ $bid->is_winner ? 'Terpilih' : 'Belum Terpilih' }}
                    </td>
                    <td>
                        <a href="{{ route('bids.show', $bid->id) }}">Detail</a>
                        |
                        <a href="{{ route('bids.edit', $bid->id) }}">Edit</a>

                        <form action="{{ route('bids.destroy', $bid->id) }}"
                              method="POST"
                              style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    onclick="return confirm('Yakin ingin menghapus penawaran ini?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align:center;">
                        Belum ada penawaran.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 20px;">
        {{ $bids->links() }}
    </div>

@endsection