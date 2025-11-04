<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\FormaDePago;
use Illuminate\Support\Facades\Schema; // <-- 1. Importar Schema

class FormaDePagoSeeder extends Seeder
{
    public function run()
    {
        Schema::disableForeignKeyConstraints(); // <-- 2. Desactivar protección
        FormaDePago::truncate();                // <-- 3. Vaciar la tabla
        Schema::enableForeignKeyConstraints();  // <-- 4. Reactivar protección

        // 5. Insertamos los datos limpios
        FormaDePago::create(['TipoFormaPago' => 'Efectivo', 'AgregarInformacion' => 0]);
        FormaDePago::create(['TipoFormaPago' => 'Tarjeta de Débito', 'AgregarInformacion' => 0]);
        FormaDePago::create(['TipoFormaPago' => 'Tarjeta de Crédito', 'AgregarInformacion' => 0]);
        FormaDePago::create(['TipoFormaPago' => 'Transferencia Bancaria', 'AgregarInformacion' => 1]);
        FormaDePago::create(['TipoFormaPago' => 'Billetera Virtual', 'AgregarInformacion' => 1]);
    }
} 