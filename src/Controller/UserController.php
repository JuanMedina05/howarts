<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use App\Entity\User;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\IsGranted;

#[Route('/usuarios')]
final class UserController extends AbstractController
{
    #[Route('/user', name: 'usuarios_listar')]
    #[IsGranted('ROLE_PROFESOR')]
    public function listarUsuarios(UserRepository $repo): Response
    {
        $usuarios = $repo->findAll();

        return $this->render('user/listar.html.twig', [
            'usuarios' => $usuarios,
        ]);
    }

    #[Route('/hacer-profesor/{id}', name: 'usuarios_hacer_profesor')]
    #[IsGranted('ROLE_PROFESOR')] // solo profesores pueden hacer esto
    public function hacerProfesor(User $user, EntityManagerInterface $em): Response
    {
        $user->setRoles(['ROLE_PROFESOR']); // asigna rol de profesor
        $em->flush();

        $this->addFlash('success', $user->getUsername() . ' ahora es profesor.');

        return $this->redirectToRoute('usuarios_listar');
    }
}
