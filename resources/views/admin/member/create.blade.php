@extends('layouts.main')

@section('content')
<div style="padding: 30px; display: flex; justify-content: center;">
    <div style="width: 100%; max-width: 600px;">
        <a href="{{ route('admin.member') }}" style="color: #6b7280; text-decoration: none; font-size: 14px; margin-bottom: 15px; display: inline-block;">
            <i class="fas fa-arrow-left"></i> Kembali ke Daftar Anggota
        </a>
        
        <div class="card" style="background: white; padding: 35px; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.05);">
            <h3 style="margin-top: 0; margin-bottom: 25px;"><i class="fas fa-user-plus" style="color: #3b82f6;"></i> Tambah Anggota Baru</h3>
            
            <form action="{{ route('member.store') }}" method="POST">
                @csrf
                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #374151;">NIS</label>
                    <input type="text" name="nis" placeholder="Masukkan NIS..." required style="width: 100%; padding: 12px; border: 1px solid #e5e7eb; border-radius: 8px; background: #f9fafb;">
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #374151;">Nama Lengkap</label>
                    <input type="text" name="nama" placeholder="Masukkan nama..." required style="width: 100%; padding: 12px; border: 1px solid #e5e7eb; border-radius: 8px; background: #f9fafb;">
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #374151;">Kelas</label>
                    <input type="text" name="kelas" placeholder="Contoh: XII IPS 4" required style="width: 100%; padding: 12px; border: 1px solid #e5e7eb; border-radius: 8px; background: #f9fafb;">
                </div>

                <div style="margin-bottom: 25px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #374151;">No. HP</label>
                    <input type="text" name="no_hp" placeholder="Contoh: 085..." required style="width: 100%; padding: 12px; border: 1px solid #e5e7eb; border-radius: 8px; background: #f9fafb;">
                </div>

                <div style="display: flex; gap: 10px;">
                    <button type="submit" style="flex: 2; background: #3b82f6; color: white; border: none; padding: 12px; border-radius: 8px; font-weight: bold; cursor: pointer;">
                        <i class="fas fa-save"></i> Simpan Anggota
                    </button>
                    <button type="reset" style="flex: 1; background: #f3f4f6; color: #4b5563; border: none; padding: 12px; border-radius: 8px; font-weight: bold; cursor: pointer;">
                        Reset
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection