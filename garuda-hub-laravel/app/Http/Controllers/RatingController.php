<?php
namespace App\Http\Controllers;
use App\Models\Bid;
use App\Models\Rating;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class RatingController extends Controller
{
    // Menyimpan rating dari klien
    public function store(Request $request, Bid $bid)
    {
        $request->validate([
            // Memastikan nilai rating berada dalam rentang 1 sampai 5.
            'rating' => 'required|integer|min:1|max:5',
            'komentar' => 'nullable|string|max:1000',
        ]);
        // Memastikan hanya pemilik proyek yang dapat memberi rating
        if ($bid->project->client_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses untuk memberi rating.');
        }
        // Rating hanya diberikan kepada developer pemenang
        if (!$bid->is_winner) {
            return back()->withErrors([
                'rating' => 'Rating hanya dapat diberikan kepada developer terpilih.',
            ]);
        }
        Rating::updateOrCreate(
            ['bid_id' => $bid->id],
            [
                'client_id' => Auth::id(),
                'rating' => $request->rating,
                'komentar' => $request->komentar,
            ]
        );
        return back()->with('success', 'Rating berhasil disimpan.');
    }
}