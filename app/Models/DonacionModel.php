<?php

namespace App\Models;

use CodeIgniter\Model;

class DonacionModel extends Model
{
    protected $table         = 'donaciones';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'usuario_id', 'nombre', 'email', 'monto', 'mensaje',
        'estado', 'preference_id', 'payment_id',
    ];

    // Suma de todas las donaciones aprobadas
    public function totalRecaudado(): float
    {
        $fila = $this->selectSum('monto')->where('estado', 'approved')->first();

        return (float) ($fila['monto'] ?? 0);
    }

    // Últimas donaciones aprobadas, para mostrar en la página
    public function ultimasAprobadas(int $cantidad = 5): array
    {
        return $this->where('estado', 'approved')
            ->orderBy('updated_at', 'DESC')
            ->findAll($cantidad);
    }
}
