<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reporte extends Model
{
    protected $table = 'reporte';
    protected $primaryKey = 'Id_reporte';
    public $timestamps = false;
    protected $fillable = ['fecha_creacion', 'descripcion', 'FK_Id_usuario'];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'FK_Id_usuario', 'Id_usuario');
    }
}