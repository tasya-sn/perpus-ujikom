@extends('layouts.main')

@section('content')
<div style="max-width: 700px; margin: 40px auto; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">
    
    <div style="margin-bottom: 20px;">
        <a href="{{ route('admin.books') }}" style="text-decoration: none; color: #64748b; font-size: 14px; display: flex; align-items: center; gap: 8px;">
            <i class="fas fa-arrow-left"></i> Kembali ke Daftar Buku
        </a>
        <h2 style="margin-top: 15px; font-weight: 700; color: #1e293b; display: flex; align-items: center; gap: 10px;">
            <i class="fas fa-plus-circle" style="color: #3b82f6;"></i> Tambah Koleksi Buku Lengkap
        </h2>
    </div>

    @if ($errors->any())
        <div style="background: #fee2e2; color: #b91c1c; padding: 15px; border-radius: 12px; margin-bottom: 25px; border: 1px solid #fecaca;">
            <ul style="margin: 0; padding-left: 20px; font-size: 14px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div style="background: white; padding: 40px; border-radius: 16px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); border: 1px solid #f1f5f9;">
        <form action="{{ route('buku.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            {{-- Baris 1: Judul & Pengarang --}}
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: 8px; color: #475569;">Judul Buku</label>
                    <input type="text" name="judul" value="{{ old('judul') }}" placeholder="Contoh: Sang Pemimpi" required
                        style="width: 100%; padding: 12px 16px; border: 1px solid #e2e8f0; border-radius: 10px; background-color: #f8fafc; outline: none; transition: 0.3s;">
                </div>
                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: 8px; color: #475569;">Pengarang</label>
                    <input type="text" name="pengarang" value="{{ old('pengarang') }}" placeholder="Contoh: Andrea Hirata" required
                        style="width: 100%; padding: 12px 16px; border: 1px solid #e2e8f0; border-radius: 10px; background-color: #f8fafc; outline: none; transition: 0.3s;">
                </div>
            </div>

            {{-- Baris 2: Penerbit & Tahun Terbit --}}
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: 8px; color: #475569;">Penerbit</label>
                    <input type="text" name="penerbit" value="{{ old('penerbit') }}" placeholder="Contoh: Gramedia"
                        style="width: 100%; padding: 12px 16px; border: 1px solid #e2e8f0; border-radius: 10px; background-color: #f8fafc; outline: none; transition: 0.3s;">
                </div>
                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: 8px; color: #475569;">Tahun Terbit</label>
                    <input type="number" name="tahun_terbit" value="{{ old('tahun_terbit') }}" placeholder="Contoh: 2024"
                        style="width: 100%; padding: 12px 16px; border: 1px solid #e2e8f0; border-radius: 10px; background-color: #f8fafc; outline: none; transition: 0.3s;">
                </div>
            </div>

            {{-- BARIS BARU: KATEGORI & JUMLAH HALAMAN --}}
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: 8px; color: #475569;">Kategori</label>
                    <select name="category" required 
                        style="width: 100%; padding: 12px 16px; border: 1px solid #e2e8f0; border-radius: 10px; background-color: #f8fafc; outline: none; transition: 0.3s; cursor: pointer;">
                        <option value="">-- Pilih Kategori --</option>
                        <option value="Novel" {{ old('category') == 'Novel' ? 'selected' : '' }}>Novel</option>
                        <option value="Pendidikan" {{ old('category') == 'Pendidikan' ? 'selected' : '' }}>Pendidikan</option>
                        <option value="Sains" {{ old('category') == 'Sains' ? 'selected' : '' }}>Sains</option>
                        <option value="Sejarah" {{ old('category') == 'Sejarah' ? 'selected' : '' }}>Sejarah</option>
                        <option value="Komik" {{ old('category') == 'Komik' ? 'selected' : '' }}>Komik</option>
                        <option value="Lainnya" {{ old('category') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                    </select>
                </div>
                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: 8px; color: #475569;">Jumlah Halaman</label>
                    <input type="number" name="jumlah_halaman" value="{{ old('jumlah_halaman') }}" placeholder="Contoh: 250" required
                        style="width: 100%; padding: 12px 16px; border: 1px solid #e2e8f0; border-radius: 10px; background-color: #f8fafc; outline: none; transition: 0.3s;">
                </div>
            </div>

            {{-- Baris Terakhir: Stok --}}
            <div style="margin-bottom: 20px; width: 50%;">
                <label style="display: block; font-weight: 600; margin-bottom: 8px; color: #475569;">Stok Buku</label>
                <input type="number" name="stok" value="{{ old('stok') }}" placeholder="Contoh: 10" required
                    style="width: 100%; padding: 12px 16px; border: 1px solid #e2e8f0; border-radius: 10px; background-color: #f8fafc; outline: none; transition: 0.3s;">
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; font-weight: 600; margin-bottom: 8px; color: #475569;">Deskripsi / Sinopsis</label>
                <textarea name="deskripsi" placeholder="Tuliskan deskripsi singkat buku di sini..." required rows="4"
                    style="width: 100%; padding: 12px 16px; border: 1px solid #e2e8f0; border-radius: 10px; background-color: #f8fafc; outline: none; transition: 0.3s; resize: vertical;">{{ old('deskripsi') }}</textarea>
            </div>

            <div style="margin-bottom: 30px;">
                <label style="display: block; font-weight: 600; margin-bottom: 8px; color: #475569;">Upload Cover Buku</label>
                <div style="border: 2px dashed #cbd5e1; padding: 25px; border-radius: 12px; text-align: center; background: #f8fafc; transition: 0.3s;" id="drop-area">
                    <input type="file" name="foto" id="fotoInput" accept="image/*" required style="margin-bottom: 10px;">
                    <p style="margin: 5px 0 0; font-size: 12px; color: #64748b;">Format: JPG, PNG (Maks. 2MB)</p>
                </div>
            </div>

            <div style="display: flex; gap: 12px;">
                <button type="submit" style="flex: 3; background-color: #3b82f6; color: white; padding: 14px; border: none; border-radius: 10px; font-weight: 600; cursor: pointer; display: flex; justify-content: center; align-items: center; gap: 8px; transition: 0.3s;">
                    <i class="fas fa-save"></i> Simpan Buku
                </button>
                <button type="reset" style="flex: 1; background-color: #f1f5f9; color: #64748b; padding: 14px; border: none; border-radius: 10px; font-weight: 600; cursor: pointer;">
                    Reset
                </button>
            </div>
        </form>
    </div>
</div>

<style>
    input:focus, textarea:focus, select:focus {
        border-color: #3b82f6 !important;
        background-color: #ffffff !important;
        box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
    }
    button:hover {
        filter: brightness(0.9);
        transform: translateY(-1px);
    }
    #drop-area:hover {
        border-color: #3b82f6;
        background-color: #f1f5f9;
    }
</style>
@endsection