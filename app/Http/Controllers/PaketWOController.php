<?php

namespace App\Http\Controllers;

use App\Models\PaketWO;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PaketWOController extends Controller
{
    public function index()
    {
        $paketwos = PaketWO::latest()->paginate(10);
        return view('paketwos.index', compact('paketwos'));
    }

    public function create()
    {
        return view('paketwos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'namaPaket' => 'required|string|max:100',
            'harga' => 'required|numeric',
            'deskripsi' => 'required',
            'gambar' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $last = PaketWO::latest('id')->first();
        $nextId = $last ? $last->id + 1 : 1;
        $kodePaket = 'PKT-' . str_pad($nextId, 4, '0', STR_PAD_LEFT);

        $gambarPath = $request->file('gambar')->store('paketwo', 'public');

        PaketWO::create([
            'kodePaket' => $kodePaket,
            'namaPaket' => $request->namaPaket,
            'harga'     => $request->harga,
            'deskripsi' => $request->deskripsi,
            'gambar'    => $gambarPath,
        ]);

        return redirect()->route('paketwos.index')->with('success', 'Paket berhasil ditambahkan!');
    }

    public function show(PaketWO $paketwo)
    {
        return view('paketwos.show', ['paketWO' => $paketwo]);
    }

    public function edit(PaketWO $paketwo)
    {
        return view('paketwos.edit', ['paketWO' => $paketwo]);
    }

    public function update(Request $request, PaketWO $paketwo)
    {
        $request->validate([
            'namaPaket' => 'required|string|max:100',
            'harga' => 'required|numeric',
            'deskripsi' => 'required',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only(['namaPaket', 'harga', 'deskripsi']);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('paketwo', 'public');
        }

        $paketwo->update($data);

        return redirect()->route('paketwos.index')->with('success', 'Paket berhasil diperbarui!');
    }

    public function destroy(PaketWO $paketwo)
    {
        if (!empty($paketwo->gambar)) {
            $path = trim($paketwo->gambar);
            if (Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }
        }

        $paketwo->delete();

        return redirect()->route('paketwos.index')
            ->with('success', 'Paket berhasil dihapus!');
    }
}
