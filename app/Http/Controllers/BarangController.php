<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Supplier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class BarangController extends Controller
{
    public function index(Request $request): View
    {
        $query = Barang::with(['kategori', 'supplier', 'user']);

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('nama_barang', 'like', "%{$search}%")
                    ->orWhere('kode_inventaris', 'like', "%{$search}%")
                    ->orWhere('merek', 'like', "%{$search}%")
                    ->orWhere('nomor_seri', 'like', "%{$search}%");
            });
        }

        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->input('kategori_id'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $barangs = $query->latest()->paginate(10)->withQueryString();
        $kategoris = Kategori::orderBy('nama_kategori')->get();

        return view('barang.index', compact('barangs', 'kategoris'));
    }

    public function create(): View
    {
        $kategoris = Kategori::orderBy('nama_kategori')->get();
        $suppliers = Supplier::orderBy('nama_supplier')->get();

        return view('barang.create', compact('kategoris', 'suppliers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kode_inventaris' => ['required', 'string', 'max:50', 'unique:barang,kode_inventaris'],
            'nama_barang' => ['required', 'string', 'max:150'],
            'kategori_id' => ['required', 'integer', 'exists:kategori,id'],
            'supplier_id' => ['nullable', 'integer', 'exists:supplier,id'],
            'merek' => ['required', 'string', 'max:100'],
            'tipe_model' => ['required', 'string', 'max:100'],
            'nomor_seri' => ['nullable', 'string', 'max:100'],
            'tanggal_pembelian' => ['required', 'date'],
            'harga_pembelian' => ['required', 'numeric', 'min:0'],
            'kondisi' => ['required', Rule::in(['Baik', 'Rusak Ringan', 'Rusak Berat'])],
            'status' => ['required', Rule::in(['Tersedia', 'Dipinjam', 'Diperbaiki', 'Dihapuskan'])],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'keterangan' => ['nullable', 'string'],
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('barang', 'public');
        }

        $validated['user_id'] = Auth::id();
        $validated['qr_code'] = route('barang.publik', $validated['kode_inventaris']);

        $barang = Barang::create($validated);

        return redirect()->route('barang.show', $barang)
            ->with('success', 'Data barang dan QR Code berhasil dibuat.');
    }

    public function show(Barang $barang): View
    {
        $barang->load(['kategori', 'supplier', 'user', 'riwayatPerawatan.user']);

        $qrSvg = QrCode::size(220)
            ->margin(1)
            ->generate($barang->qr_code);

        return view('barang.show', compact('barang', 'qrSvg'));
    }

    public function edit(Barang $barang): View
    {
        $kategoris = Kategori::orderBy('nama_kategori')->get();
        $suppliers = Supplier::orderBy('nama_supplier')->get();

        return view('barang.edit', compact('barang', 'kategoris', 'suppliers'));
    }

    public function update(Request $request, Barang $barang): RedirectResponse
    {
        $validated = $request->validate([
            'kode_inventaris' => [
                'required',
                'string',
                'max:50',
                Rule::unique('barang', 'kode_inventaris')->ignore($barang->id),
            ],
            'nama_barang' => ['required', 'string', 'max:150'],
            'kategori_id' => ['required', 'integer', 'exists:kategori,id'],
            'supplier_id' => ['nullable', 'integer', 'exists:supplier,id'],
            'merek' => ['required', 'string', 'max:100'],
            'tipe_model' => ['required', 'string', 'max:100'],
            'nomor_seri' => ['nullable', 'string', 'max:100'],
            'tanggal_pembelian' => ['required', 'date'],
            'harga_pembelian' => ['required', 'numeric', 'min:0'],
            'kondisi' => ['required', Rule::in(['Baik', 'Rusak Ringan', 'Rusak Berat'])],
            'status' => ['required', Rule::in(['Tersedia', 'Dipinjam', 'Diperbaiki', 'Dihapuskan'])],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'keterangan' => ['nullable', 'string'],
        ]);

        if ($request->hasFile('foto')) {
            if ($barang->foto && Storage::disk('public')->exists($barang->foto)) {
                Storage::disk('public')->delete($barang->foto);
            }
            $validated['foto'] = $request->file('foto')->store('barang', 'public');
        }

        // Perbarui payload QR jika kode_inventaris berubah
        $validated['qr_code'] = route('barang.publik', $validated['kode_inventaris']);

        $barang->update($validated);

        return redirect()->route('barang.show', $barang)
            ->with('success', 'Data barang berhasil diperbarui.');
    }

    public function destroy(Barang $barang): RedirectResponse
    {
        if ($barang->foto && Storage::disk('public')->exists($barang->foto)) {
            Storage::disk('public')->delete($barang->foto);
        }

        $barang->delete();

        return redirect()->route('barang.index')
            ->with('success', 'Data barang berhasil dihapus.');
    }

    /**
     * Halaman khusus cetak label QR Code untuk ditempel pada perangkat fisik.
     */
    public function cetakQr(Barang $barang): View
    {
        $qrSvg = QrCode::size(200)
            ->margin(1)
            ->generate($barang->qr_code);

        return view('barang.cetak-qr', compact('barang', 'qrSvg'));
    }

    /**
     * Halaman pemindai kamera QR Code (bisa diakses publik maupun admin).
     */
    public function scan(): View
    {
        return view('barang.scan');
    }

    /**
     * Halaman hasil pemindaian QR Code untuk mengecek detail barang.
     */
    public function cekBarang(string $kode): View
    {
        $barang = Barang::with(['kategori', 'supplier', 'riwayatPerawatan' => function ($q) {
            $q->latest('tanggal_perawatan');
        }])
            ->where('kode_inventaris', $kode)
            ->orWhere('qr_code', $kode)
            ->firstOrFail();

        return view('barang.publik', compact('barang'));
    }
}