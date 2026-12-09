<?php

namespace App\Controllers;

use App\Models\PublicacionModel;

class drawingindex extends BaseController
{
    public function index()
    {
        $usuarioId = session()->get('id') ?? session()->get('usuario_id');

        if (!$usuarioId) {
            return redirect()->to(site_url('login'))->with('error', 'Debes iniciar sesión.');
        }

        $publicacionModel = new PublicacionModel();

        // Filtramos SOLO los dibujos de este usuario
        $data['publicaciones'] = $publicacionModel
            ->where('usuario_id', $usuarioId)
            ->orderBy('fecha_publicacion', 'DESC')
            ->findAll();

        return view('drawings/drawingindex', $data);
    }
}