<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Usuario extends Model
{
    use HasFactory;

    // Especificar el nombre de la tabla 
    protected $table = 'usuarios';
    
    // Campos que se pueden llenar masivamente
    protected $fillable = [
        'nombre',
        'email'
    ];

    /**
     * Relación: Un usuario puede tener muchos pedidos
     */
    public function pedidos()
    {
        return $this->hasMany(Pedido::class, 'usuario_id');
    }
}