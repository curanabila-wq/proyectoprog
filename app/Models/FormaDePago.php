<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FormaDePago extends Model
{
    use HasFactory;

    protected $table = 'formasdepago';
    protected $primaryKey = 'idFormasPago';
    public $timestamps = false; // No tiene created_at/updated_at

    protected $fillable = [
        'TipoFormaPago',
        'AgregarInformacion', // Dejaremos este campo por ahora
    ];
    
    protected $casts = [
        'AgregarInformacion' => 'boolean'
    ];

    // Relación: Una forma de pago puede estar en muchos gastos
    public function gastos()
    {
        return $this->hasMany(Gasto::class, 'FORMASDEPAGO_idFormasPago');
    }
}