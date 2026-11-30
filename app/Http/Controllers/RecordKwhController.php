<?php

namespace App\Http\Controllers;

use App\Models\RecordKwh;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RecordKwhController extends Controller
{
    public function index(): JsonResponse
    {
        $records = RecordKwh::with('perangkat')
            ->orderByDesc('waktu')
            ->get();

        return response()->json($records);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id_perangkat' => 'nullable|exists:tb_perangkat,id',
            'nama_alat'    => 'required|string|max:255',
            'watt_min'     => 'nullable|numeric|min:0',
            'watt_max'     => 'nullable|numeric|min:0',
            'watt_rata'    => 'nullable|numeric|min:0',
            'arus_min'     => 'nullable|numeric|min:0',
            'arus_max'     => 'nullable|numeric|min:0',
            'tegangan'     => 'nullable|numeric|min:0',
            'pf'           => 'nullable|numeric|between:0,1',
            'durasi'       => 'nullable|integer|min:0',
            'sampel'       => 'nullable|integer|min:0',
            'waktu'        => 'nullable|date',
        ]);

        $record = RecordKwh::create($validated);

        return response()->json($record, 201);
    }

    public function show(RecordKwh $recordKwh): JsonResponse
    {
        $recordKwh->load('perangkat');

        return response()->json($recordKwh);
    }

    public function destroy(RecordKwh $recordKwh): JsonResponse
    {
        $recordKwh->delete();

        return response()->json(null, 204);
    }
}
