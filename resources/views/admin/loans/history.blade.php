@extends('layouts.main')

@section('content')
<style>
    .page-wrapper { padding: 30px; font-family: 'Inter', sans-serif; }
    .card-box { background: white; padding: 25px; border-radius: 20px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.05); border: 1px solid #f1f5f9; }
    
    .header-flex { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
    .brand-wrapper { display: flex; align-items: center; gap: 12px; }
    
    /* Ikon Check Circle Hijau Sesuai Gambar */
    .brand-icon { font-size: 26px; color: #10b981; } 
    .page-title-text { font-size: 24px; font-weight: 800; color: #1e293b; letter-spacing: -0.5px; }

    .search-box { position: relative; width: 300px; }
    .search-box i { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #94a3b8; }
    .search-box input { width: 100%; padding: 10px 10px 10px 40px; border-radius: 10px; border: 1px solid #e2e8f0; outline: none; transition: 0.3s; }
    .search-box input:focus { border-color: #10b981; box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1); }

    table { width: 100%; border-collapse: separate; border-spacing: 0; }
    th { background: #f8fafc; padding: 15px; text-align: left; color: #94a3b8; font-size: 11px; text-transform: uppercase; border-bottom: 2px solid #edf2f7; }
    td { padding: 18px 15px; color: #475569; font-size: 14px; border-bottom: 1px solid #f1f5f9; }
    
    /* Badge Sukses Hijau */
    .badge-success { background: #f0fdf4; color: #15803d; padding: 6px 14px; border-radius: 20px; font-size: 10px; font-weight: 800; border: 1px solid #86efac; }
</style>

<div class="page-wrapper">
    <div class="header-flex">
        <div class="brand-wrapper">
            <i class="fas fa-check-circle brand-icon"></i>
            <span class="page-title-text">Riwayat Pengembalian</span>
        </div>
        <div class="search-box">
            <i class="fas fa-search"></i>
            {{-- ID id="searchReturn" digunakan oleh script di bawah --}}
            <input type="text" id="searchReturn" placeholder="Cari riwayat..." autocomplete="off">
        </div>
    </div>

    <div class="card-box">
        <div style="overflow-x: auto;">
            <table id="returnTable">
                <thead>
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Siswa</th>
                        <th>Kelas</th>
                        <th>Buku</th>
                        <th>Tanggal Pinjam</th>
                        <th>Tanggal Kembali</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody id="returnBody">
                    @forelse($loansReturned as $index => $loan)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td style="font-weight: 700; color: #1e293b;">{{ $loan->member->nama }}</td>
                        <td>{{ $loan->member->kelas }}</td>
                        <td>{{ $loan->book->judul }}</td>
                        <td>{{ $loan->tanggal_pinjam ? \Carbon\Carbon::parse($loan->tanggal_pinjam)->format('d M Y') : '-' }}</td>
                        <td style="color: #10b981; font-weight: 600;">{{ $loan->tanggal_kembali ? \Carbon\Carbon::parse($loan->tanggal_kembali)->format('d M Y') : '-' }}</td>
                        <td><span class="badge-success">DIKEMBALIKAN</span></td>
                    </tr>
                    @empty
                    <tr id="noData"><td colspan="7" style="text-align:center; padding: 50px; color: #94a3b8;">Belum ada riwayat.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- SCRIPT PENCARIAN OTOMATIS --}}
<script>
document.getElementById('searchReturn').addEventListener('keyup', function() {
    let filter = this.value.toLowerCase();
    let rows = document.querySelectorAll('#returnBody tr:not(#noData)');
    let found = false;

    rows.forEach(row => {
        let text = row.innerText.toLowerCase();
        if (text.includes(filter)) {
            row.style.display = '';
            found = true;
        } else {
            row.style.display = 'none';
        }
    });

    let noDataRow = document.getElementById('noData');
    if (!found) {
        if (!noDataRow) {
            let tr = document.createElement('tr');
            tr.id = 'noData';
            tr.innerHTML = `<td colspan="7" style="text-align:center; padding: 50px; color: #94a3b8;">Data "${this.value}" tidak ditemukan.</td>`;
            document.getElementById('returnBody').appendChild(tr);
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