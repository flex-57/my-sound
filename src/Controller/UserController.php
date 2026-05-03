<?php

namespace App\Controller;

use App\Entity\Sound;
use App\Entity\User;
use App\Service\Pagination;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class UserController extends AbstractController
{
    #[Route('/user/{slug}/{page}', name: 'user_show', requirements: ['page' => '\d+'])]
    public function index(#[MapEntity(mapping: ['slug' => 'slug'])] User $user, Pagination $pagination, int $page = 1): Response
    {
        if ($this->getUser() === $user) {
            return $this->redirectToRoute('account_index');
        }

        $pagination
            ->setEntityClass(Sound::class)
            ->setCurrentPage($page)
            ->setLimit(5)
            ->setCriteria(['author' => $user]);

        return $this->render('user/show_user.html.twig', [
            'user' => $user,
            'sounds' => $pagination->getData(),
            'pages' => $pagination->getPages(),
            'currentPage' => $page,
            'route' => 'user_show',
            'routeParams' => ['slug' => $user->getSlug()],
        ]);
    }
}
