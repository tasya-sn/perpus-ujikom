@extends('layouts.nav')

@section('content')
<style>
    /* Glassmorphism Effect untuk Modal */
    .modal-overlay { 
        position: fixed; inset: 0; background: rgba(15, 23, 42, 0.6); 
        backdrop-filter: blur(8px); display: none; justify-content: center; 
        align-items: center; z-index: 9999; padding: 20px; 
    }
    .modal-content { 
        background: white; width: 100%; max-width: 500px; border-radius: 24px; 
        position: relative; animation: modalPop 0.3s ease-out; overflow: hidden;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
    }
    @keyframes modalPop { from { transform: translateY(20px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }

    .btn-primary {
        background: #3b82f6; color: white; border: none; padding: 12px 24px; 
        border-radius: 14px; font-weight: 700; cursor: pointer; transition: 0.3s;
        display: inline-flex; align-items: center; gap: 10px; box-shadow: 0 4px 6px -1px rgba(59, 130, 246, 0.3);
    }
    .btn-primary:hover { background: #2563eb; transform: translateY(-2px); }

    .btn-danger {
        background: #ef4444; color: white; border: none; padding: 8px 16px; 
        border-radius: 12px; font-weight: 700; cursor: pointer; transition: 0.3s;
        font-size: 12px;
    }
    .btn-danger:hover { background: #dc2626; transform: scale(1.05); }

    .alert-msg {
        padding: 15px 20px; border-radius: 16px; margin-bottom: 25px; 
        font-weight: 600; font-size: 14px; display: flex; align-items: center; gap: 12px;
    }
</style>

<div style="max-width: 1200px; margin: 0 auto;">
    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert-msg" style="background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0;">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="alert-msg" style="background: #fee2e2; color: #b91c1c; border: 1px solid #fecaca;">
            <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
        </div>
    @endif

    <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 35px;">
        <div>
            <h1 style="font-weight: 800; color: #1e293b; margin: 0; font-size: 28px;">Aktivitas Peminjaman</h1>
            <p style="color: #64748b; font-size: 15px;">Pantau status request dan buku yang sedang kamu pinjam.</p>
        </div>

        <button onclick="openRequestModal()" class="btn-primary">
            <i class="fas fa-plus"></i> Request Pinjam Buku
        </button>
    </div>

    <div style="background: white; padding: 30px; border-radius: 24px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.04);">
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: separate; border-spacing: 0 10px;">
                <thead>
                    <tr style="text-align: left; color: #94a3b8; font-size: 11px; text-transform: uppercase;">
                        <th style="padding: 12px 20px; width: 60px;">No</th>
                        <th style="padding: 12px 20px;">Judul Buku</th>
                        <th style="padding: 12px 20px;">Tgl Request</th>
                        <th style="padding: 12px 20px; text-align: center;">Status & Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    {{-- MENGGUNAKAN $myLoans SESUAI CONTROLLER --}}
                    @forelse($myLoans as $loan)
                    <tr style="background: #ffffff;">
                        <td style="padding: 18px 20px; border-radius: 15px 0 0 15px; border: 1px solid #f1f5f9; border-right: none; color: #64748b; font-weight: 700;">
                            {{ $loop->iteration }}
                        </td>
                        <td style="padding: 18px 20px; border-top: 1px solid #f1f5f9; border-bottom: 1px solid #f1f5f9;">
                            <span style="font-weight: 600; color: #334155;">{{ $loan->book->judul ?? 'Buku Dihapus' }}</span>
                        </td>
                        <td style="padding: 18px 20px; color: #64748b; border-top: 1px solid #f1f5f9; border-bottom: 1px solid #f1f5f9;">
                            {{ $loan->created_at->format('d M Y') }}
                        </td>
                        <td style="padding: 18px 20px; text-align: center; border-radius: 0 15px 15px 0; border: 1px solid #f1f5f9; border-left: none;">
                            
                            @if($loan->status == 'pending')
                                <span style="background: #fff7ed; color: #9a3412; padding: 8px 16px; border-radius: 10px; font-size: 12px; font-weight: 700;">
                                    <i class="fas fa-clock"></i> Menunggu Admin
                                </span>
                            @elseif($loan->status == 'disetujui')
                                <div style="display: flex; flex-direction: column; align-items: center; gap: 8px;">
                                    <span style="background: #f0fdf4; color: #166534; padding: 6px 12px; border-radius: 8px; font-size: 11px; font-weight: 700;">
                                        Sedang Dipinjam
                                    </span>
                                    <form action="{{ route('student.kembalikan', $loan->id) }}" method="POST">
                                        @csrf @method('PUT')
                                        <button type="submit" class="btn-danger" onclick="return confirm('Kembalikan buku ini?')">
                                            Kembalikan
                                        </button>
                                    </form>
                                </div>
                            @elseif($loan->status == 'dikembalikan')
                                <span style="background: #f1f5f9; color: #475569; padding: 8px 16px; border-radius: 10px; font-size: 12px; font-weight: 700;">
                                    Selesai Dikembalikan
                                </span>
                            @elseif($loan->status == 'ditolak')
                                <span style="background: #fef2f2; color: #991b1b; padding: 8px 16px; border-radius: 10px; font-size: 12px; font-weight: 700;">
                                    Ditolak Admin
                                </span>
                            @endif

                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" style="padding: 80px; text-align: center;">
                            <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" width="80" style="opacity: 0.2; margin-bottom: 20px;">
                            <p style="color: #94a3b8; font-weight: 600;">Belum ada aktivitas. Yuk pinjam buku!</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- MODAL REQUEST --}}
<div id="requestModal" class="modal-overlay" onclick="closeRequestModal()">
    <div class="modal-content" onclick="event.stopPropagation()">
        <div style="padding: 25px; border-bottom: 1px solid #f1f5f9; background: #f8fafc;">
            <h2 style="margin: 0; font-size: 18px; color: #1e293b;">Request Pinjam Buku</h2>
            <p style="margin: 5px 0 0 0; font-size: 13px; color: #64748b;">Pilih buku yang tersedia di perpustakaan.</p>
        </div>
        
        <form action="{{ route('pinjam.request') }}" method="POST" style="padding: 25px;">
            @csrf
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 10px; font-size: 13px; font-weight: 700; color: #475569;">Pilih Judul Buku</label>
                
                <input list="bukuList" id="book_choice" placeholder="Ketik judul buku..." 
                    style="width: 100%; padding: 14px; border-radius: 12px; border: 2px solid #e2e8f0; outline: none; font-size: 14px; transition: 0.3s;" 
                    required autocomplete="off">
                
                <datalist id="bukuList">
                    @foreach($availableBooks as $book)
                        <option value="{{ $book->judul }}">Tersedia: {{ $book->stok }} eks</option>
                    @endforeach
                </datalist>

                {{-- Hidden input untuk mengirim ID --}}
                <input type="hidden" name="book_id" id="book_id_hidden">
            </div>

            <div style="display: flex; gap: 12px; margin-top: 30px;">
                <button type="button" onclick="closeRequestModal()" style="flex: 1; padding: 14px; border-radius: 12px; border: 1px solid #e2e8f0; background: white; font-weight: 700; color: #64748b; cursor: pointer;">Batal</button>
                <button type="submit" style="flex: 1; padding: 14px; border-radius: 12px; border: none; background: #3b82f6; color: white; font-weight: 700; cursor: pointer;">Kirim Request</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openRequestModal() { 
        document.getElementById('requestModal').style.display = 'flex'; 
        document.body.style.overflow = 'hidden'; 
    }
    
    function closeRequestModal() { 
        document.getElementById('requestModal').style.display = 'none'; 
        document.body.style.overflow = 'auto'; 
    }

    // Script untuk memetakan Judul dari datalist ke ID tersembunyi
    document.getElementById('book_choice').addEventListener('input', function() {
        var hiddenInput = document.getElementById('book_id_hidden');
        var val = this.value;
        hiddenInput.value = ""; 
        
        @foreach($availableBooks as $book)
            if(val === "{{ $book->judul }}") { 
                hiddenInput.value = "{{ $book->id }}"; 
            }
        @endforeach
    });

    // Menangani fokus border input
    const bookInput = document.getElementById('book_choice');
    bookInput.addEventListener('focus', () => bookInput.style.borderColor = '#3b82f6');
    bookInput.addEventListener('blur', () => bookInput.style.borderColor = '#e2e8f0');
</script>
@endsection