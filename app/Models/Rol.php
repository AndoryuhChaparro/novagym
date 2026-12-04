<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rol extends Model
{
    protected $table = 'rol';
    protected $primaryKey = 'Id_Rol';
    public $timestamps = false;
    protected $fillable = ['Nombre_rol'];
}