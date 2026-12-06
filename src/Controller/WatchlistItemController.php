<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\User;
use App\Entity\WatchlistItem;
use App\Form\WatchlistItemType;
use App\Repository\WatchlistItemRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/watchlist')]
#[IsGranted('ROLE_USER')]
final class WatchlistItemController extends AbstractController
{
    #[Route('', name: 'app_watchlist_index', methods: ['GET'])]
    public function index(WatchlistItemRepository $repository): Response
    {
        /** @var User $user */
        $user = $this->getUser();

        return $this->render('watchlist/index.html.twig', [
            'items' => $repository->findByUserWithMovie($user),
        ]);
    }

    #[Route('/nouveau', name: 'app_watchlist_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        /** @var User $user */
        $user = $this->getUser();

        $item = (new WatchlistItem())->setUser($user);
        $form = $this->createForm(WatchlistItemType::class, $item);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($item);
            $em->flush();

            $this->addFlash('success', 'Film ajouté à votre watchlist.');

            return $this->redirectToRoute('app_watchlist_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('watchlist/new.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/{id}/modifier', name: 'app_watchlist_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function edit(WatchlistItem $item, Request $request, EntityManagerInterface $em): Response
    {
        if ($item->getUser() !== $this->getUser() && !$this->isGranted('ROLE_ADMIN')) {
            throw $this->createAccessDeniedException();
        }

        $form = $this->createForm(WatchlistItemType::class, $item);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();

            $this->addFlash('success', 'Élément de watchlist mis à jour.');

            return $this->redirectToRoute('app_watchlist_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('watchlist/edit.html.twig', [
            'form' => $form,
            'item' => $item,
        ]);
    }

    #[Route('/{id}/supprimer', name: 'app_watchlist_delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function delete(WatchlistItem $item, Request $request, EntityManagerInterface $em): Response
    {
        if ($item->getUser() !== $this->getUser() && !$this->isGranted('ROLE_ADMIN')) {
            throw $this->createAccessDeniedException();
        }

        $token = $request->getPayload()->getString('_token');
        if ($this->isCsrfTokenValid('delete' . $item->getId(), $token)) {
            $em->remove($item);
            $em->flush();

            $this->addFlash('warning', 'Film retiré de votre watchlist.');
        }

        return $this->redirectToRoute('app_watchlist_index', [], Response::HTTP_SEE_OTHER);
    }
}