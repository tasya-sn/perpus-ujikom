<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;

class MemberController extends Controller
{

    // ADMIN: tampilkan semua anggota
    public function index()
    {
        $members = Member::all();
        return view('admin.member.index', compact('members'));
    }

    // ADMIN: form tambah anggota
    public function create()
    {
        return view('admin.member.create');
    }

    // ADMIN: simpan data baru
    public function store(Request $request)
    {
        $request->validate([
            'nis'   => 'required|unique:members,nis',
            'nama'  => 'required',
            'kelas' => 'required',
            'no_hp' => 'required',
        ]);

        Member::create($request->all());

        return redirect()
            ->route('admin.member')
            ->with('success', 'Anggota berhasil ditambah!');
    }

    // ADMIN: form edit
    public function edit($id)
    {
        $member = Member::findOrFail($id);
        return view('admin.member.edit', compact('member'));
    }

    // ADMIN: update data
    public function update(Request $request, $id)
    {
        $member = Member::findOrFail($id);

        $request->validate([
            'nis'   => 'required|unique:members,nis,' . $id,
            'nama'  => 'required',
            'kelas' => 'required',
            'no_hp' => 'required',
        ]);

        $member->update($request->all());

        return redirect()
            ->route('admin.member')
            ->with('success', 'Anggota berhasil diupdate!');
    }

    // ADMIN: hapus data
    public function destroy($id)
    {
        $member = Member::findOrFail($id);
        $member->delete();

        return redirect()
            ->route('admin.member')
            ->with('success', 'Anggota berhasil dihapus!');
    }


}