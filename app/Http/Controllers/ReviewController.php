<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $filterRating = $request->input('rating');

        $query = Review::with(['user', 'transaksi.details.barang'])->latest();
        if ($filterRating) {
            $query->where('rating', $filterRating);
        }

        $reviews = $query->get();
        $totalReview = Review::count();
        $rataRataRating = $totalReview > 0 ? round(Review::avg('rating'), 1) : 0;
        $bintang5 = Review::where('rating', 5)->count();

        return view('manager.reviews', compact(
            'reviews',
            'totalReview',
            'rataRataRating',
            'bintang5',
            'filterRating'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'transaksi_id' => 'nullable|exists:transaksis,id', // sesuaikan nama tabel jika 'transaksi'
            'rating'       => 'required|integer|min:1|max:5',
            'komentar'     => 'nullable|string|max:500',
        ]);

        // Ambil transaksi terakhir milik user jika transaksi_id tidak dikirim
        $transaksiId = $request->transaksi_id;
        if (!$transaksiId) {
            $lastOrder = Transaksi::where('id_pelanggan', Auth::id())->latest()->first();
            $transaksiId = $lastOrder?->id;
        }

        Review::create([
            'user_id'      => Auth::id(),
            'transaksi_id' => $transaksiId,
            'rating'       => $request->rating,
            'komentar'     => $request->komentar,
        ]);

        return back()->with('success', 'Terima kasih! Ulasan Anda berhasil dikirim.');
    }

    public function destroy($id)
    {
        $review = Review::findOrFail($id);
        $review->delete();

        return back()->with('success', 'Ulasan pelanggan berhasil dihapus.');
    }
}