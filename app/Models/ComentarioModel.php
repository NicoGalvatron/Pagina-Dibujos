<?php

namespace App\Models;

use CodeIgniter\Model;

class ComentarioModel extends Model
{
    protected $table      = 'comentarios';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'publicacion_id',
        'usuario_id',
        'comentario',
        'fecha_comentario'
    ];
}