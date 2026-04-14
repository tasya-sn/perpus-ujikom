@extends('layouts.main')
@section('header')
    {{-- Navigasi Atas khusus halaman Anggota --}}
    <div class="search-wrapper">
        <i class="fas fa-search"></i>
        <input type="text" id="globalSearch" placeholder="Cari NIS atau nama anggota..." onkeyup="adminLiveSearch()">
    </div>
@endsection

@section('content')
<div style="padding: 10px;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
        <h2 style="margin: 0; color: #1e293b; font-weight: 700;"><i class="fas fa-users" style="color: #3b82f6;"></i> Data Anggota Perpustakaan</h2>
        <a href="{{ route('member.create') }}" style="background: #3b82f6; color: white; padding: 11px 22px; border-radius: 10px; text-decoration: none; font-weight: 700; box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3); transition: 0.3s;">
            <i class="fas fa-user-plus"></i> Tambah Anggota
        </a>
    </div>

    <div class="card" style="background: white; padding: 25px; border-radius: 15px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); border: 1px solid #f1f5f9;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background: #f8fafc; border-bottom: 2px solid #f1f5f9; text-align: left;">
                    <th style="padding: 15px; color: #64748b; font-size: 12px; text-transform: uppercase; width: 50px;">NO</th>
                    <th style="padding: 15px; color: #64748b; font-size: 12px; text-transform: uppercase;">NIS</th>
                    <th style="padding: 15px; color: #64748b; font-size: 12px; text-transform: uppercase;">Nama Lengkap</th>
                    <th style="padding: 15px; color: #64748b; font-size: 12px; text-transform: uppercase;">Kelas</th>
                    <th style="padding: 15px; color: #64748b; font-size: 12px; text-transform: uppercase;">No. HP</th>
                    <th style="padding: 15px; text-align: center; color: #64748b; font-size: 12px; text-transform: uppercase;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($members as $m)
                <tr style="border-bottom: 1px solid #f1f5f9; transition: 0.2s;" onmouseover="this.style.backgroundColor='#fcfcfc'" onmouseout="this.style.backgroundColor='transparent'">
                    <td style="padding: 15px; color: #94a3b8;">{{ $loop->iteration }}</td> 
                    <td style="padding: 15px; color: #64748b; font-family: monospace; font-weight: 600;">{{ $m->nis }}</td>
                    <td style="padding: 15px; font-weight: 600; color: #1e293b;">{{ $m->nama }}</td>
                    <td style="padding: 15px; color: #4b5563;">{{ $m->kelas }}</td>
                    <td style="padding: 15px;">
                        <span style="background: #eff6ff; color: #1d4ed8; padding: 6px 12px; border-radius: 20px; font-size: 11px; font-weight: 800;">
                            <i class="fas fa-phone-alt" style="font-size: 10px; margin-right: 5px;"></i> {{ $m->no_hp }}
                        </span>
                    </td>
                    <td style="padding: 15px; text-align: center;">
                        <div style="display: flex; gap: 12px; justify-content: center;">
                            <a href="{{ route('member.edit', $m->id) }}" style="color: #3b82f6; font-size: 18px; transition: 0.2s;" title="Edit Data"><i class="fas fa-edit"></i></a>
                            <form action="{{ route('member.destroy', $m->id) }}" method="POST" onsubmit="return confirm('Hapus anggota ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" style="background: none; border: none; color: #ef4444; cursor: pointer; font-size: 18px; transition: 0.2s;" title="Hapus Data">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="padding: 60px; text-align: center; color: #94a3b8;">
                        <i class="fas fa-users-slash" style="display: block; font-size: 3em; margin-bottom: 15px; color: #e2e8f0;"></i>
                        Belum ada data anggota perpustakaan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection