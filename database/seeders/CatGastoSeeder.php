<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CatGasto;
use Illuminate\Support\Facades\Schema; // <-- 1. Importar Schema

class CatGastoSeeder extends Seeder
{
    public function run()
    {
        // 5. Insertamos los datos limpios
        CatGasto::create(['tipogasto' => 'Comida']);
        CatGasto::create(['tipogasto' => 'Transporte']);
        CatGasto::create(['tipogasto' => 'Vivienda']);
        CatGasto::create(['tipogasto' => 'Entretenimiento']);
        CatGasto::create(['tipogasto' => 'Salud e Higiene']);
        CatGasto::create(['tipogasto' => 'Educación']);
        CatGasto::create(['tipogasto' => 'Impuestos y Servicios']);
        CatGasto::create(['tipogasto' => 'Ropa y Calzado']);
        CatGasto::create(['tipogasto' => 'Otros']);
    }
}