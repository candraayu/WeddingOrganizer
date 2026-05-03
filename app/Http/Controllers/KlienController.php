<?php

namespace App\Http\Controllers;

use App\Models\Klien;
use Illuminate\Http\Request;

class KlienController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kliens = Klien::latest()->paginate(10);
        return view('kliens.index', compact('kliens'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('kliens.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'namaPengantinPria' => 'required|string|max:100',
            'namaPengantinWanita' => 'required|string|max:100',
            'noHp' => 'required|string|max:20',
            'email' => 'required|email',
            'alamat' => 'required|string',
        ]);

        // Generate kode otomatis: KLI-0001, KLI-0002, ...
        $last = Klien::latest('id')->first();
        $nextId = $last ? $last->id + 1 : 1;
        $kodeKlien= 'KLI-' . str_pad($nextId, 4, '0', STR_PAD_LEFT);

        Klien::create([
            'kodeKlien' => $kodeKlien,
            'namaPengantinPria' => $request->namaPengantinPria,
            'namaPengantinWanita' => $request->namaPengantinWanita,
            'noHp' => $request->noHp,
            'email' => $request->email,
            'alamat' => $request->alamat,
        ]);

        return redirect()->route('kliens.index')->with('success', 'Data klien berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Klien $klien)
    {
        return view('kliens.show', compact('klien'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Klien $klien)
    {
        return view('kliens.edit', compact('klien'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Klien $klien)
    {
        $request->validate([
            'namaPengantinPria' => 'required|string|max:100',
            'namaPengantinWanita' => 'required|string|max:100',
            'noHp' => 'required|string|max:20',
            'email' => 'required|email',
            'alamat' => 'required|string',
        ]);

        $klien->update($request->all());

        return redirect()->route('kliens.index')->with('success', 'Data klien berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Klien $klien)
    {
        $klien->delete();

        return redirect()->route('kliens.index')->with('success', 'Data klien berhasil dihapus!');
    }
}
