<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Novedad extends Model
{
    protected $table = 'novedad';
    protected $primaryKey = 'Id_novedad';
    public $timestamps = false;
    protected $fillable = ['detalle', 'FK_Id_reporte', 'FK_Id_inventario'];

    public function reporte()
    {
        return $this->belongsTo(Reporte::class, 'FK_Id_reporte', 'Id_reporte');
    }

    public function inventario()
    {
        return $this->belongsTo(Inventario::class, 'FK_Id_inventario', 'Id_inventario');
    }
}