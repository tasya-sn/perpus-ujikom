@extends('layouts.nav')

@section('content')

<style>
    .btn {
        padding: 5px 12px;
        border-radius: 4px;
        text-decoration: none;
        font-size: 13px;
        border: none;
        cursor: pointer;
        display: inline-block;
    }
    .btn-edit {
        background-color: #f59e0b; /* Orange */
        color: white;
    }
    .btn-edit:hover {
        background-color: #d97706;
    }
    .btn-hapus {
        background-color: #ef4444; /* Merah */
        color: white;
    }
    .btn-hapus:hover {
        background-color: #dc2626;
    }
    .flex-aksi {
        display: flex;
        gap: 5px;
    }
</style>

<h2>Katalog Buku Perpustakaan</h2>

<table border="1" cellpadding="8" cellspacing="0" width="100%">
    <tr>
        <th>No</th>
        <th>Judul Buku</th>
        <th>Penulis</th>
        <th>Stok</th>
        <th>Status</th>
        <th>Aksi</th> 
    </tr>

@php $no = 1; @endphp

@foreach($books as $b)
<tr>
    <td>{{ $no++ }}</td>
    <td>{{ $b->judul }}</td>
    <td>{{ $b->penulis }}</td>
    <td>{{ $b->stok }}</td>
    <td>
        @if($b->stok > 0)
            <span style="color:green;">Tersedia</span>
        @else
            <span style="color:red;">Habis</span>
        @endif
    </td>
    <td>
        <div class="flex-aksi">
            <a href="{{ url('/books/edit/'.$b->id) }}" class="btn btn-edit">Edit</a>

            <form action="{{ url('/books/hapus/'.$b->id) }}" method="POST" onsubmit="admin.history confirm('Yakin ingin menghapus buku ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-hapus">Hapus</button>
            </form>
        </div>
    </td>
</tr>
@endforeach

</table>

@endsection