<?php

namespace App\Controllers;

use App\Models\PublicacionModel;
use App\Models\ComentarioModel;

class Feed extends BaseController
{
    public function index()
    {
        $publicacionModel = new PublicacionModel();
        $comentarioModel  = new ComentarioModel();


        $drawings = $publicacionModel
            ->select('publicaciones.*, users.name as user_name')
            ->join('users', 'users.id = publicaciones.usuario_id')
            ->orderBy('publicaciones.fecha_publicacion', 'DESC')
            ->findAll();

        $todosLosComentarios = $comentarioModel
            ->select('comentarios.*, users.name as user_name')
            ->join('users', 'users.id = comentarios.usuario_id')
            ->orderBy('comentarios.fecha_comentario', 'ASC')
            ->findAll();


        $comentariosPorPost = [];
        foreach ($todosLosComentarios as $com) {
            $comentariosPorPost[$com['publicacion_id']][] = $com;
        }

        foreach ($drawings as &$drawing) {
            $drawing['comentarios'] = $comentariosPorPost[$drawing['id']] ?? [];
        }

        $data['drawings'] = $drawings;

        return view('drawings/feed', $data);
    }

    public function comentar()
    {

        if (!session()->get('isLoggedIn')) {
            return redirect()->to('login')->with('error', 'Debés iniciar sesión para comentar.');
        }

        $comentarioTexto = trim($this->request->getPost('comentario'));
        $publicacionId   = $this->request->getPost('publicacion_id');

        if (!empty($comentarioTexto) && !empty($publicacionId)) {
            $comentarioModel = new ComentarioModel();
            $comentarioModel->insert([
                'publicacion_id'   => $publicacionId,
                'usuario_id'       => session()->get('id'), 
                'comentario'       => $comentarioTexto,
                'fecha_comentario' => date('Y-m-d H:i:s')
            ]);
        }

        return redirect()->to('feed');
    }
}