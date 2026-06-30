<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Ekstrakurikuler;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function index()
    {
        $siswas = Siswa::with('ekstrakurikulers')->latest()->get();
        return view('siswa.index', compact('siswas'));
    }

    public function create()
    {
        return view('siswa.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required|regex:/^[A-Za-z\s]+$/',
            'last_name' => 'required|regex:/^[A-Za-z\s]+$/',
            'phone' => 'required|numeric',
            'nis' => 'required|numeric|unique:siswas,nis',
            'address' => 'required|string',
            'gender' => 'required|in:L,P',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('photos', 'public');
        }

        Siswa::create($data);

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil ditambahkan');
    }

    public function show(string $id)
    {
        $siswa = Siswa::with('ekstrakurikulers')->findOrFail($id);
        return view('siswa.show', compact('siswa'));
    }

    public function edit(string $id)
    {
        $siswa = Siswa::findOrFail($id);
        $ekskuls = Ekstrakurikuler::all();

        return view('siswa.edit', compact('siswa', 'ekskuls'));
    }

    public function update(Request $request, string $id)
    {
        $siswa = Siswa::findOrFail($id);

        $request->validate([
            'first_name' => 'required|regex:/^[A-Za-z\s]+$/',
            'last_name' => 'required|regex:/^[A-Za-z\s]+$/',
            'phone' => 'required|numeric',
            'nis' => 'required|numeric|unique:siswas,nis,' . $id,
            'address' => 'required|string',
            'gender' => 'required|in:L,P',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('photos', 'public');
        }

        $siswa->update($data);

        $syncData = [];

        if ($request->ekskul) {
            foreach ($request->ekskul as $ekskul_id) {
                $syncData[$ekskul_id] = [
                    'tahun_mulai' => $request->tahun_mulai[$ekskul_id] ?? now()->year
                ];
            }
        }

        $siswa->ekstrakurikulers()->sync($syncData);

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil diupdate');
    }

    public function destroy(string $id)
    {
        $siswa = Siswa::findOrFail($id);
        $siswa->delete();

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil dihapus');
    }
}