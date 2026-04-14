@extends('layouts.main')

@section('content')
<div style="padding: 20px; max-width: 800px; margin: auto;">
    <div style="background: white; border-radius: 16px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); overflow: hidden;">
        
        <div style="background: #3b82f6; padding: 25px; color: white;">
            <h2 style="margin: 0; font-size: 20px; display: flex; align-items: center; gap: 10px;">
                <i class="fas fa-user-edit"></i> Edit Data Anggota
            </h2>
            <p style="margin: 5px 0 0 0; opacity: 0.8; font-size: 14px;">Perbarui informasi lengkap anggota di bawah ini.</p>
        </div>

        <form action="{{ route('member.update', $member->id) }}" method="POST" style="padding: 30px;">
            @csrf
            @method('PUT')

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div>
                    <label style="display: block; font-size: 13px; font-weight: 700; color: #64748b; margin-bottom: 8px; text-transform: uppercase;">NIS</label>
                    <input type="text" name="nis" value="{{ $member->nis }}" style="width: 100%; padding: 12px; border: 2px solid #f1f5f9; border-radius: 10px; font-size: 14px; transition: 0.3s; outline: none;" onfocus="this.style.borderColor='#3b82f6'" onblur="this.style.borderColor='#f1f5f9'">
                </div>

                <div>
                    <label style="display: block; font-size: 13px; font-weight: 700; color: #64748b; margin-bottom: 8px; text-transform: uppercase;">Nama Lengkap</label>
                    <input type="text" name="nama" value="{{ $member->nama }}" style="width: 100%; padding: 12px; border: 2px solid #f1f5f9; border-radius: 10px; font-size: 14px; transition: 0.3s; outline: none;" onfocus="this.style.borderColor='#3b82f6'" onblur="this.style.borderColor='#f1f5f9'">
                </div>

                <div>
                    <label style="display: block; font-size: 13px; font-weight: 700; color: #64748b; margin-bottom: 8px; text-transform: uppercase;">Kelas</label>
                    <input type="text" name="kelas" value="{{ $member->kelas }}" style="width: 100%; padding: 12px; border: 2px solid #f1f5f9; border-radius: 10px; font-size: 14px; transition: 0.3s; outline: none;" onfocus="this.style.borderColor='#3b82f6'" onblur="this.style.borderColor='#f1f5f9'">
                </div>

                <div>
                    <label style="display: block; font-size: 13px; font-weight: 700; color: #64748b; margin-bottom: 8px; text-transform: uppercase;">No HP</label>
                    <input type="text" name="no_hp" value="{{ $member->no_hp }}" style="width: 100%; padding: 12px; border: 2px solid #f1f5f9; border-radius: 10px; font-size: 14px; transition: 0.3s; outline: none;" onfocus="this.style.borderColor='#3b82f6'" onblur="this.style.borderColor='#f1f5f9'">
                </div>
            </div>

            <div style="margin-top: 30px; display: flex; gap: 10px; justify-content: flex-end; border-top: 1px solid #f1f5f9; padding-top: 25px;">
                <a href="{{ route('admin.member') }}" style="text-decoration: none; padding: 12px 25px; border-radius: 10px; background: #f1f5f9; color: #64748b; font-weight: 600; font-size: 14px; transition: 0.3s;">Batal</a>
                <button type="submit" style="padding: 12px 25px; border-radius: 10px; background: #3b82f6; color: white; border: none; font-weight: 600; font-size: 14px; cursor: pointer; box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3); transition: 0.3s;">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection