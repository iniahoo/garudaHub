@extends('layouts.app')

@section('title', 'Daftar Proyek - Garuda-Hub')

@section('content')

    <h2>Daftar Proyek</h2>

    <p>Berikut adalah daftar proyek yang tersedia di Garuda-Hub.</p>

    <a href="{{ route('projects.create') }}" class="btn">
        + Tambah Proyek
    </a>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Judul Proyek</th>
                <th>Klien</th>
                <th>Kategori</th>
                <th>Budget</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($projects as $project)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $project->judul }}</td>
                    <td>{{ $project->client->nama }}</td>
                    <td>{{ $project->kategori }}</td>
                    <td>
                        Rp{{ number_format($project->budget_min) }}
                        - Rp{{ number_format($project->budget_max) }}
                    </td>
                    <td>{{ ucfirst($project->status) }}</td>
                    <td>
                        <a href="{{ route('projects.show', $project->id) }}">Detail</a>
                        |
                        <a href="{{ route('projects.edit', $project->id) }}">Edit</a>

                        <form action="{{ route('projects.destroy', $project->id) }}"
                              method="POST"
                              style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    onclick="return confirm('Yakin ingin menghapus proyek ini?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align:center;">
                        Belum ada data proyek.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 20px;">
        {{ $projects->links() }}
    </div>

@endsection