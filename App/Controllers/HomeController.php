<?php

namespace App\Controllers;

/**
 * Página inicial: pública (não exige login).
 * A view mostra conteúdo extra quando há um usuário logado.
 */
class HomeController extends Controller
{
    public function index(): void
    {
        $this->render('home/index', [
            'titulo' => 'Home',
        ]);
    }
}
