<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@salud.com'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('1234567890'),
                'email_verified_at' => now(),
            ]
        );

        $ccId = DB::table('tipos_documento')->insertGetId(['nombre' => 'Cédula de Ciudadanía', 'created_at' => now(), 'updated_at' => now()]);
        $tiId = DB::table('tipos_documento')->insertGetId(['nombre' => 'Tarjeta de Identidad', 'created_at' => now(), 'updated_at' => now()]);

        $mascId = DB::table('genero')->insertGetId(['nombre' => 'Masculino', 'created_at' => now(), 'updated_at' => now()]);
        $femId = DB::table('genero')->insertGetId(['nombre' => 'Femenino', 'created_at' => now(), 'updated_at' => now()]);
        $otroId = DB::table('genero')->insertGetId(['nombre' => 'Otro', 'created_at' => now(), 'updated_at' => now()]);

        $dataGeografica = [
            'Antioquia' => ['Medellín', 'Bello'],
            'Cundinamarca' => ['Bogotá', 'Soacha'],
            'Tolima' => ['Ibagué', 'Espinal'],
            'Valle del Cauca' => ['Cali', 'Palmira'],
            'Santander' => ['Bucaramanga', 'Floridablanca'],
        ];

        $municipiosIds = [];
        $deptosIds = [];

        foreach ($dataGeografica as $depto => $munis) {
            $dId = DB::table('departamentos')->insertGetId(['nombre' => $depto, 'created_at' => now(), 'updated_at' => now()]);
            $deptosIds[$depto] = $dId;
            
            foreach ($munis as $muni) {
                $mId = DB::table('municipios')->insertGetId([
                    'nombre' => $muni, 
                    'departamento_id' => $dId, 
                    'created_at' => now(), 
                    'updated_at' => now()
                ]);
                $municipiosIds[$muni] = $mId;
            }
        }

        $pacientes = [
            [
                'nombre1' => 'Juan', 'nombre2' =>  'Esteban', 'apellido1' => 'Perez', 'apellido2' => 'Alvarez', 'doc' => '100000001', 'correo' => 'juan@test.com',
                'tipo' => $ccId, 'gen' => $mascId, 'depto' => $deptosIds['Antioquia'], 'muni' => $municipiosIds['Medellín']
            ],
            [
                'nombre1' => 'Maria', 'nombre2' => null, 'apellido1' => 'Gomez', 'apellido2' => 'Alvarez', 'doc' => '100000002', 'correo' => 'maria@test.com',
                'tipo' => $tiId, 'gen' => $femId, 'depto' => $deptosIds['Antioquia'], 'muni' => $municipiosIds['Bello']
            ],
            [
                'nombre1' => 'Pedro', 'nombre2' => 'Juan', 'apellido1' => 'Alvarez', 'apellido2' => 'Garcia', 'doc' => '100000003', 'correo' => 'pedro@test.com',
                'tipo' => $ccId, 'gen' => $mascId, 'depto' => $deptosIds['Tolima'], 'muni' => $municipiosIds['Ibagué']
            ],
            [
                'nombre1' => 'Ana',    'nombre2' => 'Maria', 'apellido1' => 'Martinez', 'apellido2' => 'Garcia', 'doc' => '100000004', 'correo' => 'ana@test.com',
                'tipo' => $ccId, 'gen' => $femId, 'depto' => $deptosIds['Valle del Cauca'], 'muni' => $municipiosIds['Cali']
            ],
            [
                'nombre1' => 'Luis', 'nombre2' => 'Juan', 'apellido1' => 'Rodriguez', 'apellido2' => 'Garcia', 'doc' => '100000005', 'correo' => 'luis@test.com',
                'tipo' => $ccId, 'gen' => $otroId, 'depto' => $deptosIds['Santander'], 'muni' => $municipiosIds['Bucaramanga']
            ],
        ];

        foreach ($pacientes as $p) {
            DB::table('pacientes')->insert([
                'nombre1' => $p['nombre1'],
                'nombre2' => null,
                'apellido1' => $p['apellido1'],
                'apellido2' => null,
                'numero_documento' => $p['doc'],
                'tipo_documento_id' => $p['tipo'],
                'genero_id' => $p['gen'],
                'departamento_id' => $p['depto'],
                'municipio_id' => $p['muni'],
                'fecha_nacimiento' => '1990-01-01',
                'correo' => $p['correo'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}