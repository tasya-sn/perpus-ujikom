@extends('layouts.nav')

@section('content')
{{-- Header Section --}}
<div style="margin-bottom: 35px;">
    <h1 style="font-weight: 800; color: #1e293b; margin: 0; font-size: 28px; letter-spacing: -0.5px;">Peminjaman Saya</h1>
    <p style="color: #64748b; font-size: 15px; margin-top: 5px;">Daftar buku yang sedang kamu pinjam dan riwayat pengembalian.</p>
</div>

{{-- Container Tabel --}}
<div style="background: white; padding: 30px; border-radius: 24px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.04);">
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: separate; border-spacing: 0 10px;">
            <thead>
                <tr style="text-align: left; color: #94a3b8; font-size: 11px; text-transform: uppercase; letter-spacing: 1px;">
                    <th style="padding: 12px 20px; width: 60px;">No</th>
                    <th style="padding: 12px 20px;">Judul Buku</th>
                    <th style="padding: 12px 20px;">Pinjam</th>
                    <th style="padding: 12px 20px;">Tanggal Akhir</th>
                    <th style="padding: 12px 20px; text-align: center;">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($myloans as $loan)
                <tr class="table-row" style="background: #ffffff; transition: 0.2s;">
                    {{-- No --}}
                    <td style="padding: 18px 20px; border-radius: 15px 0 0 15px; border-top: 1px solid #f1f5f9; border-bottom: 1px solid #f1f5f9; border-left: 1px solid #f1f5f9; color: #64748b; font-weight: 700;">
                        {{ $loop->iteration }}
                    </td>

                    {{-- Judul Buku --}}
                    <td style="padding: 18px 20px; border-top: 1px solid #f1f5f9; border-bottom: 1px solid #f1f5f9;">
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <div style="width: 38px; height: 38px; background: #eff6ff; border-radius: 10px; display: flex; align-items: center; justify-content: center; color: #3b82f6;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path></svg>
                            </div>
                            <div>
                                <div style="font-weight: 600; color: #1e293b;">{{ $loan->book->judul ?? 'Buku dihapus' }}</div>
                                <div style="font-size: 12px; color: #94a3b8;">{{ $loan->book->penulis ?? '-' }}</div>
                            </div>
                        </div>
                    </td>
                    
                    {{-- Tanggal Pinjam --}}
                    <td style="padding: 18px 20px; color: #475569; border-top: 1px solid #f1f5f9; border-bottom: 1px solid #f1f5f9; font-weight: 500;">
                        {{ $loan->created_at->format('d M Y') }}
                    </td>
                    
                    {{-- Tanggal Akhir (Dikembalikan) --}}
                    <td style="padding: 18px 20px; color: #475569; border-top: 1px solid #f1f5f9; border-bottom: 1px solid #f1f5f9; font-weight: 500;">
                        @if($loan->status == 'kembali')
                            {{ $loan->updated_at->format('d M Y') }}
                        @else
                            <span style="color: #cbd5e1;">-</span>
                        @endif
                    </td>

                    {{-- Status --}}
                    <td style="padding: 18px 20px; text-align: center; border-radius: 0 15px 15px 0; border-top: 1px solid #f1f5f9; border-bottom: 1px solid #f1f5f9; border-right: 1px solid #f1f5f9;">
                        @php
                            $statusColor = [
                                'dipinjam' => ['bg' => '#fef9c3', 'text' => '#854d0e'],
                                'kembali' => ['bg' => '#dcfce7', 'text' => '#166534'],
                                'terlambat' => ['bg' => '#fee2e2', 'text' => '#991b1b']
                            ];
                            $curr = $statusColor[$loan->status] ?? ['bg' => '#f1f5f9', 'text' => '#475569'];
                        @endphp
                        <span style="background: {{ $curr['bg'] }}; color: {{ $curr['text'] }}; padding: 6px 14px; border-radius: 10px; font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px;">
                            {{ $loan->status }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="padding: 60px; text-align: center;">
                        <img src="https://illustrations.popsy.co/slate/reading-book.svg" style="width: 140px; opacity: 0.6; margin-bottom: 20px;"><br>
                        <p style="color: #94a3b8; font-size: 16px;">Kamu belum meminjam buku apapun.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Efek Hover CSS --}}
<style>
    .table-row:hover {
        background-color: #f8fafc !important;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.03);
    }
</style>
@endsection