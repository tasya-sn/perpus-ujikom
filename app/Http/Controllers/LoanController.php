<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Book;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoanController extends Controller
{
    /**
     * SISWA: Menampilkan aktivitas peminjaman.
     * Isinya LENGKAP: Pending, Disetujui, dan Dikembalikan.
     */
    public function history()
    {
        $user = Auth::user();
        $member = Member::where('user_id', $user->id)->first();
        $availableBooks = Book::where('stok', '>', 0)->get();

        if (!$member) {
            return "Akun lo belum terdaftar sebagai Member di tabel members, makanya kosong!";
        }

        // Ambil SEMUA tanpa limit
        $myLoans = Loan::with('book')
            ->where('member_id', $member->id)
            ->whereIn('status', ['pending', 'disetujui', 'dikembalikan', 'ditolak']) 
            ->latest()
            ->get();

        // UNTUK DEBUG: Hapus tanda // di bawah ini buat cek datanya ada atau nggak di database
        // dd($myLoans); 

        return view('student.loans', compact('myLoans', 'availableBooks'));
    }

    public function index(Request $request)
    {
        $search = $request->query('search');
        $peminjamanAktif = Loan::with(['member', 'book'])
            ->whereIn('status', ['pending', 'disetujui']) 
            ->when($search, function($query) use ($search) {
                $query->where(function($sub) use ($search) {
                    $sub->whereHas('member', function($q) use ($search) {
                        $q->where('nama', 'like', '%' . $search . '%');
                    })->orWhereHas('book', function($q) use ($search) {
                        $q->where('judul', 'like', '%' . $search . '%');
                    });
                });
            })
            ->latest()
            ->get();
        return view('admin.loans.index', compact('peminjamanAktif'));
    }

    public function approve($id)
    {
        $loan = Loan::findOrFail($id);
        $loan->update([
            'status' => 'disetujui',
            'tanggal_pinjam' => now(),
            'tanggal_kembali' => now()->addDays(7) 
        ]);
        $loan->book->decrement('stok');
        return back()->with('success', 'Disetujui!');
    }

    public function reject($id)
    {
        $loan = Loan::findOrFail($id);
        $loan->update(['status' => 'ditolak']);
        return back()->with('error', 'Ditolak.');
    }

    public function pinjamRequest(Request $request)
    {
        $request->validate(['book_id' => 'required|exists:books,id']);
        $member = Member::where('user_id', Auth::id())->first();
        if (!$member) return back()->with('error', 'Belum daftar anggota!');
        
        Loan::create([
            'member_id' => $member->id,
            'book_id' => $request->book_id,
            'status' => 'pending',
        ]);
        return back()->with('success', 'Request berhasil!');
    }

    public function kembalikan($id)
    {
        $loan = Loan::findOrFail($id);
        $loan->update([
            'status' => 'dikembalikan',
            'tanggal_kembali' => now(),
        ]);
        $loan->book->increment('stok');
        return back()->with('success', 'Buku balik!');
    }
}