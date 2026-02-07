<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class CatalogoController extends Controller
{
    /**
     * Listar todos los departamentos
     */
    public function departamentos()
    {
        $departamentos = DB::table('departamentos')
            ->select('id', 'nombre')
            ->orderBy('nombre')
            ->get();

        return response()->json([
            'mensaje' => 'Departamentos obtenidos correctamente',
            'data' => $departamentos
        ]);
    }

    /**
     * Listar todos los municipios
     */
    public function municipios()
    {
        $municipios = DB::table('municipios')
            ->select('id', 'nombre', 'departamento_id')
            ->orderBy('nombre')
            ->get();

        return response()->json([
            'mensaje' => 'Municipios obtenidos correctamente',
            'data' => $municipios
        ]);
    }

    /**
     * Listar tipos de documento
     */
    public function tiposDocumento()
    {
        $tipos = DB::table('tipos_documento')
            ->select('id', 'nombre')
            ->orderBy('nombre')
            ->get();

        return response()->json([
            'mensaje' => 'Tipos de documento obtenidos correctamente',
            'data' => $tipos
        ]);
    }

    /**
     * Listar géneros
     */
    public function generos()
    {
        $generos = DB::table('genero')
            ->select('id', 'nombre')
            ->orderBy('nombre')
            ->get();

        return response()->json([
            'mensaje' => 'Géneros obtenidos correctamente',
            'data' => $generos
        ]);
    }
}
