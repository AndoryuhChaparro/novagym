<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Membresia extends Model
{
    protected $table = 'membresia';
    protected $primaryKey = 'Id_membresia';
    public $timestamps = false;
    protected $fillable = ['FK_Id_usuario', 'tipo_membresia'];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'FK_Id_usuario', 'Id_usuario');
    }
}