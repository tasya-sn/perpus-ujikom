@extends('layouts.nav')

@section('content')
<style>
    /* Styling Modal Detail */
    .modal-overlay { 
        position: fixed; inset: 0; background: rgba(15, 23, 42, 0.6); 
        backdrop-filter: blur(8px); display: none; justify-content: center; 
        align-items: center; z-index: 9999; padding: 20px; 
    }
    .modal-content { 
        background: white; width: 100%; max-width: 850px; border-radius: 28px; 
        position: relative; animation: modalPop 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); 
        overflow: hidden; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); 
    }
    @keyframes modalPop { from { transform: scale(0.9); opacity: 0; } to { transform: scale(1); opacity: 1; } }
    
    .info-container { display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px; background: #f8fafc; padding: 20px; border-radius: 20px; margin: 20px 0; }
    .info-box { display: flex; align-items: center; gap: 12px; }
    .info-icon-wrapper { width: 38px; height: 38px; background: white; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #64748b; font-size: 14px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); }
    .info-text-label { font-size: 11px; color: #94a3b8; text-transform: uppercase; font-weight: 800; letter-spacing: 0.5px; display: block; }
    .info-text-value { font-size: 14px; color: #1e293b; font-weight: 700; }

    .book-card:hover { transform: translateY(-10px); }

    .alert-container {
        animation: modalPop 0.3s ease;
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 16px 20px;
        border-radius: 16px;
        margin-bottom: 25px;
        font-weight: 600;
        font-size: 14px;
        border: 1px solid;
    }
</style>

{{-- ALERT SYSTEM --}}
<div style="max-width: 1200px; margin: 0 auto;">
    @if(session('error'))
        <div class="alert-container" style="background: #fee2e2; color: #b91c1c; border-color: #fecaca;">
            <i class="fas fa-exclamation-circle"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    @if(session('success'))
        <div class="alert-container" style="background: #dcfce7; color: #15803d; border-color: #bbf7d0;">
            <i class="fas fa-check-circle"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif
</div>

{{-- HEADER & SEARCH BAR --}}
<div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 30px; flex-wrap: wrap; gap: 20px;">
    <div>
        <h1 style="font-weight: 800; color: #1e293b; margin: 0; font-size: 28px;">Katalog Buku</h1>
        <p style="color: #64748b; font-size: 14px;">Eksplorasi koleksi buku terbaru dan temukan bacaan favoritmu.</p>
    </div>

    <div style="position: relative; width: 100%; max-width: 400px;">
        <i class="fas fa-search" style="position: absolute; left: 18px; top: 50%; transform: translateY(-50%); color: #94a3b8;"></i>
        <input type="text" id="searchKatalog" placeholder="Cari judul buku atau pengarang..." 
               style="width: 100%; padding: 14px 15px 14px 50px; border-radius: 18px; border: 1px solid #e2e8f0; outline: none; transition: 0.3s; background: white; font-size: 14px; box-shadow: 0 2px 10px rgba(0,0,0,0.02);">
    </div>
</div>

{{-- GRID BUKU --}}
<div id="bookGrid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 30px;">
    @forelse($books as $book)
    <div class="book-card" data-judul="{{ strtolower($book->judul) }}" data-pengarang="{{ strtolower($book->pengarang) }}" 
         style="background: white; border-radius: 24px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.04); border: 1px solid #f1f5f9; transition: 0.4s; display: flex; flex-direction: column;">
        
        <div onclick="openBookDetail({{ json_encode($book) }})" 
             style="position: relative; width: 100%; height: 380px; background: #f8fafc; overflow: hidden; cursor: pointer;">
            
            @if($book->foto)
                <img src="{{ asset('storage/' . $book->foto) }}" 
                     style="width: 100%; height: 100%; object-fit: cover; transition: 0.5s;"
                     onmouseover="this.style.transform='scale(1.05)'" 
                     onmouseout="this.style.transform='scale(1)'">
            @else
                <div style="width: 100%; height: 100%; background: #f1f5f9; display: flex; align-items: center; justify-content: center; color: #cbd5e1;">
                    <i class="fas fa-image fa-3x"></i>
                </div>
            @endif
            
            <div style="position: absolute; top: 15px; right: 15px;">
                <span style="background: {{ $book->stok > 0 ? '#10b981' : '#ef4444' }}; color: white; padding: 6px 14px; border-radius: 30px; font-size: 11px; font-weight: 800; backdrop-filter: blur(8px);">
                    {{ $book->stok > 0 ? 'TERSEDIA' : 'HABIS' }}
                </span>
            </div>
        </div>

        <div style="padding: 22px; flex-grow: 1; display: flex; flex-direction: column;">
            <h4 style="margin: 0; font-size: 18px; color: #1e293b; font-weight: 800; line-height: 1.4;">{{ $book->judul }}</h4>
            <p style="color: #3b82f6; font-size: 14px; margin: 6px 0 18px; font-weight: 600;">{{ $book->pengarang }}</p>

            {{-- CUMA ADA TOMBOL INFO SELENGKAPNYA DI SINI --}}
            <button onclick="openBookDetail({{ json_encode($book) }})" 
                    style="width: 100%; background: #3b82f6; color: white; border: none; padding: 14px; border-radius: 14px; font-weight: 700; cursor: pointer; transition: 0.3s; display: flex; justify-content: center; align-items: center; gap: 8px;">
                <i class="fas fa-info-circle"></i> Info Selengkapnya
            </button>
        </div>
    </div>
    @empty
    <div id="noCollection" style="grid-column: 1 / -1; text-align: center; padding: 100px 20px;">
        <i class="fas fa-book-open fa-5x" style="color: #cbd5e1; margin-bottom: 25px;"></i>
        <h3 style="color: #475569; font-weight: 800;">Belum Ada Koleksi</h3>
    </div>
    @endforelse
</div>

{{-- MODAL DETAIL --}}
<div id="modalDetail" class="modal-overlay" onclick="closeBookDetail()">
    <div class="modal-content" onclick="event.stopPropagation()">
        <div style="padding: 25px 30px; border-bottom: 1px solid #f1f5f9; display: flex; justify-content: space-between; align-items: center;">
            <div style="display: flex; align-items: center; gap: 15px;">
                <div style="width: 40px; height: 40px; background: #eff6ff; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #3b82f6;">
                    <i class="fas fa-info-circle"></i>
                </div>
                <h2 style="margin: 0; font-size: 18px; color: #1e293b; font-weight: 800;">Detail Koleksi Buku</h2>
            </div>
            <button onclick="closeBookDetail()" style="background: #f1f5f9; border: none; width: 35px; height: 35px; border-radius: 10px; color: #94a3b8; cursor: pointer;"><i class="fas fa-times"></i></button>
        </div>

        <div style="padding: 35px; display: flex; gap: 40px; flex-wrap: wrap;">
            <img id="m-foto" src="" style="width: 250px; height: 360px; object-fit: cover; border-radius: 20px; box-shadow: 0 15px 30px rgba(0,0,0,0.1);">
            
            <div style="flex: 1; min-width: 300px;">
                <h1 id="m-judul" style="margin: 0; font-size: 26px; color: #1e293b; font-weight: 800; line-height: 1.3;"></h1>
                <p id="m-pengarang" style="color: #3b82f6; font-size: 16px; font-weight: 700; margin: 10px 0 25px;"></p>

                <div class="info-container">
                    <div class="info-box">
                        <div class="info-icon-wrapper"><i class="fas fa-building"></i></div>
                        <div><span class="info-text-label">Penerbit</span><span id="m-penerbit" class="info-text-value"></span></div>
                    </div>
                    <div class="info-box">
                        <div class="info-icon-wrapper"><i class="fas fa-calendar"></i></div>
                        <div><span class="info-text-label">Tahun</span><span id="m-tahun" class="info-text-value"></span></div>
                    </div>
                    <div class="info-box">
                        <div class="info-icon-wrapper"><i class="fas fa-file-alt"></i></div>
                        <div><span class="info-text-label">Halaman</span><span id="m-halaman" class="info-text-value"></span></div>
                    </div>
                    <div class="info-box">
                        <div class="info-icon-wrapper"><i class="fas fa-box" style="color: #10b981;"></i></div>
                        <div><span class="info-text-label">Stok</span><span id="m-stok" class="info-text-value" style="color: #10b981;"></span></div>
                    </div>
                    <div class="info-box">
                        <div class="info-icon-wrapper"><i class="fas fa-tag" style="color: #3b82f6;"></i></div>
                        <div><span class="info-text-label">Kategori</span><span id="m-kategori" class="info-text-value"></span></div>
                    </div>
                </div>

                <h4 style="font-size: 15px; color: #1e293b; font-weight: 800; margin: 25px 0 10px;">Deskripsi:</h4>
                <p id="m-deskripsi" style="font-size: 14px; color: #64748b; line-height: 1.8; text-align: justify; margin: 0;"></p>
            </div>
        </div>

        <div style="padding: 20px 35px; background: #f8fafc; display: flex; justify-content: flex-end;">
            <button onclick="closeBookDetail()" style="padding: 12px 30px; border-radius: 14px; background: #64748b; color: white; border: none; font-weight: 700; cursor: pointer;">Tutup</button>
        </div>
    </div>
</div>

<script>
    function openBookDetail(book) {
        document.getElementById('m-judul').innerText = book.judul;
        document.getElementById('m-pengarang').innerText = book.pengarang;
        document.getElementById('m-penerbit').innerText = book.penerbit || 'Penerbit -';
        document.getElementById('m-tahun').innerText = book.tahun_terbit || '-';
        document.getElementById('m-halaman').innerText = (book.jumlah_halaman || 0) + ' Hal.';
        document.getElementById('m-stok').innerText = book.stok + ' Eks';
        document.getElementById('m-deskripsi').innerText = book.deskripsi || 'Tidak ada deskripsi untuk buku ini.';
        document.getElementById('m-kategori').innerText = book.category || 'umum';
        
        if(book.foto) {
            document.getElementById('m-foto').src = "{{ asset('storage') }}/" + book.foto;
            document.getElementById('m-foto').style.display = 'block';
        } else {
            document.getElementById('m-foto').src = "https://via.placeholder.com/250x360?text=No+Cover";
            document.getElementById('m-foto').style.display = 'block'; 
        }
        
        document.getElementById('modalDetail').style.display = 'flex';
        document.body.style.overflow = 'hidden'; 
    }

    function closeBookDetail() {
        document.getElementById('modalDetail').style.display = 'none';
        document.body.style.overflow = 'auto'; 
    }

    // SEARCH LOGIC
    document.getElementById('searchKatalog').addEventListener('keyup', function() {
        let filter = this.value.toLowerCase();
        let cards = document.querySelectorAll('.book-card');
        let anyFound = false;

        cards.forEach(card => {
            let judul = card.getAttribute('data-judul');
            let pengarang = card.getAttribute('data-pengarang');
            if (judul.includes(filter) || pengarang.includes(filter)) {
                card.style.display = 'flex';
                anyFound = true;
            } else {
                card.style.display = 'none';
            }
        });

        document.getElementById('bookGrid').style.display = anyFound ? 'grid' : 'none';
    });
</script>
@endsection