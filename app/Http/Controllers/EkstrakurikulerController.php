<?php

namespace App\Http\Controllers;

use App\Models\Ekstrakurikuler;
use Illuminate\Http\Request;

class EkstrakurikulerController extends Controller
{
    public function index()
    {
        $ekskuls = Ekstrakurikuler::latest()->get();
        return view('ekstrakurikuler.index', compact('ekskuls'));
    }

    public function create()
    {
        return view('ekstrakurikuler.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|regex:/^[A-Za-z\s]+$/',
            'penanggung_jawab' => 'required|string|regex:/^[A-Za-z\s]+$/',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        Ekstrakurikuler::create($request->all());

        return redirect()->route('ekstrakurikuler.index')->with('success', 'Berhasil tambah ekskul');
    }

    public function edit($id)
    {
        $ekskul = Ekstrakurikuler::findOrFail($id);
        return view('ekstrakurikuler.edit', compact('ekskul'));
    }

    public function update(Request $request, $id)
    {
        $ekskul = Ekstrakurikuler::findOrFail($id);

        $request->validate([
            'name' => 'required|string|regex:/^[A-Za-z\s]+$/',
            'penanggung_jawab' => 'required|string|regex:/^[A-Za-z\s]+$/',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        $ekskul->update($request->all());

        return redirect()->route('ekstrakurikuler.index')->with('success', 'Berhasil update');
    }

    public function destroy($id)
    {
        Ekstrakurikuler::findOrFail($id)->delete();
        return redirect()->route('ekstrakurikuler.index')->with('success', 'Berhasil hapus');
    }
}