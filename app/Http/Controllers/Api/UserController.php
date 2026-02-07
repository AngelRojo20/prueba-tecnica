<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Paciente;
use App\Repositories\Patient\PatientRepository;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    protected $patientRepo;

    public function __construct(PatientRepository $patientRepo)
    {
        $this->patientRepo = $patientRepo;
    }

    /**
     * Muestra un listado del recurso.
     * Soporta búsqueda y paginación.
     */
    public function index(Request $request)
    {
        $perPage = $request->query('per_page', 5);
        $perPage = in_array($perPage, [5, 10, 25, 50]) ? $perPage : 5;
        
        $searchTerm = $request->query('search', '');
        
        $query = Paciente::with(['tipoDocumento', 'genero', 'departamento', 'municipio']);
        
        if (!empty($searchTerm)) {
            $query->where(function($q) use ($searchTerm) {
                $q->where('nombre1', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('apellido1', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('correo', 'LIKE', "%{$searchTerm}%");
            });
        }
        
        $paginatedPatients = $query->paginate($perPage);
            
        return response()->json([
            'mensaje' => 'Listado de pacientes recuperado exitosamente',
            'data' => $paginatedPatients->items(),
            'pagination' => [
                'total' => $paginatedPatients->total(),
                'per_page' => $paginatedPatients->perPage(),
                'current_page' => $paginatedPatients->currentPage(),
                'last_page' => $paginatedPatients->lastPage(),
                'from' => $paginatedPatients->firstItem(),
                'to' => $paginatedPatients->lastItem(),
                'next_page_url' => $paginatedPatients->nextPageUrl(),
                'prev_page_url' => $paginatedPatients->previousPageUrl(),
            ]
        ], 200);
    }

    /**
     * Almacena un recurso recién creado en la base de datos.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nombre1' => 'required|string|max:50',
            'nombre2' => 'nullable|string|max:50',
            'apellido1' => 'required|string|max:50',
            'apellido2' => 'nullable|string|max:50',
            'tipo_documento_id' => 'required|exists:tipos_documento,id',
            'numero_documento' => 'required|string|unique:pacientes,numero_documento|max:20',
            'genero_id' => 'required|exists:genero,id',
            'departamento_id' => 'required|exists:departamentos,id',
            'municipio_id' => 'required|exists:municipios,id',
            'correo' => 'required|email|max:100|unique:pacientes,correo',
            'fecha_nacimiento' => 'nullable|date',
            'foto' => 'nullable|string'
        ]);

        try {
            $newPatient = Paciente::create($validatedData);

            return response()->json([
                'mensaje' => 'Paciente creado correctamente',
                'data' => $newPatient
            ], 201);

        } catch (\Exception $e) {
            Log::error('Error creando paciente: ' . $e->getMessage());
            return response()->json([
                'mensaje' => 'Hubo un error al crear el paciente',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Muestra el recurso especificado.
     */
    public function show($id)
    {
        try {
            $paciente = Paciente::with(['tipoDocumento', 'genero', 'departamento', 'municipio'])->findOrFail($id);
            return response()->json([
                'mensaje' => 'Paciente recuperado exitosamente',
                'data' => $paciente
            ], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'mensaje' => 'Paciente no encontrado'
            ], 404);
        }
    }

    /**
     * Actualiza el recurso especificado en la base de datos.
     * Utiliza PATCH para actualizaciones parciales.
     */
    public function update(Request $request, $id)
    {
        $paciente = Paciente::find($id);

        if (!$paciente) {
            return response()->json(['mensaje' => 'Paciente no encontrado'], 404);
        }

        $validatedData = $request->validate([
            'nombre1' => 'required|string|max:50',
            'nombre2' => 'nullable|string|max:50',
            'apellido1' => 'required|string|max:50',
            'apellido2' => 'nullable|string|max:50',
            'tipo_documento_id' => 'required|exists:tipos_documento,id',
            'numero_documento' => [
                'required', 
                'string', 
                'max:20', 
                Rule::unique('pacientes')->ignore($paciente->id)
            ],
            'genero_id' => 'required|exists:genero,id',
            'departamento_id' => 'required|exists:departamentos,id',
            'municipio_id' => 'required|exists:municipios,id',
            'correo' => [
                'required', 
                'email', 
                'max:100', 
                Rule::unique('pacientes')->ignore($paciente->id)
            ],
            'fecha_nacimiento' => 'nullable|date',
            'foto' => 'nullable|string'
        ]);

        try {
            $paciente->update($validatedData);

            return response()->json([
                'mensaje' => 'Paciente actualizado correctamente',
                'data' => $paciente
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error actualizando paciente: ' . $e->getMessage());
            return response()->json([
                'mensaje' => 'Error al actualizar paciente',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Elimina el recurso especificado de la base de datos.
     */
    public function destroy($id)
    {
        $paciente = Paciente::find($id);

        if (!$paciente) {
            return response()->json(['mensaje' => 'Paciente no encontrado'], 404);
        }

        try {
            $paciente->delete();
            return response()->json([
                'mensaje' => 'Paciente eliminado correctamente'
            ], 200);
        } catch (\Exception $e) {
             return response()->json([
                'mensaje' => 'Error al eliminar paciente',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Recupera todos los pacientes usando conexión PDO directa.
     * Cumple con el requerimiento 97 de interacción directa sin ORM.
     */
    public function listRaw()
    {
        try {
            $rawPatients = $this->patientRepo->getAllViaPdo();
            return response()->json([
                'mensaje' => 'Listado RAW recuperado exitosamente',
                'data' => $rawPatients
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'mensaje' => 'Error al recuperar listado RAW',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
