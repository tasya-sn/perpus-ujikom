@extends('layouts.main')

@section('content')
<div style="max-width: 600px; margin: 40px auto;">
    <div style="background: white; padding: 40px; border-radius: 20px; border: 1px solid #e2e8f0; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);">
        
        <div style="text-align: center; margin-bottom: 30px;">
            <div style="width: 60px; height: 60px; background: #eff6ff; color: #2563eb; border-radius: 15px; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px; font-size: 24px;">
                <i class="fas fa-book-medical"></i>
            </div>
            <h2 style="margin: 0; color: #0f172a; font-weight: 700;">Tambah Koleksi Buku</h2>
            <p style="color: #64748b; font-size: 14px; margin-top: 5px;">Masukkan detail buku baru ke dalam sistem katalog.</p>
        </div>

        {{-- PENTING: Tambahkan enctype agar bisa upload gambar cover --}}
        <form action="{{ route('buku.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div style="margin-bottom: 20px;">
                <label style="display:block; margin-bottom:8px; color: #1e293b; font-weight: 600; font-size: 14px;">Judul Buku</label>
                <input type="text" name="judul" placeholder="Contoh: Laskar Pelangi" 
                       style="width:100%; padding: 12px 15px; border-radius:10px; border:1px solid #cbd5e1; outline: none; transition: 0.3s;" 
                       required onfocus="this.style.borderColor='#3b82f6'; this.style.boxShadow='0 0 0 3px rgba(59, 130, 246, 0.1)'" 
                       onblur="this.style.borderColor='#cbd5e1'; this.style.boxShadow='none'">
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display:block; margin-bottom:8px; color: #1e293b; font-weight: 600; font-size: 14px;">Nama Pengarang</label>
                <input type="text" name="pengarang" placeholder="Contoh: Andrea Hirata" 
                       style="width:100%; padding: 12px 15px; border-radius:10px; border:1px solid #cbd5e1; outline: none; transition: 0.3s;" 
                       required onfocus="this.style.borderColor='#3b82f6'; this.style.boxShadow='0 0 0 3px rgba(59, 130, 246, 0.1)'" 
                       onblur="this.style.borderColor='#cbd5e1'; this.style.boxShadow='none'">
            </div>

            {{-- --- INPUT TAMBAHAN BIAR DETAIL LENGKAP --- --}}
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 20px;">
                <div>
                    <label style="display:block; margin-bottom:8px; color: #1e293b; font-weight: 600; font-size: 14px;">Penerbit</label>
                    <input type="text" name="penerbit" placeholder="Penerbit" 
                           style="width:100%; padding: 12px 15px; border-radius:10px; border:1px solid #cbd5e1; outline: none; transition: 0.3s;" required>
                </div>
                <div>
                    <label style="display:block; margin-bottom:8px; color: #1e293b; font-weight: 600; font-size: 14px;">Tahun Terbit</label>
                    <input type="number" name="tahun_terbit" placeholder="2023" 
                           style="width:100%; padding: 12px 15px; border-radius:10px; border:1px solid #cbd5e1; outline: none; transition: 0.3s;" required>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 20px;">
                <div>
                    <label style="display:block; margin-bottom:8px; color: #1e293b; font-weight: 600; font-size: 14px;">Jumlah Halaman</label>
                    <input type="number" name="jumlah_halaman" placeholder="0" 
                           style="width:100%; padding: 12px 15px; border-radius:10px; border:1px solid #cbd5e1; outline: none; transition: 0.3s;" required>
                </div>
                <div>
                    <label style="display:block; margin-bottom:8px; color: #1e293b; font-weight: 600; font-size: 14px;">Jumlah Stok</label>
                    <div style="position: relative;">
                        <i class="fas fa-boxes" style="position: absolute; left: 12px; top: 15px; color: #94a3b8; font-size: 12px;"></i>
                        <input type="number" name="stok" min="1" placeholder="0" 
                               style="width:100%; padding: 12px 15px 12px 35px; border-radius:10px; border:1px solid #cbd5e1; outline: none; transition: 0.3s;" required>
                    </div>
                </div>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display:block; margin-bottom:8px; color: #1e293b; font-weight: 600; font-size: 14px;">Deskripsi Buku</label>
                <textarea name="deskripsi" rows="3" placeholder="Masukkan sinopsis singkat buku..." 
                          style="width:100%; padding: 12px 15px; border-radius:10px; border:1px solid #cbd5e1; outline: none; transition: 0.3s; resize: none;"></textarea>
            </div>

            <div style="margin-bottom: 30px;">
                <label style="display:block; margin-bottom:8px; color: #1e293b; font-weight: 600; font-size: 14px;">Cover Buku</label>
                <input type="file" name="cover" accept="image/*" 
                       style="width:100%; padding: 8px; border-radius:10px; border:1px dashed #cbd5e1; background: #f8fafc;">
            </div>
            {{-- --- AKHIR INPUT TAMBAHAN --- --}}

            <div style="display: flex; gap: 15px;">
                <a href="{{ route('admin.books') }}" style="flex: 1; text-align: center; background: #f1f5f9; color: #475569; text-decoration: none; padding: 12px; border-radius: 10px; font-weight: 600; transition: 0.3s;">
                    Batal
                </a>
                <button type="submit" style="flex: 2; background: #3b82f6; color: white; border: none; padding: 12px; border-radius: 10px; font-weight: 600; cursor: pointer; transition: 0.3s; display: flex; align-items: center; justify-content: center; gap: 8px;">
                    <i class="fas fa-save"></i> Simpan Koleksi
                </button>
            </div>
        </form>
    </div>
</div>

<style>
    button:hover { background: #2563eb !important; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2); }
    a:hover { background: #e2e8f0 !important; }
</style>
@endsection