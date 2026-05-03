<?php

namespace App\Http\Controllers;

use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VendorController extends Controller
{
    /**
     * Generate kode vendor otomatis seperti VND-001, VND-002, dst.
     */
    private function generateKodeVendor()
    {
        $lastVendor = Vendor::latest()->first();

        if (!$lastVendor) {
            return 'VND-001';
        }

        $number = intval(substr($lastVendor->kodeVendor, 4)) + 1;

        return 'VND-' . str_pad($number, 3, '0', STR_PAD_LEFT);
    }

    /**
     * Menampilkan semua vendor + search + filter kategori.
     */
    public function index(Request $request)
    {
        $query = Vendor::query();

        // SEARCH (dibungkus supaya OR tidak merusak filter)
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('namaVendor', 'like', '%' . $request->search . '%')
                    ->orWhere('kategoriVendor', 'like', '%' . $request->search . '%')
                    ->orWhere('kodeVendor', 'like', '%' . $request->search . '%');
            });
        }

        // FILTER KATEGORI
        if ($request->filled('kategoriVendor')) {
            $query->where('kategoriVendor', $request->kategoriVendor);
        }

        $vendors = $query->paginate(10);

        return view('vendors.index', compact('vendors'));
    }

    /**
     * Halaman tambah vendor.
     */
    public function create()
    {
        return view('vendors.create');
    }

    /**
     * Menyimpan vendor baru ke database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'gambar'        => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'namaVendor'    => 'required|string|max:100',
            'kategoriVendor' => 'required|string|max:50',
            'kontak'        => 'required|string|max:20',
            'alamat'        => 'required|string|max:255',
        ]);

        // Generate kode otomatis
        $validated['kodeVendor'] = $this->generateKodeVendor();

        // Upload gambar
        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('vendors', 'public');
        }

        Vendor::create($validated);

        return redirect()->route('vendors.index')->with('success', 'Vendor berhasil ditambahkan!');
    }

    /**
     * Detail vendor.
     */
    public function show(Vendor $vendor)
    {
        return view('vendors.show', compact('vendor'));
    }

    /**
     * Halaman edit vendor.
     */
    public function edit(Vendor $vendor)
    {
        return view('vendors.edit', compact('vendor'));
    }

    /**
     * Update vendor.
     */
    public function update(Request $request, Vendor $vendor)
    {
        $validated = $request->validate([
            'gambar'        => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'namaVendor'    => 'required|string|max:100',
            'kategoriVendor' => 'required|string|max:50',
            'kontak'        => 'required|string|max:20',
            'alamat'        => 'required|string|max:255',
        ]);

        // Upload gambar baru
        if ($request->hasFile('gambar')) {

            // Hapus gambar lama
            if ($vendor->gambar && Storage::disk('public')->exists($vendor->gambar)) {
                Storage::disk('public')->delete($vendor->gambar);
            }

            $validated['gambar'] = $request->file('gambar')->store('vendors', 'public');
        }

        $vendor->update($validated);

        return redirect()->route('vendors.index')->with('success', 'Vendor berhasil diperbarui!');
    }

    /**
     * Hapus vendor.
     */
    public function destroy(Vendor $vendor)
    {
        // Hapus gambar
        if ($vendor->gambar && Storage::disk('public')->exists($vendor->gambar)) {
            Storage::disk('public')->delete($vendor->gambar);
        }

        $vendor->delete();

        return redirect()->route('vendors.index')->with('success', 'Vendor berhasil dihapus!');
    }
}
