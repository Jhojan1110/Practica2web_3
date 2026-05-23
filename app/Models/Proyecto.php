<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Proyecto extends Model
{
    protected $fillable = ['nombre_proyecto', 'presupuesto', 'estado_proyecto'];
}
