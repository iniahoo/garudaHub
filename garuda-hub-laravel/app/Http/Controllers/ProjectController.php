<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    // Menampilkan seluruh proyek
    public function index()
    {
        $projects = Project::with('client')
            ->latest()
            ->paginate(10);

        return view('projects.index', compact('projects'));
    }

    // Menampilkan form tambah proyek
    public function create()
    {
    $clients = \App\Models\User::where('role', 'klien')->get();

    return view('projects.create', compact('clients'));
    }

    // Menyimpan proyek baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_id' => 'required|exists:users,id',
            'judul' => 'required|string|max:200',
            'deskripsi' => 'required|string',
            'kategori' => 'required|string|max:50',
            'budget_min' => 'required|integer|min:0',
            'budget_max' => 'required|integer|gte:budget_min',
            'batas_lelang' => 'required|date',
            'status' => 'required|in:terbuka,ditutup',
        ]);

        Project::create($validated);

        return redirect()
            ->route('projects.index')
            ->with('success', 'Proyek berhasil ditambahkan.');
    }

    // Menampilkan detail proyek
    public function show(Project $project)
    {
    $project->load(['client', 'bids.developer', 'bids.rating']);

    return view('projects.show', compact('project'));
    }

    // Menampilkan form edit proyek
    public function edit(Project $project)
    {
        return view('projects.edit', compact('project'));
    }

    // Memperbarui proyek
    public function update(Request $request, Project $project)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:200',
            'deskripsi' => 'required|string',
            'kategori' => 'required|string|max:50',
            'budget_min' => 'required|integer|min:0',
            'budget_max' => 'required|integer|gte:budget_min',
            'batas_lelang' => 'required|date',
            'status' => 'required|in:terbuka,ditutup',
        ]);

        $project->update($validated);

        return redirect()
            ->route('projects.index')
            ->with('success', 'Proyek berhasil diperbarui.');
    }

    // Menghapus proyek
    public function destroy(Project $project)
    {
        $project->delete();

        return redirect()
            ->route('projects.index')
            ->with('success', 'Proyek berhasil dihapus.');
    }
}