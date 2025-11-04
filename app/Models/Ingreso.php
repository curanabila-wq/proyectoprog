<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ingreso extends Model
{
    use HasFactory;

    /**
     * 1. El nombre de tu tabla en la BD
     */
    protected $table = 'ingreso';

    /**
     * 2. La clave primaria de esta tabla
     */
    protected $primaryKey = 'idingreso';

    /**
     * 3. Le decimos que no maneje 'created_at' y 'updated_at'
     */
    public $timestamps = false;

    /**
     * Los campos que permitiremos llenar.
     */
    protected $fillable = [
        'montoingreso',
        'desc',
        'FechaIngreso', 
        'USUARIO_idUsuario',
    ];

    /**
     * Relación: Un Ingreso "pertenece a" un Usuario.
     */
    public function usuario()
    {
        return $this->belongsTo(User::class, 'USUARIO_idUsuario');
    }
}
