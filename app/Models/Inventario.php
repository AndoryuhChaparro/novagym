<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inventario extends Model
{
    protected $table = 'inventario';
    protected $primaryKey = 'Id_inventario';
    public $timestamps = false;
    protected $fillable = ['nombre_item', 'cantidad', 'estado'];
}