@extends('layouts.main')

@section('content')
<style>
    .page-wrapper { padding: 30px; font-family: 'Inter', sans-serif; }
    .card-box { background: white; padding: 25px; border-radius: 20px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.05); border: 1px solid #f1f5f9; margin-bottom: 25px; }
    .page-header-flex { display: flex; align-items: center; justify-content: space-between; margin-bottom: 25px; }
    .brand-wrapper { display: flex; align-items: center; gap: 12px; }
    .brand-icon { font-size: 26px; color: #3b82f6; } 
    .page-title-text { font-size: 24px; font-weight: 800; color: #1e293b; letter-spacing: -0.5px; }
    
    .search-input-wrapper { position: relative; width: 350px; }
    .search-input-wrapper i { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #94a3b8; }
    .search-input { width: 100%; padding: 12px 12px 12px 45px; border-radius: 12px; border: 1px solid #e2e8f0; outline: none; background: white; transition: 0.3s; }
    .search-input:focus { border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1); }

    table { width: 100%; border-collapse: separate; border-spacing: 0; }
    th { background: #f8fafc; padding: 15px; text-align: left; color: #94a3b8; font-size: 11px; text-transform: uppercase; border-bottom: 2px solid #edf2f7; }
    td { padding: 18px 15px; color: #475569; font-size: 14px; border-bottom: 1px solid #f1f5f9; }

    /* Tombol Aksi */
    .btn-action { padding: 8px 16px; border-radius: 10px; font-size: 11px; font-weight: 700; transition: 0.2s; cursor: pointer; border: none; color: white; text-transform: uppercase; }
    .btn-approve { background: #10b981; }
    .btn-approve:hover { background: #059669; transform: translateY(-2px); }
    .btn-reject { background: #ef4444; }
    .btn-reject:hover { background: #dc2626; transform: translateY(-2px); }

    .status-badge { padding: 5px 12px; border-radius: 20px; font-size: 11px; font-weight: 700; }
    .status-disetujui { background: #dcfce7; color: #166534; }
    .status-ditolak { background: #fee2e2; color: #991b1b; }
    .status-pending { background: #fef3c7; color: #92400e; }
</style>

<div class="page-wrapper">
    <div class="page-header-flex">
        <div class="brand-wrapper">
            <i class="fas fa-hand-holding-heart brand-icon"></i> 
            <span class="page-title-text">Persetujuan Pinjaman</span>
        </div>
        <div class="search-input-wrapper">
            <i class="fas fa-search"></i>
            <input type="text" class="search-input" id="searchInput" placeholder="Cari nama, kelas, atau buku..." autocomplete="off">
        </div>
    </div>

    @if(session('success'))
        <div style="background: #dcfce7; color: #166534; padding: 15px; border-radius: 12px; margin-bottom: 20px; font-weight: 600;">
            {{ session('success') }}
        </div>
    @endif

    <div class="card-box">
        <div style="overflow-x: auto;">
            <table id="loanTable">
                <thead>
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Siswa</th>
                        <th>Kelas</th>
                        <th>Buku</th>
                        <th style="text-align: center;">Aksi Persetujuan</th>
                    </tr>
                </thead>
                <tbody id="loanBody">
                    @forelse($peminjamanAktif as $index => $loan)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td style="font-weight: 700; color: #1e293b;">{{ $loan->member->nama }}</td>
                        <td>{{ $loan->member->kelas }}</td>
                        <td>{{ $loan->book->judul }}</td>
                        <td>
                            <div style="display: flex; justify-content: center; gap: 10px;">
                                @if($loan->status == 'pending')
                                    {{-- Tombol Setujui --}}
                                    <form action="{{ route('admin.loans.approve', $loan->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn-action btn-approve">Setujui</button>
                                    </form>

                                    {{-- Tombol Tolak --}}
                                    <form action="{{ route('admin.loans.reject', $loan->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn-action btn-reject" onclick="return confirm('Tolak permintaan pinjam ini?')">Tolak</button>
                                    </form>
                                @else
                                    {{-- Jika sudah diproses, tampilkan badge saja --}}
                                    <span class="status-badge {{ $loan->status == 'disetujui' ? 'status-disetujui' : 'status-ditolak' }}">
                                        {{ strtoupper($loan->status) }}
                                    </span>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr id="noData"><td colspan="5" style="text-align:center; padding: 40px; color: #94a3b8;">Tidak ada permintaan peminjaman.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.getElementById('searchInput').addEventListener('keyup', function() {
    let filter = this.value.toLowerCase();
    let rows = document.querySelectorAll('#loanBody tr:not(#noData)');
    let hasData = false;

    rows.forEach(row => {
        let text = row.innerText.toLowerCase();
        if (text.includes(filter)) {
            row.style.display = '';
            hasData = true;
        } else {
            row.style.display = 'none';
        }
    });

    let noDataRow = document.getElementById('noData');
    if (!hasData) {
        if (!noDataRow) {
            let tr = document.createElement('tr');
            tr.id = 'noData';
            tr.innerHTML = `<td colspan="5" style="text-align:center; padding: 40px; color: #94a3b8;">Data "${this.value}" tidak ditemukan.</td>`;
            document.getElementById('loanBody').appendChild(tr);
        } else {
            noDataRow.style.display = '';
            noDataRow.querySelector('td').innerText = `Data "${this.value}" tidak ditemukan.`;
        }
    } else if (noDataRow) {
        noDataRow.style.display = 'none';
    }
});
</script>
@endsection