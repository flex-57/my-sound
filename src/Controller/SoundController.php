<?php

namespace App\Controller;

use App\Entity\Sound;
use App\Form\SoundType;
use App\Service\Pagination;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class SoundController extends AbstractController
{
    #[Route('/creations/{page}', name: 'sounds', requirements: ['page' => '\d+'])]
    public function sounds(Pagination $pagination, int $page = 1): Response
    {
        $pagination
            ->setEntityClass(Sound::class)
            ->setCurrentPage($page)
            ->setLimit(5);

        return $this->render('sound/list_all.html.twig', [
            'sounds' => $pagination->getData(),
            'pages' => $pagination->getPages(),
            'currentPage' => $page,
            'route' => 'sounds',
        ]);
    }

    #[Route('/creation/new', name: 'sound_create')]
    #[IsGranted('ROLE_USER')]
    public function soundCreate(Request $request, EntityManagerInterface $em): Response
    {
        $sound = new Sound();
        $form = $this->createForm(SoundType::class, $sound);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $file = $form->get('soundFile')->getData();
            $extension = $file->guessExtension() ?? $file->getClientOriginalExtension();
            $filename = bin2hex(random_bytes(16)) . '.' . $extension;

            try {
                $file->move($this->getParameter('sounds_directory'), $filename);
            } catch (FileException) {
                $this->addFlash('error', "Erreur lors de l'upload du fichier.");
                return $this->redirectToRoute('sound_create');
            }

            $sound->setExtension($extension)
                  ->setFilename($filename)
                  ->setAuthor($this->getUser());

            $em->persist($sound);
            $em->flush();

            $this->addFlash('success', 'Son "' . $sound->getTitle() . '" uploadé avec succès !');
            return $this->redirectToRoute('sound', ['slug' => $sound->getSlug()]);
        }

        return $this->render('sound/new.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/creation/{slug}', name: 'sound')]
    public function soundListen(#[MapEntity(mapping: ['slug' => 'slug'])] Sound $sound): Response
    {
        return $this->render('sound/listen.html.twig', [
            'sound' => $sound,
        ]);
    }

    #[Route('/sound/{slug}/delete', name: 'sound_delete', methods: ['POST'])]
    #[IsGranted('ROLE_USER')]
    public function delete(#[MapEntity(mapping: ['slug' => 'slug'])] Sound $sound, EntityManagerInterface $em): Response
    {
        if ($this->getUser() !== $sound->getAuthor()) {
            throw $this->createAccessDeniedException("Vous ne pouvez pas supprimer ce son.");
        }

        $filepath = $this->getParameter('sounds_directory') . '/' . $sound->getFilename();
        if (file_exists($filepath)) {
            unlink($filepath);
        }

        $em->remove($sound);
        $em->flush();

        $this->addFlash('success', 'Son supprimé.');
        return $this->redirectToRoute('account_index');
    }
}
