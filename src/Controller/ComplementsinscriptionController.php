<?php

namespace App\Controller;

use App\Form\ComplementsinscriptionType;
use App\Repository\OpdiversRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use App\Entity\Inscriptionformation;
use App\Form\InscriptionType;
use App\Form\OpdiversType;
use App\Repository\InscriptionRepository;

#[Route('/complementsinscription')]
class ComplementsinscriptionController extends AbstractController
{
    #[Route('/', name: 'app_complementsinscription_index', methods: ['GET'])]
    public function index(InscriptionRepository $inscriptionformation): Response
    {
        return $this->render('complementsinscription/index.html.twig', [
            'titles' => 'Complement Inscription',
            'opdiversList' => $inscriptionformation->findAll(),
        ]);
    }

    #[Route('/create', name: 'app_complementsinscription_create', methods: ['GET', 'POST'])]
    public function create(Request $request, EntityManagerInterface $entityManager): Response
    {
        $inscriptionformation = new Inscriptionformation(); // Nouvelle instance pour la création
        $form = $this->createForm(InscriptionType::class, $inscriptionformation);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $ids  = $this->getUser()->getSiteiua()->getId();
            $inscriptionformation->setSiteiua($ids);
            $entityManager->persist($inscriptionformation);
            $entityManager->flush();

            $this->addFlash('success', 'Complément d\'inscription créé avec succès.');
            return $this->redirectToRoute('app_complementsinscription_index');
        }

        return $this->render('complementsinscription/create.html.twig', [
            'titles' => 'Complement d\'inscription',
            'form' => $form->createView(),
        ]);
    }

    #[Route('/edit/{id}', name: 'app_complementsinscription_edit', methods: ['GET', 'POST'])]
    public function edit(Inscriptionformation $inscriptionformation, Request $request, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(ComplementsinscriptionType::class, $inscriptionformation);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            $this->addFlash('success', 'Complément d\'inscription modifié avec succès.');
            return $this->redirectToRoute('app_complementsinscription_index');
        }

        return $this->render('complementsinscription/edit.html.twig', [
            'form' => $form->createView(),
            'opdivers' => $inscriptionformation,
        ]);
    }

    #[Route('/delete/{id}', name: 'app_complementsinscription_delete', methods: ['POST'])]
    public function delete(inscriptionformation $inscriptionformation, Request $request, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete' . $inscriptionformation->getId(), $request->request->get('_token'))) {
            $entityManager->remove($inscriptionformation);
            $entityManager->flush();

            $this->addFlash('success', 'Complément d\'inscription supprimé avec succès.');
        }

        return $this->redirectToRoute('app_complementsinscription_index');
    }
}
