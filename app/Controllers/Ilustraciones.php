<?php

namespace App\Controllers;

use App\Models\PublicacionModel;

class Ilustraciones extends BaseController
{
    public function index()
    {
        $usuarioId = session()->get('id') ?? session()->get('usuario_id');

        if (!$usuarioId) {
            return redirect()->to(site_url('login'))->with('error', 'Debes iniciar sesión.');
        }

        $publicacionModel = new PublicacionModel();

        $data['publicaciones'] = $publicacionModel
            ->where('usuario_id', $usuarioId)
            ->where('categoria_id', 4)
            ->orderBy('fecha_publicacion', 'DESC')
            ->findAll();

            return view('drawings/Ilustraciones', $data);
    }
}