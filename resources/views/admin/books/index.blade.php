@extends('layouts.main')

@section('header')
    <div class="search-wrapper">
        <i class="fas fa-search"></i>
        <input type="text" id="globalSearch" placeholder="Cari judul, pengarang, atau kategori..." onkeyup="adminLiveSearch()">
    </div>
@endsection

@section('content')
<div class="header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
    <h2 style="color: #1e293b; font-weight: 700;"><i class="fas fa-book" style="color: #3b82f6;"></i> Data Inventaris Buku</h2>
    <a href="{{ route('buku.create') }}" style="background: #3b82f6; color: white; text-decoration: none; padding: 10px 20px; border-radius: 10px; font-weight: 600; box-shadow: 0 4px 6px -1px rgba(59, 130, 246, 0.3); transition: 0.3s;">
        <i class="fas fa-plus"></i> Tambah Buku
    </a>
</div>

{{-- ALERT SUCCESS --}}
@if(session('success'))
<div id="success-alert" style="background: #dcfce7; color: #15803d; padding: 15px; border-radius: 12px; margin-bottom: 20px; border: 1px solid #bbf7d0; transition: opacity 0.5s ease;">
    <i class="fas fa-check-circle"></i> {{ session('success') }}
</div>
@endif

<div class="card" style="background: white; padding: 25px; border-radius: 15px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); border: 1px solid #f1f5f9;">
    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background: #f8fafc; text-align: left;">
                <th style="padding: 15px; color: #64748b; font-size: 13px; border-radius: 10px 0 0 10px;">NO</th>
                <th style="padding: 15px; color: #64748b; font-size: 13px;">COVER</th>
                <th style="padding: 15px; color: #64748b; font-size: 13px;">INFO BUKU</th>
                <th style="padding: 15px; color: #64748b; font-size: 13px;">KATEGORI</th> {{-- Kolom Baru --}}
                <th style="padding: 15px; color: #64748b; font-size: 13px;">STOK</th>
                <th style="padding: 15px; color: #64748b; font-size: 13px; text-align: center; border-radius: 0 10px 10px 0;">AKSI</th>
            </tr>
        </thead>
        <tbody>
            @forelse($books as $key => $b)
            <tr style="border-bottom: 1px solid #f1f5f9; transition: 0.2s;" onmouseover="this.style.backgroundColor='#fcfcfc'" onmouseout="this.style.backgroundColor='transparent'">
                <td style="padding: 15px; color: #94a3b8;">{{ $key + 1 }}</td>
                
                <td style="padding: 15px;">
                    @if($b->foto)
                        <img src="{{ asset('storage/' . $b->foto) }}" style="width: 50px; height: 70px; object-fit: cover; border-radius: 6px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                    @else
                        <div style="width: 50px; height: 70px; background: #f1f5f9; display: flex; align-items: center; justify-content: center; border-radius: 6px; color: #cbd5e1;">
                            <i class="fas fa-image"></i>
                        </div>
                    @endif
                </td>

                <td style="padding: 15px;">
                    <div style="font-weight: 700; color: #1e293b; font-size: 15px;">{{ $b->judul }}</div>
                    <div style="font-size: 13px; color: #64748b; margin: 4px 0;">
                        <span style="color: #3b82f6; font-weight: 600;">{{ $b->pengarang }}</span> 
                        <span style="margin: 0 5px; color: #cbd5e1;">|</span> 
                        <span style="color: #94a3b8;">{{ $b->tahun_terbit ?? 'Tahun -' }}</span>
                    </div>
                    
                    <button type="button" 
                            data-bs-toggle="modal" 
                            data-bs-target="#detailModal{{ $b->id }}" 
                            style="background: none; border: none; color: #3b82f6; font-size: 12px; font-weight: 700; cursor: pointer; padding: 0; text-decoration: underline;">
                        <i class="fas fa-info-circle"></i> Info Selengkapnya
                    </button>
                </td>

                {{-- KOLOM KATEGORI DI TABEL --}}
                <td style="padding: 15px;">
                    <span style="background: #f1f5f9; color: #475569; padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 600; border: 1px solid #e2e8f0;">
                        {{ $b->category ?? 'Umum' }}
                    </span>
                </td>

                <td style="padding: 15px;">
                    <span style="background: #e0f2fe; color: #0369a1; padding: 5px 12px; border-radius: 20px; font-size: 12px; font-weight: 700;">
                        {{ $b->stok }} eks
                    </span>
                </td>

                <td style="padding: 15px; text-align: center;">
                    <div style="display: flex; gap: 12px; justify-content: center;">
                        <a href="{{ route('buku.edit', $b->id) }}" style="color: #3b82f6; font-size: 18px;" title="Edit"><i class="fas fa-edit"></i></a>
                        <form action="{{ route('buku.destroy', $b->id) }}" method="POST" onsubmit="return confirm('Hapus buku ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" style="background:none; border:none; color:#ef4444; cursor:pointer; font-size:18px;" title="Hapus">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>

            {{-- MODAL DETAIL BUKU (SUDAH ADA KATEGORI) --}}
            <div class="modal fade" id="detailModal{{ $b->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content" style="border-radius: 24px; border: none; overflow: hidden; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25);">
                        <div class="modal-header" style="background: #ffffff; border-bottom: 1px solid #f1f5f9; padding: 20px 30px;">
                            <h5 class="modal-title" style="font-weight: 800; color: #1e293b;">
                                <i class="fas fa-info-circle" style="color: #3b82f6; margin-right: 8px;"></i> Detail Koleksi Buku
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>

                        <div class="modal-body" style="padding: 30px;">
                            <div style="display: flex; gap: 35px; flex-wrap: wrap;">
                                <div style="flex-shrink: 0; margin: 0 auto;">
                                    @if($b->foto)
                                        <img src="{{ asset('storage/' . $b->foto) }}" 
                                             style="width: 200px; height: 280px; object-fit: cover; border-radius: 16px; box-shadow: 0 10px 15px rgba(0,0,0,0.1); border: 4px solid #fff;">
                                    @else
                                        <div style="width: 200px; height: 280px; background: #f8fafc; display: flex; align-items: center; justify-content: center; border-radius: 16px; color: #cbd5e1; border: 2px dashed #e2e8f0;">
                                            <i class="fas fa-image fa-3x"></i>
                                        </div>
                                    @endif
                                </div>

                                <div style="flex: 1; min-width: 300px;">
                                    <h2 style="font-weight: 800; color: #1e293b; margin: 0 0 8px 0; font-size: 24px;">{{ $b->judul }}</h2>
                                    <p style="color: #3b82f6; font-weight: 700; font-size: 18px; margin-bottom: 20px;">{{ $b->pengarang }}</p>

                                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; background: #f8fafc; padding: 20px; border-radius: 16px; border: 1px solid #f1f5f9; margin-bottom: 20px;">
                                        {{-- Kategori --}}
                                        <div style="display: flex; align-items: center; gap: 10px;">
                                            <i class="fas fa-tag" style="color: #3b82f6;"></i>
                                            <div>
                                                <small style="display: block; color: #94a3b8; font-size: 10px; font-weight: 700; text-transform: uppercase;">Kategori</small>
                                                <span style="color: #1e293b; font-weight: 600; font-size: 14px;">{{ $b->category ?? 'Umum' }}</span>
                                            </div>
                                        </div>
                                        {{-- Penerbit --}}
                                        <div style="display: flex; align-items: center; gap: 10px;">
                                            <i class="fas fa-building" style="color: #64748b;"></i>
                                            <div>
                                                <small style="display: block; color: #94a3b8; font-size: 10px; font-weight: 700; text-transform: uppercase;">Penerbit</small>
                                                <span style="color: #1e293b; font-weight: 600; font-size: 14px;">{{ $b->penerbit ?? '-' }}</span>
                                            </div>
                                        </div>
                                        {{-- Tahun --}}
                                        <div style="display: flex; align-items: center; gap: 10px;">
                                            <i class="fas fa-calendar-alt" style="color: #64748b;"></i>
                                            <div>
                                                <small style="display: block; color: #94a3b8; font-size: 10px; font-weight: 700; text-transform: uppercase;">Tahun</small>
                                                <span style="color: #1e293b; font-weight: 600; font-size: 14px;">{{ $b->tahun_terbit ?? '-' }}</span>
                                            </div>
                                        </div>
                                        {{-- Halaman --}}
                                        <div style="display: flex; align-items: center; gap: 10px;">
                                            <i class="fas fa-file-alt" style="color: #64748b;"></i>
                                            <div>
                                                <small style="display: block; color: #94a3b8; font-size: 10px; font-weight: 700; text-transform: uppercase;">Halaman</small>
                                                <span style="color: #1e293b; font-weight: 600; font-size: 14px;">{{ $b->jumlah_halaman }} Hal</span>
                                            </div>
                                        </div>
                                        {{-- Stok --}}
                                        <div style="display: flex; align-items: center; gap: 10px;">
                                            <i class="fas fa-box" style="color: #059669;"></i>
                                            <div>
                                                <small style="display: block; color: #94a3b8; font-size: 10px; font-weight: 700; text-transform: uppercase;">Stok</small>
                                                <span style="color: #059669; font-weight: 700; font-size: 14px;">{{ $b->stok }} Eks</span>
                                            </div>
                                        </div>
                                    </div>

                                    <h6 style="font-weight: 800; color: #1e293b; margin-bottom: 10px;">Deskripsi:</h6>
                                    <div style="font-size: 14px; color: #475569; line-height: 1.7; text-align: justify; max-height: 150px; overflow-y: auto;">
                                        {{ $b->deskripsi ?? 'Tidak ada deskripsi tersedia.' }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <tr>
                <td colspan="6" style="text-align: center; padding: 50px; color: #94a3b8;">
                    <i class="fas fa-folder-open" style="font-size: 40px; display: block; margin-bottom: 10px;"></i>
                    Belum ada data buku.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<script>
    function adminLiveSearch() {
        let input = document.getElementById('globalSearch').value.toLowerCase();
        let rows = document.querySelectorAll('tbody tr');
        rows.forEach(row => {
            if(row.innerText.includes("Belum ada data buku")) return;
            let text = row.innerText.toLowerCase();
            row.style.display = text.includes(input) ? '' : 'none';
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        const alert = document.getElementById('success-alert');
        if (alert) {
            setTimeout(function() {
                alert.style.opacity = '0';
                setTimeout(function() {
                    alert.style.display = 'none';
                }, 500);
            }, 3000);
        }
    });
</script>
@endsection