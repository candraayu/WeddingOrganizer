<?php

namespace App\Http\Controllers;

use App\Models\PemesananVendor;
use App\Models\Pemesanan;
use App\Models\Vendor;
use Illuminate\Http\Request;

class PemesananVendorController extends Controller
{
    public function index()
    {
        $data = PemesananVendor::with(['pemesanan', 'vendor'])
            ->latest()
            ->paginate(10);

        return view('pemesananVendors.index', compact('data'));
    }

    public function create()
    {
        $last = PemesananVendor::orderBy('id', 'desc')->first();
        $nextNumber = $last
            ? ((int) substr($last->kodePemesananVendor, -4)) + 1
            : 1;

        $kodePemesananVendor = 'PV-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

        $pemesanans = Pemesanan::all();
        $vendors = Vendor::all();

        return view(
            'pemesananVendors.create',
            compact('pemesanans', 'vendors', 'kodePemesananVendor')
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'pemesanan_id' => 'required|exists:pemesanans,id',
            'vendor_id'    => 'required|exists:vendors,id',
            'catatan'      => 'required|string',
        ]);

        $last = PemesananVendor::orderBy('id', 'desc')->first();
        $nextNumber = $last
            ? ((int) substr($last->kodePemesananVendor, -4)) + 1
            : 1;

        $kodePemesananVendor = 'PV-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

        PemesananVendor::create([
            'pemesanan_id' => $request->pemesanan_id,
            'vendor_id'    => $request->vendor_id,
            'kodePemesananVendor' => $kodePemesananVendor,
            'catatan'      => $request->catatan,
        ]);

        return redirect()
            ->route('pemesananVendors.index')
            ->with('success', 'Pemesanan Vendor berhasil ditambahkan.');
    }

    public function show(PemesananVendor $pemesananVendor)
    {
        return view(
            'pemesananVendors.show',
            compact('pemesananVendor')
        );
    }

    public function edit(PemesananVendor $pemesananVendor)
    {
        $pemesanans = Pemesanan::all();
        $vendors = Vendor::all();

        return view(
            'pemesananVendors.edit',
            compact('pemesananVendor', 'pemesanans', 'vendors')
        );
    }

    public function update(Request $request, PemesananVendor $pemesananVendor)
    {
        $request->validate([
            'pemesanan_id' => 'required|exists:pemesanans,id',
            'vendor_id'    => 'required|exists:vendors,id',
            'catatan'      => 'required|string',
        ]);

        $pemesananVendor->update($request->only([
            'pemesanan_id',
            'vendor_id',
            'catatan'
        ]));

        return redirect()
            ->route('pemesananVendors.index')
            ->with('success', 'Data berhasil diperbarui.');
    }

    public function destroy(PemesananVendor $pemesananVendor)
    {
        $pemesananVendor->delete();

        return redirect()
            ->route('pemesananVendors.index')
            ->with('success', 'Data berhasil dihapus.');
    }
}
