<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class MainController extends AbstractController
{
    #[Route('/', name: 'app_main')]
    public function index(): Response
    {
        // Comprueba si el usuario está logueado
        if ($this->getUser()) {
            // Si está logueado, redirige a la página principal (index.html)
            return $this->render('main/index.html.twig');
        }

        // Si no está logueado, redirige al login
        return $this->redirectToRoute('app_login');
    }
}
