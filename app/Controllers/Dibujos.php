<?php

namespace App\Controllers;

use App\Models\PublicacionModel;

class Dibujos extends BaseController
{
    public function index(): string
    {
        $publicacionModel = new PublicacionModel();
        $publicaciones = $publicacionModel->where('categoria_id', 1)
        ->orderBy('fecha_publicacion', 'DESC')
        ->findAll();

        return view('drawings/Dibujos', [
            'publicaciones' => $publicaciones
        ]);
    }
}