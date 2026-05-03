<?php

namespace App\Controller;

use App\Entity\Comment;
use App\Entity\Dislike;
use App\Entity\Favoris;
use App\Entity\Like;
use App\Entity\Performed;
use App\Entity\Sound;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_USER')]
class PlayerController extends AbstractController
{
    #[Route('/controls/{id}/like', name: 'like', methods: ['POST'])]
    public function like(Sound $sound, EntityManagerInterface $em): JsonResponse
    {
        /** @var \App\Entity\User $user */
        $user = $this->getUser();

        if ($sound->isLikedByUser($user)) {
            $like = $em->getRepository(Like::class)->findOneBy(['user' => $user, 'sound' => $sound]);
            if ($like) {
                $em->remove($like);
                $em->flush();
            }
            return $this->json(['liked' => false, 'likes' => $sound->getLikes()->count()]);
        }

        // Retirer le dislike s'il existe
        $dislike = $em->getRepository(Dislike::class)->findOneBy(['user' => $user, 'sound' => $sound]);
        if ($dislike) {
            $em->remove($dislike);
        }

        $like = (new Like())->setUser($user)->setSound($sound);
        $em->persist($like);
        $em->flush();

        return $this->json(['liked' => true, 'likes' => $sound->getLikes()->count()]);
    }

    #[Route('/controls/{id}/dislike', name: 'dislike', methods: ['POST'])]
    public function dislike(Sound $sound, EntityManagerInterface $em): JsonResponse
    {
        /** @var \App\Entity\User $user */
        $user = $this->getUser();

        if ($sound->isDislikedByUser($user)) {
            $dislike = $em->getRepository(Dislike::class)->findOneBy(['user' => $user, 'sound' => $sound]);
            if ($dislike) {
                $em->remove($dislike);
                $em->flush();
            }
            return $this->json(['disliked' => false, 'dislikes' => $sound->getDislikes()->count()]);
        }

        // Retirer le like s'il existe
        $like = $em->getRepository(Like::class)->findOneBy(['user' => $user, 'sound' => $sound]);
        if ($like) {
            $em->remove($like);
        }

        $dislike = (new Dislike())->setUser($user)->setSound($sound);
        $em->persist($dislike);
        $em->flush();

        return $this->json(['disliked' => true, 'dislikes' => $sound->getDislikes()->count()]);
    }

    #[Route('/controls/{id}/comment', name: 'comment', methods: ['POST'])]
    public function comment(Sound $sound, Request $request, EntityManagerInterface $em): JsonResponse
    {
        /** @var \App\Entity\User $user */
        $user = $this->getUser();

        if ($sound->isCommentedByUser($user)) {
            return $this->json(['error' => 'Vous avez déjà commenté ce son.'], 403);
        }

        $content = trim(htmlspecialchars($request->request->getString('content'), ENT_QUOTES, 'UTF-8'));
        if (empty($content)) {
            return $this->json(['error' => 'Le commentaire ne peut pas être vide.'], 400);
        }

        $comment = (new Comment())
            ->setContent($content)
            ->setAuthor($user)
            ->setSound($sound);

        $em->persist($comment);
        $em->flush();

        return $this->json([
            'pseudo' => $user->getPseudo(),
            'content' => $comment->getContent(),
            'createdAt' => $comment->getCreatedAt()->format('d/m/Y H:i'),
        ]);
    }

    #[Route('/controls/{id}/played', name: 'played', methods: ['POST'])]
    public function played(Sound $sound, Request $request, EntityManagerInterface $em): JsonResponse
    {
        $ip = $request->getClientIp() ?? '0.0.0.0';

        if (!$sound->isPerformedByIp($ip)) {
            $performed = (new Performed())->setIp($ip)->setSound($sound);
            $em->persist($performed);
            $sound->incrementPlayed();
            $em->flush();
        }

        return $this->json(['played' => $sound->getPlayed()]);
    }

    #[Route('/controls/{id}/favoris', name: 'favoris', methods: ['POST'])]
    public function favoris(Sound $sound, EntityManagerInterface $em): JsonResponse
    {
        /** @var \App\Entity\User $user */
        $user = $this->getUser();

        if ($sound->isFavorisedByUser($user)) {
            $favori = $em->getRepository(Favoris::class)->findOneBy(['user' => $user, 'sound' => $sound]);
            if ($favori) {
                $em->remove($favori);
                $em->flush();
            }
            return $this->json(['favorised' => false]);
        }

        $favori = (new Favoris())->setUser($user)->setSound($sound);
        $em->persist($favori);
        $em->flush();

        return $this->json(['favorised' => true]);
    }
}
