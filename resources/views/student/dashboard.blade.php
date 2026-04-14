@extends('layouts.nav')

@section('content')
{{-- Header Section --}}
<div style="margin-bottom: 35px;">
    <h1 style="font-weight: 800; color: #1e293b; margin: 0; font-size: 28px; letter-spacing: -0.5px;">Dashboard Siswa</h1>
    <p style="color: #64748b; font-size: 15px; margin-top: 5px;">Selamat datang kembali, <span style="font-weight: 600; color: #3b82f6;">{{ $nama_siswa }}</span>!</p>
</div>

{{-- Notifikasi Alert --}}
@if(session('success'))
    <div style="padding: 16px 20px; background: #dcfce7; color: #166534; border-radius: 16px; margin-bottom: 25px; border-left: 6px solid #22c55e; font-weight: 600; display: flex; align-items: center; gap: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
        {{ session('success') }}
    </div>
@endif

{{-- Kotak Statistik --}}
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 25px; margin-bottom: 40px;">
    <div style="background: linear-gradient(135deg, #4f46e5 0%, #3b82f6 100%); padding: 30px; border-radius: 24px; color: white; position: relative; overflow: hidden; box-shadow: 0 20px 25px -5px rgba(59, 130, 246, 0.3);">
        <div style="display: flex; align-items: center; gap: 20px; position: relative; z-index: 1;">
            <div style="background: rgba(255, 255, 255, 0.2); padding: 15px; border-radius: 18px; backdrop-filter: blur(4px);">
                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path></svg>
            </div>
            <div>
                <p style="margin: 0; font-size: 13px; font-weight: 500; opacity: 0.8; text-transform: uppercase;">Buku Saya (Aktif)</p>
                <h2 style="margin: 5px 0 0; font-size: 36px; font-weight: 800;">{{ $bukuDipinjam }}</h2>
            </div>
        </div>
    </div>

    <div style="background: linear-gradient(135deg, #818cf8 0%, #6366f1 100%); padding: 30px; border-radius: 24px; color: white; position: relative; overflow: hidden; box-shadow: 0 20px 25px -5px rgba(99, 102, 241, 0.3);">
        <div style="display: flex; align-items: center; gap: 20px; position: relative; z-index: 1;">
            <div style="background: rgba(255, 255, 255, 0.2); padding: 15px; border-radius: 18px; backdrop-filter: blur(4px);">
                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path></svg>
            </div>
            <div>
                <p style="margin: 0; font-size: 13px; font-weight: 500; opacity: 0.8; text-transform: uppercase;">Total Koleksi</p>
                <h2 style="margin: 5px 0 0; font-size: 36px; font-weight: 800;">{{ $totalKatalog }}</h2>
            </div>
        </div>
    </div>
</div>

{{-- Tabel Riwayat --}}
<div style="background: white; padding: 30px; border-radius: 24px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.04);">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
        <h3 style="margin: 0; color: #1e293b; font-weight: 700; font-size: 20px;">Riwayat Peminjaman</h3>
    </div>

    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: separate; border-spacing: 0 8px;">
            <thead>
                <tr style="text-align: left; color: #94a3b8; font-size: 11px; text-transform: uppercase;">
                    <th style="padding: 12px 20px;">No</th>
                    <th style="padding: 12px 20px;">Judul Buku</th>
                    <th style="padding: 12px 20px;">Tgl Pinjam</th>
                    <th style="padding: 12px 20px;">Tgl Kembali</th>
                    <th style="padding: 12px 20px; text-align: center;">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($riwayatTerbaru as $loan)
                <tr class="table-row" style="background: #ffffff; transition: 0.2s;">
                    <td style="padding: 15px 20px; border-radius: 12px 0 0 12px; border: 1px solid #f1f5f9; border-right: none; color: #64748b; font-weight: 700;">{{ $loop->iteration }}</td>
                    <td style="padding: 15px 20px; border-top: 1px solid #f1f5f9; border-bottom: 1px solid #f1f5f9; font-weight: 600; color: #334155;">{{ $loan->book->judul }}</td>
                    <td style="padding: 15px 20px; border-top: 1px solid #f1f5f9; border-bottom: 1px solid #f1f5f9; color: #64748b;">{{ $loan->tanggal_pinjam ? \Carbon\Carbon::parse($loan->tanggal_pinjam)->format('d M Y') : '-' }}</td>
                    <td style="padding: 15px 20px; border-top: 1px solid #f1f5f9; border-bottom: 1px solid #f1f5f9; color: #64748b;">{{ $loan->tanggal_kembali ? \Carbon\Carbon::parse($loan->tanggal_kembali)->format('d M Y') : '-' }}</td>
                    <td style="padding: 15px 20px; text-align: center; border-radius: 0 12px 12px 0; border: 1px solid #f1f5f9; border-left: none;">
                        @php
                            $status = strtolower($loan->status);
                            if($status == 'pending') { $bg = '#e0f2fe'; $cl = '#0369a1'; }
                            elseif($status == 'disetujui') { $bg = '#fef9c3'; $cl = '#854d0e'; }
                            elseif($status == 'dikembalikan') { $bg = '#dcfce7'; $cl = '#166534'; }
                            else { $bg = '#fee2e2'; $cl = '#991b1b'; }
                        @endphp
                        <span style="background: {{ $bg }}; color: {{ $cl }}; padding: 6px 14px; border-radius: 10px; font-size: 11px; font-weight: 800; text-transform: uppercase;">
                            {{ $loan->status }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" style="padding: 40px; text-align: center; color: #94a3b8;">Belum ada aktivitas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<style>
    .table-row:hover { background-color: #f8fafc !important; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(0,0,0,0.03); }
</style>
@endsection