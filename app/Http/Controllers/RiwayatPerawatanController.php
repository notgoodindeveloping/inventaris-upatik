<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\RiwayatPerawatan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RiwayatPerawatanController extends Controller
{
    public function index(Request $request): View
    {
        $query = RiwayatPerawatan::with(['barang', 'user']);

        if ($request->filled('status_pengerjaan')) {
            $query->where('status_pengerjaan', $request->input('status_pengerjaan'));
        }

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('jenis_perawatan', 'like', "%{$search}%")
                    ->orWhereHas('barang', function ($b) use ($search) {
                        $b->where('nama_barang', 'like', "%{$search}%")
                            ->orWhere('kode_inventaris', 'like', "%{$search}%");
                    });
            });
        }

        $riwayats = $query->latest('tanggal_perawatan')->paginate(10)->withQueryString();
        $barangs = Barang::orderBy('nama_barang')->get();

        return view('riwayat-perawatan.index', compact('riwayats', 'barangs'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'barang_id' => ['required', 'integer', 'exists:barang,id'],
            'tanggal_perawatan' => ['required', 'date'],
            'jenis_perawatan' => ['required', 'string', 'max:100'],
            'biaya' => ['required', 'numeric', 'min:0'],
            'status_pengerjaan' => ['required', Rule::in(['Menunggu', 'Proses', 'Selesai'])],
            'deskripsi' => ['required', 'string'],
        ]);

        $validated['user_id'] = Auth::id();

        DB::transaction(function () use ($validated) {
            $riwayat = RiwayatPerawatan::create($validated);
            $this->sinkronkanStatusBarang($riwayat->barang, $validated['status_pengerjaan']);
        });

        return redirect()->route('riwayat-perawatan.index')
            ->with('success', 'Catatan riwayat perawatan berhasil disimpan.');
    }

    public function update(Request $request, RiwayatPerawatan $riwayatPerawatan): RedirectResponse
    {
        $validated = $request->validate([
            'barang_id' => ['required', 'integer', 'exists:barang,id'],
            'tanggal_perawatan' => ['required', 'date'],
            'jenis_perawatan' => ['required', 'string', 'max:100'],
            'biaya' => ['required', 'numeric', 'min:0'],
            'status_pengerjaan' => ['required', Rule::in(['Menunggu', 'Proses', 'Selesai'])],
            'deskripsi' => ['required', 'string'],
        ]);

        DB::transaction(function () use ($riwayatPerawatan, $validated) {
            $riwayatPerawatan->update($validated);
            $riwayatPerawatan->load('barang');
            $this->sinkronkanStatusBarang($riwayatPerawatan->barang, $validated['status_pengerjaan']);
        });

        return redirect()->route('riwayat-perawatan.index')
            ->with('success', 'Catatan riwayat perawatan berhasil diperbarui.');
    }

    public function destroy(RiwayatPerawatan $riwayatPerawatan): RedirectResponse
    {
        $riwayatPerawatan->delete();

        return redirect()->route('riwayat-perawatan.index')
            ->with('success', 'Catatan riwayat perawatan berhasil dihapus.');
    }

    private function sinkronkanStatusBarang(?Barang $barang, string $statusPengerjaan): void
    {
        if (!$barang) {
            return;
        }

        if ($statusPengerjaan === 'Proses') {
            $barang->update(['status' => 'Diperbaiki']);
        } elseif ($statusPengerjaan === 'Selesai' && $barang->status === 'Diperbaiki') {
            $barang->update(['status' => 'Tersedia']);
        }
    }
}