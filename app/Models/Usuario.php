<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Usuario extends Model
{
    protected $table = 'usuario';
    protected $primaryKey = 'Id_usuario';
    public $timestamps = false;
    protected $fillable = ['correo', 'nombre', 'FK_Id_rol'];

    public function rol()
    {
        return $this->belongsTo(Rol::class, 'FK_Id_rol', 'Id_Rol');
    }
}