<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    // ======================
    // LIST BUKU
    // ======================
    public function index()
    {
        $books = Book::latest()->get();
        return view('admin.books.index', compact('books'));
    }

    // ======================
    // FORM TAMBAH
    // ======================
    public function create()
    {
        return view('admin.books.create');
    }

    // ======================
    // SIMPAN DATA (DENGAN KATEGORI)
    // ======================
    public function store(Request $request)
    {
        // 1. Tambahkan 'category' ke dalam validasi
        $request->validate([
            'judul'          => 'required',
            'pengarang'      => 'required',
            'category'       => 'required', // Tambahkan ini
            'stok'           => 'required|integer',
            'jumlah_halaman' => 'required|integer',
            'deskripsi'      => 'required',
            'penerbit'       => 'nullable',
            'tahun_terbit'   => 'nullable|integer',
            'foto'           => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Upload foto
        $path = $request->file('foto')->store('covers', 'public');

        // 2. Simpan kategori ke database
        Book::create([
            'judul'          => $request->judul,
            'pengarang'      => $request->pengarang,
            'category'       => $request->category, // Tambahkan ini
            'penerbit'       => $request->penerbit,
            'tahun_terbit'   => $request->tahun_terbit,
            'stok'           => $request->stok,
            'jumlah_halaman' => $request->jumlah_halaman,
            'deskripsi'      => $request->deskripsi,
            'foto'           => $path,
        ]);

        return redirect()->route('admin.books')
            ->with('success', 'Buku berhasil ditambah!');
    }

    // ======================
    // FORM EDIT
    // ======================
    public function edit($id)
    {
        $book = Book::findOrFail($id);
        return view('admin.books.edit', compact('book'));
    }

    // ======================
    // UPDATE DATA (DENGAN KATEGORI)
    // ======================
    public function update(Request $request, $id)
    {
        $book = Book::findOrFail($id);

        // Tambahkan 'category' ke validasi update
        $request->validate([
            'judul'          => 'required',
            'pengarang'      => 'required',
            'category'       => 'required', // Tambahkan ini
            'stok'           => 'required|integer',
            'jumlah_halaman' => 'required|integer',
            'deskripsi'      => 'required',
            'penerbit'       => 'nullable',
            'tahun_terbit'   => 'nullable|integer',
            'foto'           => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->only([
            'judul', 'pengarang', 'category', 'stok', 'jumlah_halaman', 
            'deskripsi', 'penerbit', 'tahun_terbit'
        ]);

        // Kalau upload foto baru
        if ($request->hasFile('foto')) {
            if ($book->foto && Storage::disk('public')->exists($book->foto)) {
                Storage::disk('public')->delete($book->foto);
            }
            $data['foto'] = $request->file('foto')->store('covers', 'public');
        }

        $book->update($data);

        return redirect()->route('admin.books')
            ->with('success', 'Buku berhasil diupdate!');
    }

    // ======================
    // HAPUS DATA
    // ======================
    public function destroy($id)
    {
        $book = Book::findOrFail($id);

        if ($book->foto && Storage::disk('public')->exists($book->foto)) {
            Storage::disk('public')->delete($book->foto);
        }

        if (method_exists($book, 'loans')) {
            $book->loans()->delete();
        }

        $book->delete();

        return redirect()->route('admin.books')
            ->with('success', 'Buku berhasil dihapus!');
    }
}