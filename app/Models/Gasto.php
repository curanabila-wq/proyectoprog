<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gasto extends Model
{
    use HasFactory;

    protected $table = 'GASTOS';
    protected $primaryKey = 'idGastos';
    public $timestamps = false;

    /**
     * ¡CORREGIDO!
     * Quitamos 'TRANSFERENCIA_idtransferencia'
     */
    protected $fillable = [
        'monto',
        'Fecha',
        'descripcion', // Quitamos 'Categoria' que no estaba en tu .sql
        'USUARIO_idUsuario',
        'FORMASDEPAGO_idFormasPago',
        'CATGASTOS_idcatgastos',
    ];

    public function usuario()
    {
        return $this->belongsTo(User::class, 'USUARIO_idUsuario');
    }
    
    public function categoria()
    {
        return $this->belongsTo(CatGasto::class, 'CATGASTOS_idcatgastos');
    }
    
    public function formaDePago()
    {
        return $this->belongsTo(FormaDePago::class, 'FORMASDEPAGO_idFormasPago');
    }

    /**
     * ¡RELACIÓN CORREGIDA!
     * Un Gasto "tiene una" (hasOne) Transferencia.
     * La clave foránea está en la tabla 'transferencia'
     */
    public function transferencia()
    {
        return $this->hasOne(Transferencia::class, 'GASTOS_idGastos');
    }
}