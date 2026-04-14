@extends('layouts.main')

@section('content')
<div style="max-width: 600px; margin: 0 auto; padding: 20px;">
    <div class="card" style="background: white; padding: 25px; border-radius: 15px; border: 1px solid #f1f5f9; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);">
        <h3 style="margin-top:0; color: #1e293b; margin-bottom: 20px;">
            <i class="fas fa-edit" style="color: #3b82f6;"></i> Edit Data Buku
        </h3>
        
        <form action="{{ route('buku.update', $book->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- Baris 1: Judul --}}
            <div style="margin-bottom: 15px;">
                <label style="display:block; margin-bottom:5px; color:#64748b; font-weight: 600;">Judul Buku</label>
                <input type="text" name="judul" value="{{ old('judul', $book->judul) }}" style="width:100%; padding:10px; border-radius:8px; border:1px solid #ddd;" required>
            </div>

            {{-- Baris 2: Pengarang --}}
            <div style="margin-bottom: 15px;">
                <label style="display:block; margin-bottom:5px; color:#64748b; font-weight: 600;">Pengarang</label>
                <input type="text" name="pengarang" value="{{ old('pengarang', $book->pengarang) }}" style="width:100%; padding:10px; border-radius:8px; border:1px solid #ddd;" required>
            </div>

            {{-- BARIS BARU: KATEGORI (TAMBAHAN) --}}
            <div style="margin-bottom: 15px;">
                <label style="display:block; margin-bottom:5px; color:#64748b; font-weight: 600;">Kategori</label>
                <select name="category" style="width:100%; padding:10px; border-radius:8px; border:1px solid #ddd; background-color: white;" required>
                    <option value="" disabled>Pilih Kategori</option>
                    <option value="Novel" {{ (old('category', $book->category) == 'Novel') ? 'selected' : '' }}>Novel</option>
                    <option value="Pendidikan" {{ (old('category', $book->category) == 'Pendidikan') ? 'selected' : '' }}>Pendidikan</option>
                    <option value="Sains" {{ (old('category', $book->category) == 'Sains') ? 'selected' : '' }}>Sains</option>
                    <option value="Sejarah" {{ (old('category', $book->category) == 'Sejarah') ? 'selected' : '' }}>Sejarah</option>
                    <option value="Umum" {{ (old('category', $book->category) == 'Umum') ? 'selected' : '' }}>Umum</option>
                </select>
            </div>

            {{-- Baris 3: Penerbit & Tahun Terbit --}}
            <div style="display: flex; gap: 15px; margin-bottom: 15px;">
                <div style="flex: 1;">
                    <label style="display:block; margin-bottom:5px; color:#64748b; font-weight: 600;">Penerbit</label>
                    <input type="text" name="penerbit" value="{{ old('penerbit', $book->penerbit) }}" style="width:100%; padding:10px; border-radius:8px; border:1px solid #ddd;" placeholder="Contoh: Gramedia">
                </div>
                <div style="flex: 1;">
                    <label style="display:block; margin-bottom:5px; color:#64748b; font-weight: 600;">Tahun Terbit</label>
                    <input type="number" name="tahun_terbit" value="{{ old('tahun_terbit', $book->tahun_terbit) }}" style="width:100%; padding:10px; border-radius:8px; border:1px solid #ddd;" placeholder="Contoh: 2024">
                </div>
            </div>

            {{-- Baris 4: Stok & Halaman --}}
            <div style="display: flex; gap: 15px; margin-bottom: 15px;">
                <div style="flex: 1;">
                    <label style="display:block; margin-bottom:5px; color:#64748b; font-weight: 600;">Stok</label>
                    <input type="number" name="stok" value="{{ old('stok', $book->stok) }}" style="width:100%; padding:10px; border-radius:8px; border:1px solid #ddd;" required>
                </div>
                <div style="flex: 1;">
                    <label style="display:block; margin-bottom:5px; color:#64748b; font-weight: 600;">Jumlah Halaman</label>
                    <input type="number" name="jumlah_halaman" value="{{ old('jumlah_halaman', $book->jumlah_halaman) }}" style="width:100%; padding:10px; border-radius:8px; border:1px solid #ddd;">
                </div>
            </div>

            {{-- Baris 5: Deskripsi --}}
            <div style="margin-bottom: 15px;">
                <label style="display:block; margin-bottom:5px; color:#64748b; font-weight: 600;">Deskripsi</label>
                <textarea name="deskripsi" rows="4" style="width:100%; padding:10px; border-radius:8px; border:1px solid #ddd; resize: vertical; font-family: inherit;">{{ old('deskripsi', $book->deskripsi) }}</textarea>
            </div>

            {{-- Baris 6: Cover --}}
            <div style="margin-bottom: 25px;">
                <label style="display:block; margin-bottom:5px; color:#64748b; font-weight: 600;">Cover Buku</label>
                <div style="display: flex; align-items: center; gap: 15px; background: #f8fafc; padding: 15px; border-radius: 10px; border: 1px dashed #cbd5e1;">
                    {{-- Ganti $book->cover menjadi $book->foto sesuai dengan struktur database kamu --}}
                    @if($book->foto)
                        <img src="{{ asset('storage/' . $book->foto) }}" style="width: 60px; height: 80px; object-fit: cover; border-radius: 5px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                    @endif
                    <div style="flex: 1;">
                        <input type="file" name="foto" style="font-size: 13px; width: 100%;">
                        <p style="font-size: 11px; color: #94a3b8; margin: 5px 0 0;">Format: JPG, PNG (Maks. 2MB). Kosongkan jika tidak ingin ganti.</p>
                    </div>
                </div>
            </div>

            {{-- Tombol --}}
            <div style="display: flex; gap: 12px;">
                <button type="submit" style="flex: 2; background:#3b82f6; color:white; border:none; padding:14px; border-radius:10px; font-weight:600; cursor:pointer; transition: 0.3s; box-shadow: 0 4px 6px -1px rgba(59, 130, 246, 0.4);">
                    <i class="fas fa-save"></i> Simpan Perubahan
                </button>
                <a href="{{ route('admin.books') }}" style="flex: 1; text-decoration:none; background:#f1f5f9; color:#64748b; padding:14px; border-radius:10px; font-weight:600; text-align:center; transition: 0.2s;">Batal</a>
            </div>
        </form>
    </div>
</div>

<style>
    button:hover { background: #2563eb !important; }
    a:hover { background: #e2e8f0 !important; }
    input:focus, textarea:focus, select:focus { outline: none; border-color: #3b82f6 !important; box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1); }
</style>
@endsection