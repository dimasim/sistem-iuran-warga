<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Iuran;
use App\Models\Warga;

class IuranController extends Controller
{
    public function index()
    {
        $iuran = Iuran::with('warga')->get();
        return response()->json([
            'data' => $iuran
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_warga' => 'required|exists:warga,id',
            'bulan' => 'required|string',
            'jumlah_iuran' => 'required|integer',
            'status' => 'required|in:pending,selesai'
        ]);

        $iuran = Iuran::create($validated);

        return response()->json([
            'message' => 'Data iuran berhasil ditambahkan',
            'data' => $iuran->load('warga')
        ], 201);
    }

    public function show($id)
    {
        $iuran = Iuran::with('warga')->find($id);

        if (!$iuran) {
            return response()->json(['message' => 'Data iuran tidak ditemukan'], 404);
        }

        return response()->json($iuran);
    }

    public function update(Request $request, $id)
    {
        $iuran = Iuran::find($id);

        if (!$iuran) {
            return response()->json(['message' => 'Data iuran tidak ditemukan'], 404);
        }

        $validated = $request->validate([
            'id_warga' => 'sometimes|required|exists:warga,id',
            'bulan' => 'sometimes|required|string',
            'jumlah_iuran' => 'sometimes|required|integer',
            'status' => 'sometimes|required|in:pending,selesai'
        ]);

        $iuran->update($validated);

        return response()->json([
            'message' => 'Data iuran berhasil diperbarui',
            'data' => $iuran->load('warga')
        ]);
    }

    public function destroy($id)
    {
        $iuran = Iuran::find($id);

        if (!$iuran) {
            return response()->json(['message' => 'Data iuran tidak ditemukan'], 404);
        }

        $iuran->delete();

        return response()->json([
            'message' => 'Data iuran berhasil dihapus'
        ]);
    }

    public function tunggakan($tahun)
    {
        // Ambil warga yang memiliki tunggakan (status pending) pada tahun terkait
        $wargaWithTunggakan = Warga::whereHas('iuran', function ($query) use ($tahun) {
            $query->where('status', 'pending')
                  ->where('bulan', 'like', $tahun . '%');
        })->with(['iuran' => function ($query) use ($tahun) {
            $query->where('status', 'pending')
                  ->where('bulan', 'like', $tahun . '%');
        }])->get();

        $data = $wargaWithTunggakan->map(function ($w) {
            $totalTunggakan = $w->iuran->sum('jumlah_iuran');
            $detailTunggakan = $w->iuran->map(function ($i) {
                // Ambil YYYY-MM
                return substr($i->bulan, 0, 7);
            })->values()->all();

            return [
                'id_warga' => $w->id,
                'nama' => $w->nama,
                'total_tunggakan' => $totalTunggakan,
                'detail_tunggakan' => $detailTunggakan
            ];
        });

        return response()->json([
            'data' => $data
        ]);
    }
}
