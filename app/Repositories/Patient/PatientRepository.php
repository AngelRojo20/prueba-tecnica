<?php

namespace App\Repositories\Patient;

use Illuminate\Support\Facades\DB;
use PDO;

class PatientRepository
{
    /**
     * Recupera todos los registros utilizando PDO nativo.
     * 
     * Esta implementación cumple con el requerimiento de uso directo de PDO,
     * omitiendo el ORM para escenarios de lectura de alto rendimiento.
     *
     * @return array
     */
    public function getAllViaPdo()
    {
        $pdo = DB::connection()->getPdo();
        $stmt = $pdo->prepare("SELECT * FROM pacientes");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
