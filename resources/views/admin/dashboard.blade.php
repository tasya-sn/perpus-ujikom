@extends('layouts.main')

@section('header')
    {{-- Form Pencarian Aktif --}}
    <form action="{{ route('admin.dashboard') }}" method="GET" style="width: 350px; position: relative;">
        <i class="fas fa-search" style="color: #94a3b8; position: absolute; left: 15px; top: 12px;"></i>
        <input type="text" 
               name="search" 
               value="{{ request('search') }}" 
               placeholder="Cari nama anggota atau buku..." 
               style="background: #f1f5f9; border: none; padding: 10px 15px 10px 40px; border-radius: 12px; width: 100%; outline: none;">
    </form>
@endsection

@section('content')
<style>
    /* Dashboard Layout */
    .dashboard-container { padding: 10px; animation: fadeIn 0.5s ease-in-out; }
    
    /* Stats Grid */
    .stats-grid { 
        display: grid; 
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); 
        gap: 25px; 
        margin-bottom: 35px; 
    }

    .stat-card { 
        background: white;
        padding: 30px; 
        border-radius: 20px; 
        border: 1px solid #e2e8f0;
        display: flex;
        flex-direction: column;
        transition: all 0.3s ease;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
    }
    
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        border-color: #2563eb;
    }

    .stat-icon {
        width: 50px;
        height: 50px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        margin-bottom: 20px;
    }

    .icon-buku { background: #eff6ff; color: #2563eb; }
    .icon-anggota { background: #fffbeb; color: #d97706; }
    .icon-pinjam { background: #ecfdf5; color: #059669; }

    .stat-label { color: #64748b; font-size: 14px; font-weight: 500; margin-bottom: 8px; }
    .stat-value { font-size: 36px; font-weight: 800; color: #0f172a; }

    /* Recent Activity Table */
    .recent-activity {
        background: white;
        padding: 25px;
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
    }

    .activity-title { 
        font-size: 18px; 
        font-weight: 700; 
        color: #0f172a; 
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    table { width: 100%; border-collapse: separate; border-spacing: 0; }
    th { text-align: left; padding: 15px; color: #64748b; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 2px solid #f1f5f9; }
    td { padding: 18px 15px; color: #1e293b; font-size: 14px; border-bottom: 1px solid #f1f5f9; }
    
    tr:hover td { background-color: #f8fafc; }

    /* Badge Styles */
    .badge { 
        padding: 6px 12px; 
        border-radius: 8px; 
        font-size: 11px; 
        font-weight: 800; 
        text-transform: uppercase; 
        display: inline-block;
    }
    .badge-disetujui { background: #fef9c3; color: #854d0e; }
    .badge-dikembalikan { background: #dcfce7; color: #15803d; }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

<div class="dashboard-container">
    {{-- Search Feedback --}}
    @if(request('search'))
        <div style="margin-bottom: 20px; display: flex; align-items: center; gap: 10px; background: #f8fafc; padding: 10px 15px; border-radius: 10px; border: 1px solid #e2e8f0;">
            <span style="color: #64748b; font-size: 14px;">Hasil pencarian: <strong>"{{ request('search') }}"</strong></span>
            <a href="{{ route('admin.dashboard') }}" style="color: #ef4444; font-size: 12px; font-weight: 600; text-decoration: none;">[ Reset ]</a>
        </div>
    @endif

    {{-- Statistik --}}
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon icon-buku"><i class="fas fa-book"></i></div>
            <div class="stat-label">Total Koleksi Buku</div>
            <div class="stat-value">{{ $totalBuku }}</div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon icon-anggota"><i class="fas fa-user-graduate"></i></div>
            <div class="stat-label">Anggota Terdaftar</div>
            <div class="stat-value">{{ $totalAnggota }}</div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon icon-pinjam"><i class="fas fa-bell"></i></div>
            <div class="stat-label">Menunggu Persetujuan</div>
            <div class="stat-value">{{ $peminjamanPending }}</div>
        </div>
    </div>

    {{-- Tabel Aktivitas Terbaru --}}
    <div class="recent-activity">
        <div class="activity-title">
            <i class="fas fa-history" style="color: #2563eb;"></i> 
            Riwayat Peminjaman
        </div>
        <table>
            <thead>
                <tr>
                    <th style="width: 60px;">NO</th>
                    <th>NAMA ANGGOTA</th>
                    <th>JUDUL BUKU</th>
                    <th>STATUS AKTIVITAS</th>
                    <th>WAKTU</th>
                </tr>
            </thead>
            <tbody>
                @forelse($aktivitasTerbaru as $log)
                <tr>
                    <td style="color: #94a3b8; font-weight: 700;">{{ $loop->iteration }}</td>
                    
                    <td style="font-weight: 700; color: #0f172a;">
                        {{ $log->member->nama ?? ($log->member->user->name ?? 'User') }}
                    </td>
                    
                    <td style="color: #475569;">{{ $log->book->judul ?? 'Buku dihapus' }}</td>
                    
                    <td>
                        @php
                            $status = strtolower($log->status);
                            // Logika badge disesuaikan: Tidak perlu pending/ditolak karena sudah difilter di Controller
                            $badgeClass = ($status === 'dikembalikan') ? 'badge-dikembalikan' : 'badge-disetujui';
                        @endphp
                        <span class="badge {{ $badgeClass }}">
                            {{ $log->status }}
                        </span>
                    </td>
                    
                    <td style="color: #64748b; font-size: 13px;">
                        <i class="far fa-clock" style="margin-right: 5px; font-size: 11px;"></i>
                        {{ $log->created_at->diffForHumans() }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align: center; padding: 80px;">
                        <div style="color: #94a3b8;">
                            <i class="fas fa-inbox" style="font-size: 40px; margin-bottom: 15px; opacity: 0.3;"></i>
                            <p style="font-weight: 500;">Belum ada riwayat aktivitas.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection