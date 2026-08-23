<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MesasSeeder extends Seeder
{
    public function run(): void
    {
        $mesas = [
            [
                'id' => 1,
                'nombre' => 'Alimentación',
                'descripcion' => 'Mesa obligatoria de alimentación',
                'tipo' => 'obligatoria',
                'codigo_qr' => 'a1b2c3d4-e5f6-7890-abcd-ef1234567890',
                'orden' => 1,
                'activa' => true,
            ],
            [
                'id' => 2,
                'nombre' => 'Mesa de Bienestar',
                'descripcion' => 'Actividades de bienestar estudiantil',
                'tipo' => 'electiva',
                'codigo_qr' => 'b2c3d4e5-f6a7-8901-bcde-f23456789012',
                'orden' => 2,
                'activa' => true,
            ],
            [
                'id' => 3,
                'nombre' => 'Mesa de Deportes',
                'descripcion' => 'Actividades deportivas y recreativas',
                'tipo' => 'electiva',
                'codigo_qr' => 'c3d4e5f6-a7b8-9012-cdef-345678901234',
                'orden' => 3,
                'activa' => true,
            ],
            [
                'id' => 4,
                'nombre' => 'Mesa de Cultura',
                'descripcion' => 'Actividades culturales y artísticas',
                'tipo' => 'electiva',
                'codigo_qr' => 'd4e5f6a7-b8c9-0123-defa-456789012345',
                'orden' => 4,
                'activa' => true,
            ],
            [
                'id' => 5,
                'nombre' => 'Mesa de Emprendimiento',
                'descripcion' => 'Actividades de emprendimiento e innovación',
                'tipo' => 'electiva',
                'codigo_qr' => 'e5f6a7b8-c9d0-1234-efab-567890123456',
                'orden' => 5,
                'activa' => true,
            ],
            [
                'id' => 6,
                'nombre' => 'Mesa de Liderazgo',
                'descripcion' => 'Actividades de liderazgo y participación',
                'tipo' => 'electiva',
                'codigo_qr' => 'f6a7b8c9-d0e1-2345-fabc-678901234567',
                'orden' => 6,
                'activa' => true,
            ],
        ];

        foreach ($mesas as $mesa) {
            $existe = DB::table('mesas')->where('id', $mesa['id'])->exists();

            if (!$existe) {
                DB::table('mesas')->insert($mesa);
            }
        }
    }
}