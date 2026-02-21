<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Estudiantes extends Model
{
    // 

    protected $table = 'estudiantes';

    protected $fillable = [
        'nombre',
        'apellido',
        'email',
        'carrera'];
}
