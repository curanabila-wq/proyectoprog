<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CatGasto extends Model
{
    use HasFactory;

    protected $table = 'CATGASTOS';
    protected $primaryKey = 'idcatgastos';

    protected $fillable = [
        'tipogasto',
    ];

    // Relación (opcional pero recomendada):
    // Una categoría puede tener muchos gastos
    public function gastos()
    {
        return $this->hasMany(Gasto::class, 'CATGASTOS_idcatgastos');
    }
}