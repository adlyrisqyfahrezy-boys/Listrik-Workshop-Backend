<?php

namespace App\Http\Controllers;

use App\Models\Perangkat;
use Illuminate\Http\JsonResponse;

class PerangkatPublicController extends Controller
{
    /**
     * Mengembalikan daftar perangkat untuk halaman publik KWh Monitor.
     */
    public function index(): JsonResponse
    {
        $perangkat = Perangkat::with(['ruang.lokasi', 'latestRecordKwh'])
            ->orderBy('nama_perangkat')
            ->get()
            ->map(function (Perangkat $item): array {
                $latest = $item->latestRecordKwh;

                return [
                    'id' => $item->id,
                    'id_ruang' => $item->id_ruang,
                    'nama_perangkat' => $item->nama_perangkat,
                    'watt_min' => $latest?->watt_min !== null ? (float) $latest->watt_min : null,
                    'watt_max' => $latest?->watt_max !== null ? (float) $latest->watt_max : null,
                    'watt_rata' => $latest?->watt_rata !== null ? (float) $latest->watt_rata : null,
                    'daya' => $item->daya,
                    'total_daya' => $item->total_daya,
                    'jumlah' => $item->jumlah,
                    'uom' => $item->uom,
                    'ruang' => $item->ruang?->nama_ruang,
                    'lokasi' => $item->ruang?->lokasi?->nama_lokasi,
                ];
            });

        return response()->json($perangkat);
    }
}
