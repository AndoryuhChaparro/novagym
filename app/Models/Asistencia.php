<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Asistencia extends Model
{
    protected $table = 'asistencia';
    protected $primaryKey = 'Id_asistencia';
    public $timestamps = false;
    protected $fillable = ['fecha_hora', 'FK_Id_usuario'];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'FK_Id_usuario', 'Id_usuario');
    }
}