<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use Illuminate\Http\Request;

class JurusanController extends Controller
{
    public function index()
    {
        $jurusans = Jurusan::all();

        return view('jurusan.index', compact('jurusans'));
    }

    public function create()
    {
        return view('jurusan.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kode'       => 'required|string|max:20|unique:jurusans,kode',
            'nama'       => 'required|string|max:100',
            'jenjang'    => 'required|in:S1,S2,S3',
            'akreditasi' => 'required|in:Unggul,Terakreditasi',
            'keterangan' => 'nullable|string',
        ]);

        Jurusan::create($data);

        return redirect()->route('jurusan.index')
            ->with('success', 'Data jurusan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $jurusan = Jurusan::findOrFail($id);

        return view('jurusan.edit', compact('jurusan'));
    }

    public function update(Request $request, $id)
    {
        $jurusan = Jurusan::findOrFail($id);

        $data = $request->validate([
            'kode'       => 'required|string|max:20|unique:jurusans,kode,' . $id,
            'nama'       => 'required|string|max:100',
            'jenjang'    => 'required|in:S1,S2,S3',
            'akreditasi' => 'required|in:Unggul,Terakreditasi',
            'keterangan' => 'nullable|string',
        ]);

        $jurusan->update($data);

        return redirect()->route('jurusan.index')
            ->with('success', 'Data jurusan berhasil diubah.');
    }
}