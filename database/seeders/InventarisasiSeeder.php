<?php

namespace Database\Seeders;

use App\Models\Lokasi;
use App\Models\Meteran;
use App\Models\Perangkat;
use App\Models\RecordKwh;
use App\Models\Ruang;
use Illuminate\Database\Seeder;

class InventarisasiSeeder extends Seeder
{
    public function run(): void
    {
        // ── 1. LOKASI ────────────────────────────────────────────
        $lokasi = Lokasi::firstOrCreate(
            ['nama_lokasi' => 'Workshop Elektronika'],
            [
                'latitude'  => -7.797068,
                'longitude' => 110.370529,
            ]
        );

        // ── 2. METERAN ───────────────────────────────────────────
        Meteran::firstOrCreate(
            ['nama_meteran' => 'Meteran Utama Workshop'],
            [
                'id_lokasi' => $lokasi->id,
                'maks_watt' => 2200,
            ]
        );

        // ── 3. RUANG ─────────────────────────────────────────────
        $ruang = Ruang::firstOrCreate(
            ['nama_ruang' => 'Ruang Praktikum A'],
            ['id_lokasi' => $lokasi->id]
        );

        // Cari atau hubungkan juga ke ruang lain jika ada (misal Ruang Tengah)
        $targetRuangId = Ruang::where('nama_ruang', 'like', '%tengah%')->value('id') ?? $ruang->id;

        // ── 4. PERANGKAT (dari data CSV) ─────────────────────────
        $perangkatData = [
            [
                'nama_perangkat' => 'Setrika',
                'jumlah'         => 1,
                'uom'            => 'unit',
                'daya'           => 331.0,
                'daya_min'       => 165.8,
                'daya_max'       => 331.0,
            ],
            [
                'nama_perangkat' => 'Charger Laptop Rama',
                'jumlah'         => 1,
                'uom'            => 'unit',
                'daya'           => 22.9,
                'daya_min'       => 5.2,
                'daya_max'       => 22.9,
            ],
            [
                'nama_perangkat' => 'Charge Hp Zahra',
                'jumlah'         => 1,
                'uom'            => 'unit',
                'daya'           => 18.4,
                'daya_min'       => 3.1,
                'daya_max'       => 18.4,
            ],
            [
                'nama_perangkat' => 'Charger Laptop Zahra',
                'jumlah'         => 1,
                'uom'            => 'unit',
                'daya'           => 44.4,
                'daya_min'       => 12.4,
                'daya_max'       => 44.4,
            ],
            [
                'nama_perangkat' => 'Solder 38 C',
                'jumlah'         => 1,
                'uom'            => 'unit',
                'daya'           => 25.2,
                'daya_min'       => 9.1,
                'daya_max'       => 25.2,
            ],
            [
                'nama_perangkat' => 'LED Kak Fahmi',
                'jumlah'         => 1,
                'uom'            => 'unit',
                'daya'           => 3.5,
                'daya_min'       => 2.3,
                'daya_max'       => 3.5,
            ],
        ];

        $createdPerangkat = [];
        foreach ($perangkatData as $data) {
            // Update jika sudah ada, atau buat baru
            $existing = Perangkat::where('nama_perangkat', $data['nama_perangkat'])->first();
            if ($existing) {
                $existing->update([
                    'daya'      => $data['daya'],
                    'daya_min'  => $data['daya_min'],
                    'daya_max'  => $data['daya_max'],
                ]);
                $createdPerangkat[] = $existing;
            } else {
                $createdPerangkat[] = Perangkat::create(array_merge($data, [
                    'id_ruang' => $targetRuangId,
                ]));
            }
        }

        // ── 5. RECORD KWH (dari CSV) ─────────────────────────────
        $records = [
            [
                'nama_alat'  => 'Setrika',
                'watt_min'   => 165.8, 'watt_max' => 331.0, 'watt_rata' => 324.5,
                'arus_min'   => 0.83,  'arus_max'  => 1.56,
                'tegangan'   => 212.1, 'pf' => 1.00,
                'durasi'     => 60,    'sampel'    => 31,
                'waktu'      => '2026-11-28 07:28:25',
            ],
            [
                'nama_alat'  => 'Charger Laptop Rama',
                'watt_min'   => 5.2,  'watt_max' => 22.9, 'watt_rata' => 9.9,
                'arus_min'   => 0.09, 'arus_max'  => 0.22,
                'tegangan'   => 214.7, 'pf' => 0.42,
                'durasi'     => 60,   'sampel'    => 31,
                'waktu'      => '2026-11-28 07:23:31',
            ],
            [
                'nama_alat'  => 'Charge Hp Zahra',
                'watt_min'   => 3.1,  'watt_max' => 18.4, 'watt_rata' => 14.1,
                'arus_min'   => 0.03, 'arus_max'  => 0.14,
                'tegangan'   => 212.4, 'pf' => 0.61,
                'durasi'     => 60,   'sampel'    => 30,
                'waktu'      => '2026-11-28 07:19:43',
            ],
            [
                'nama_alat'  => 'Charger Laptop Zahra',
                'watt_min'   => 12.4, 'watt_max' => 44.4, 'watt_rata' => 38.4,
                'arus_min'   => 0.13, 'arus_max'  => 0.37,
                'tegangan'   => 215.5, 'pf' => 0.54,
                'durasi'     => 60,   'sampel'    => 31,
                'waktu'      => '2026-11-28 06:57:22',
            ],
            [
                'nama_alat'  => 'Solder 38 C',
                'watt_min'   => 9.1,  'watt_max' => 25.2, 'watt_rata' => 15.3,
                'arus_min'   => 0.06, 'arus_max'  => 0.14,
                'tegangan'   => 216.1, 'pf' => 0.79,
                'durasi'     => 60,   'sampel'    => 31,
                'waktu'      => '2026-11-28 06:54:46',
            ],
            [
                'nama_alat'  => 'LED Kak Fahmi',
                'watt_min'   => 2.3,  'watt_max' => 3.5, 'watt_rata' => 3.4,
                'arus_min'   => 0.04, 'arus_max'  => 0.05,
                'tegangan'   => 215.9, 'pf' => 0.45,
                'durasi'     => 60,   'sampel'    => 30,
                'waktu'      => '2026-11-28 06:52:24',
            ],
        ];

        foreach ($records as $index => $record) {
            $perangkatId = isset($createdPerangkat[$index]) ? $createdPerangkat[$index]->id : null;
            RecordKwh::updateOrCreate(
                ['nama_alat' => $record['nama_alat']],
                array_merge($record, [
                    'id_perangkat' => $perangkatId,
                ])
            );
        }
    }
}
