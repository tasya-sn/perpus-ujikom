<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Book;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentDashboardController extends Controller
{
    /**
     * Dashboard Utama Siswa
     */
    public function index()
    {
        $user = Auth::user();
        $member = Member::where('user_id', $user->id)->first();
        $memberId = $member ? $member->id : 0;

        /**
         * PERBAIKAN: Filter ditolak ditambahkan agar tidak muncul di tabel dashboard.
         * Menggunakan get() tanpa limit agar sinkron dengan data yang lo input.
         */
        $riwayatTerbaru = Loan::with('book')
            ->where('member_id', $memberId)
            ->whereIn('status', ['pending', 'disetujui', 'dikembalikan']) // Status 'ditolak' otomatis skip
            ->latest()
            ->get();

        return view('student.dashboard', [
            'nama_siswa'     => $user->name,
            'bukuDipinjam'   => Loan::where('member_id', $memberId)
                                    ->where('status', 'disetujui') 
                                    ->count(),
            'totalKatalog'   => Book::count(),
            'riwayatTerbaru' => $riwayatTerbaru
        ]);
    }

    /**
     * Halaman Aktivitas (Peminjaman Aktif & Pending)
     */
    public function aktivitas()
    {
        $user = Auth::user();
        $member = Member::where('user_id', $user->id)->first();
        $memberId = $member ? $member->id : 0;

        $myLoans = Loan::with('book')
            ->where('member_id', $memberId)
            ->whereIn('status', ['pending', 'disetujui']) 
            ->latest()
            ->get();

        $availableBooks = Book::where('stok', '>', 0)->get();

        return view('student.loans', compact('myLoans', 'availableBooks'));
    }

    /**
     * Katalog Buku
     */
    public function katalog()
    {
        $books = Book::all(); 
        return view('student.katalog', compact('books'));
    }

    /**
     * Simpan Request Pinjam
     */
    public function storeRequest(Request $request)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
        ]);

        $member = Member::where('user_id', Auth::id())->first();

        if (!$member) {
            return back()->with('error', 'Kamu belum terdaftar sebagai anggota!');
        }

        // Cek apakah ada request pending untuk buku yang sama
        $cekRequest = Loan::where('member_id', $member->id)
            ->where('book_id', $request->book_id)
            ->where('status', 'pending')
            ->exists();

        if ($cekRequest) {
            return back()->with('error', 'Kamu sudah mengirim request untuk buku ini!');
        }

        Loan::create([
            'member_id' => $member->id,
            'book_id'   => $request->book_id,
            'status'    => 'pending', 
        ]);

        return redirect()->route('student.aktivitas')->with('success', 'Request berhasil dikirim!');
    }

    /**
     * Proses Pengembalian
     */
    public function kembalikan($id)
    {
        $loan = Loan::findOrFail($id);

        if ($loan->status !== 'disetujui') {
            return back()->with('error', 'Buku ini tidak dalam status dipinjam.');
        }

        $loan->update([
            'status' => 'dikembalikan',
            'tanggal_kembali' => now()
        ]);

        // Stok bertambah otomatis saat dikembalikan
        $loan->book->increment('stok');

        return redirect()->route('student.aktivitas')->with('success', 'Buku berhasil dikembalikan!');
    }

    /**
     * Halaman Riwayat Penuh (History)
     */
    public function history()
    {
        $user = Auth::user();
        $member = Member::where('user_id', $user->id)->first();
        $memberId = $member ? $member->id : 0;

        /**
         * PERBAIKAN: Menambahkan filter status != ditolak 
         * agar halaman history murni berisi jejak peminjaman yang berhasil saja.
         */
        $fullHistory = Loan::with('book')
            ->where('member_id', $memberId)
            ->where('status', '!=', 'ditolak') // Ditolak dilarang masuk sini
            ->latest()
            ->get();

        return view('student.history', compact('fullHistory'));
    }
}