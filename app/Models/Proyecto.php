<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Proyecto extends Model
{
    use HasFactory;

    protected $table = 'proyectos';

    protected $primaryKey = 'pro_id';

    public $timestamps = false;

    protected $fillable = [
        'pro_nombre',
        'pro_descripcion',
        'pro_fecha_inicio',
        'pro_estado'
    ];
}
