<?php

namespace App\Controllers;

use App\Models\PublicacionModel;

class Ilustraciones extends BaseController
{
    public function index(): string
    {
        $publicacionModel = new PublicacionModel();

        $publicaciones = $publicacionModel->where('categoria_id', 4)
        ->orderBy('fecha_publicacion', 'DESC')
        ->findAll();

        return view('drawings/Ilustraciones', [
            'publicaciones' => $publicaciones
        ]);
    }
}