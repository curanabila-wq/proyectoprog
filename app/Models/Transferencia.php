<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transferencia extends Model
{
    use HasFactory;

    // Nombre de la tabla
    protected $table = 'transferencia';
    
    // Le decimos a Laravel que la clave primaria NO es 'id'
    protected $primaryKey = 'GASTOS_idGastos'; 
    
    // Le decimos que NO es auto-incremental
    public $incrementing = false;

    // No usamos created_at/updated_at
    public $timestamps = false; 

    /**
     * ¡CAMPOS CORREGIDOS!
     * Estos coinciden con tu tabla 'transferencia'
     */
    protected $fillable = [
        'GASTOS_idGastos',
        'GASTOS_USUARIO_idUsuario', 
        'destinatario',
        'aliasdestinatario',
    ];

    /**
     * Relación inversa: Una Transferencia "pertenece a" un Gasto
     */
    public function gasto()
    {
        return $this->belongsTo(Gasto::class, 'GASTOS_idGastos');
    }
}