<?php

namespace App\Controller;

use App\Form\ListecontactType;
use App\Repository\InscriptionRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ListecontactController extends AbstractController
{
    #[Route('/listecontact', name: 'app_listecontact')]
    public function index(Request $request, InscriptionRepository $inscriptionRepository): Response
    {
        $ids = $this->getUser()->getSiteiua()->getId();
        $form = $this->createForm(ListecontactType::class,null,['ids' => $ids]);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            dd($form);
            $objannee = $form->get('anneescolaire')->getData();
            $objclasse = $form->get('classe')->getData();
            $objniveau = $form->get('niveau')->getData();
            $idannee = $objannee->getId();
            $idclasse = $objclasse->getId();
            $idniveau = $objniveau->getId();
            $annee = $objannee->getLibelleannee();
            $classe = $objclasse->getLibellefiliere();
            $niveau = $objniveau->getLibelleniveau();
            $inscriptions = $inscriptionRepository->findbyclassereprise($idannee, $classe, $ids);
        }
        return $this->render('listecontact/index.html.twig', [
            'titles' => '',
            'form' => $form->createView(),
        ]);
    }
}
