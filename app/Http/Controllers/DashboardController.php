<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Member;
use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // 1. Keamanan Akses
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect()->route('login');
        }

        // 2. Statistik Dasar (Tetap menghitung yang pending untuk angka di box)
        $totalBuku = Book::count();
        $totalAnggota = Member::count();
        $peminjamanPending = Loan::where('status', 'pending')->count();

        /**
         * 3. Logika Aktivitas Terbaru (Tabel)
         * PERBAIKAN: Menggunakan whereIn agar status 'pending' dan 'ditolak' hilang.
         * Hanya menampilkan yang sudah sah: 'disetujui' dan 'dikembalikan'.
         */
        $query = Loan::with(['book', 'member.user'])
                    ->whereIn('status', ['disetujui', 'dikembalikan']); 

        // Logika Pencarian
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            
            $query->where(function($q) use ($search) {
                $q->whereHas('member', function($m) use ($search) {
                    $m->where('nama', 'like', "%{$search}%");
                })
                ->orWhereHas('book', function($b) use ($search) {
                    $b->where('judul', 'like', "%{$search}%");
                });
            });
        }

        // Ambil data terbaru secara keseluruhan tanpa limit
        $aktivitasTerbaru = $query->latest()->get();

        return view('Admin.dashboard', compact(
            'totalBuku',
            'totalAnggota',
            'peminjamanPending',
            'aktivitasTerbaru'
        ));
    }

    /**
     * Menyetujui Peminjaman
     */
    public function approve($id)
    {
        $loan = Loan::findOrFail($id);
        
        if ($loan->book->stok <= 0) {
            return back()->with('error', 'Stok buku ini sudah habis!');
        }

        $loan->update([
            'status' => 'disetujui',
            'tanggal_pinjam' => now()
        ]);

        $loan->book->decrement('stok');

        return back()->with('success', 'Peminjaman berhasil disetujui!');
    }

    /**
     * Menolak Peminjaman
     */
    public function reject($id)
    {
        $loan = Loan::findOrFail($id);
        
        $loan->update([
            'status' => 'ditolak'
        ]);

        return back()->with('error', 'Peminjaman telah ditolak!');
    }

    /**
     * Halaman List Persetujuan (Tempat Admin kerja Approve/Reject)
     */
    public function loanRequests()
    {
        $loans = Loan::with(['member.user', 'book'])
            ->whereIn('status', ['pending', 'disetujui'])
            ->latest()
            ->get();

        return view('Admin.loans.index', compact('loans'));
    }
}