<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Paciente;
use Laravel\Sanctum\Sanctum;

class PatientTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    /**
     * Test para verificar creación exitosa de un paciente.
     * Endpoint: POST /api/pacientes
     */
    public function test_crear_paciente_exitoso()
    {
        // 1. Autenticar como usuario administrador
        $usuario = User::where('email', 'admin@salud.com')->first();
        Sanctum::actingAs($usuario);

        // 2. Definir datos válidos para el paciente
        $datosPaciente = [
            'nombre1' => 'Test',
            'nombre2' => 'Unitario',
            'apellido1' => 'Perez',
            'apellido2' => 'Gomez',
            'tipo_documento_id' => 1,
            'numero_documento' => '99999999',
            'genero_id' => 1,
            'departamento_id' => 1,
            'municipio_id' => 1,
            'correo' => 'test@unitario.com',
            'fecha_nacimiento' => '1990-01-01',
            'foto' => 'https://example.com/foto.jpg'
        ];

        // 3. Realizar petición POST
        $response = $this->postJson('/api/pacientes', $datosPaciente);

        // 4. Verificar respuesta 201 Created y estructura JSON
        $response->assertStatus(201)
                 ->assertJson([
                     'mensaje' => 'Paciente creado correctamente',
                     'data' => [
                         'nombre1' => 'Test',
                         'correo' => 'test@unitario.com',
                         'numero_documento' => '99999999'
                     ]
                 ]);

        // Verificación adicional en base de datos
        $this->assertDatabaseHas('pacientes', ['correo' => 'test@unitario.com']);
    }

    /**
     * Test para validar que el campo correo es obligatorio.
     * Endpoint: POST /api/pacientes
     */
    public function test_validacion_correo_obligatorio()
    {
        $usuario = User::first();
        Sanctum::actingAs($usuario);

        // Datos incompletos (falta correo)
        $datosIncompletos = [
            'nombre1' => 'Invalido',
            'apellido1' => 'Test',
            'numero_documento' => '88888888',
            // ... faltan otros campos obligatorios pero nos enfocamos en correo
        ];

        $response = $this->postJson('/api/pacientes', $datosIncompletos);

        // Verificar error 422 Unprocessable Entity
        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['correo']);
    }

    /**
     * Test para verificar el listado usando PDO Raw.
     * Endpoint: GET /api/raw-pacientes
     */
    public function test_listar_pacientes_pdo()
    {
        $usuario = User::first();
        Sanctum::actingAs($usuario);

        // El seeder crea 5 pacientes iniciales.
        // Hacemos petición al endpoint que usa PDO
        $response = $this->getJson('/api/raw-pacientes');

        $response->assertStatus(200);
        
        // Verificar estructura de respuesta personalizada
        $response->assertJsonStructure([
            'mensaje',
            'data'
        ]);

        // Asegurar que 'data' sea un array y contenga elementos
        $datos = $response->json('data');
        $this->assertIsArray($datos);
        $this->assertNotEmpty($datos, 'El listado PDO no debe estar vacío tras ejecutar seeders');
    }

    /**
     * Test para eliminar un paciente existente.
     * Endpoint: DELETE /api/pacientes/{id}
     */
    public function test_eliminar_paciente()
    {
        $usuario = User::first();
        Sanctum::actingAs($usuario);

        // Crear un paciente específico para eliminar (o usar uno del seeder)
        $paciente = Paciente::create([
            'nombre1' => 'Eliminar',
            'apellido1' => 'Me',
            'tipo_documento_id' => 1,
            'numero_documento' => 'ELIMINAR123',
            'genero_id' => 1,
            'departamento_id' => 1,
            'municipio_id' => 1,
            'correo' => 'eliminar@test.com',
            'created_at' => now(),
            'updated_at' => now()
        ]);

        $id = $paciente->id;

        // Ejecutar eliminación
        $response = $this->deleteJson("/api/pacientes/{$id}");

        // Verificar respuesta
        $response->assertStatus(200)
                 ->assertJson([
                     'mensaje' => 'Paciente eliminado correctamente'
                 ]);

        // Verificar que ya no existe en DB
        $this->assertDatabaseMissing('pacientes', ['id' => $id]);
    }
}
