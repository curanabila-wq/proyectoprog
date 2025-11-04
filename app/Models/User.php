<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'Nombre',
        'correo',
        'password',
    ];
    
    protected $table = "USUARIO";
    
    protected $primaryKey = "idUsuario";

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'correo_verified_at' => 'datetime',
    ];
    /**
     * ¡NUEVA RELACIÓN!
     * Esto define que un Usuario "tiene muchos" Gastos.
     */
    public function gastos()
    {
        // Un User tiene muchos Gastos, y la clave foránea en la tabla 'gastos' es 'USUARIO_idUsuario'
        return $this->hasMany(Gasto::class, 'USUARIO_idUsuario');
    }
    /**
     * NUEVA RELACIÓN: Un Usuario "tiene muchos" Ingresos.
     */
    public function ingresos()
    {
        // Un User tiene muchos Ingresos, y la clave foránea es 'USUARIO_idUsuario'
        return $this->hasMany(Ingreso::class, 'USUARIO_idUsuario');
    }
}
