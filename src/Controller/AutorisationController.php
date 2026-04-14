<?php

namespace App\Controller;

use App\Form\AutorisationType;
use App\Repository\EtudiantRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/autorisation')]
class AutorisationController extends AbstractController
{
    #[Route('/', name: 'app_autorisation')]
    public function index(): Response
    {
        return $this->render('autorisation/index.html.twig', [
            'titles' => 'Autorisation Index',
        ]);
    }
    #[Route('/inscription', name: 'app_autorisation_inscription')]
    public function inscription(Request $request, EtudiantRepository $etudiantRepository, EntityManagerInterface $entitymanager): Response
    {
        $form = $this->createForm(AutorisationType::class);
        $form->handleRequest($request);
        if ($form->isSubmitted() &&$form->isValid()) {
            $objetud = $form->get('matricule')->getData();
            $matetud = $objetud->getMatetud();
            $etudiant = $etudiantRepository->findOneBy(['matetud' => $matetud]);
            $check = $form->get('autorisation')->getData();
            if ($check) {
                $etudiant->setInscrire($check);
                $entitymanager->persist($etudiant);
                $entitymanager->flush();
                return $this->redirectToRoute('app_autorisation', [], Response::HTTP_SEE_OTHER);

            } else {
                return $this->redirectToRoute('app_autorisation_inscription', [], Response::HTTP_SEE_OTHER);
            }

        }
        return $this->render('autorisation/inscription.html.twig', [
            'titles' => '',
            'form' => $form,
        ]);
    }
}
