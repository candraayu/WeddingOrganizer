<?php

namespace App\Http\Controllers;

use App\Models\Pemesanan;
use App\Models\Klien;
use App\Models\Paketwo;
use Illuminate\Http\Request;

class PemesananController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pemesanans = Pemesanan::with(['klien', 'paketwo'])
            ->latest()
            ->paginate(10);

        return view('pemesanans.index', compact('pemesanans'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Generate kode otomatis
        $last = Pemesanan::orderBy('id', 'desc')->first();
        $nextNumber = $last ? $last->id + 1 : 1;
        $kodePemesanan = 'PMS-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

        $kliens = Klien::all();
        $paketwo = Paketwo::all();

        return view('pemesanans.create', compact('kliens', 'paketwo', 'kodePemesanan'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'klien_id' => 'required|exists:kliens,id',
            'paketwo_id' => 'required|exists:paket_w_o_s,id',
            'tanggalAcara' => 'required|date',
            'lokasiAcara' => 'required|string|max:255',
            'status' => 'required|in:pending,confirmed,canceled,done',
        ]);

        // Generate kode otomatis
        $last = Pemesanan::orderBy('id', 'desc')->first();
        $nextNumber = $last ? $last->id + 1 : 1;
        $kodePemesanan = 'PMS-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

        Pemesanan::create([
            'kodePemesanan' => $kodePemesanan,
            'klien_id' => $request->klien_id,
            'paketwo_id' => $request->paketwo_id,
            'tanggalAcara' => $request->tanggalAcara,
            'lokasiAcara' => $request->lokasiAcara,
            'status' => $request->status,
        ]);

        return redirect()->route('pemesanans.index')
            ->with('success', 'Pemesanan berhasil dibuat.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Pemesanan $pemesanan)
    {
        $pemesanan->load(['klien', 'paketwo']);

        return view('pemesanans.show', compact('pemesanan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pemesanan $pemesanan)
    {
        $kliens = Klien::all();
        $paketwo = Paketwo::all();

        return view('pemesanans.edit', compact('pemesanan', 'kliens', 'paketwo'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pemesanan $pemesanan)
    {
        $request->validate([
            'kodePemesanan' => 'required|unique:pemesanans,kodePemesanan,' . $pemesanan->id,
            'klien_id' => 'required|exists:kliens,id',
            'paketwo_id' => 'required|exists:paket_w_o_s,id',
            'tanggalAcara' => 'required|date',
            'lokasiAcara' => 'required|string|max:255',
            'status' => 'required|in:pending,confirmed,canceled,done',
        ]);

        $pemesanan->update($request->all());

        return redirect()->route('pemesanans.index')
            ->with('success', 'Pemesanan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pemesanan $pemesanan)
    {
        $pemesanan->delete();

        return redirect()->route('pemesanans.index')
            ->with('success', 'Pemesanan berhasil dihapus.');
    }
}
