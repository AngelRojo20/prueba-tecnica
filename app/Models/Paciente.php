<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Paciente extends Model
{
    use HasFactory;

    /**
     * Los atributos que son asignables masivamente.
     *
     * @var array<string>
     */
    protected $fillable = [
        'nombre1',
        'nombre2',
        'apellido1',
        'apellido2',
        'tipo_documento_id',
        'numero_documento',
        'genero_id',
        'departamento_id',
        'municipio_id',
        'correo',
        'fecha_nacimiento',
        'foto',
    ];

    /**
     * Obtiene el departamento asociado al paciente.
     */
    public function departamento() 
    {
        return $this->belongsTo(Departamento::class);
    }

    /**
     * Obtiene el municipio asociado al paciente.
     */
    public function municipio() 
    {
        return $this->belongsTo(Municipio::class);
    }

    /**
     * Obtiene el género asociado al paciente.
     */
    public function genero() 
    {
        return $this->belongsTo(Genero::class);
    }

    /**
     * Obtiene el tipo de documento asociado al paciente.
     */
    public function tipoDocumento() 
    {
        return $this->belongsTo(TipoDocumento::class);
    }
}
