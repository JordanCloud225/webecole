<?php

namespace App\Controller;

use App\Form\ContactetudiantType;
use App\Form\EtatreductionsType;
use App\Repository\InscriptionRepository;
use App\Repository\PaiementRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/mensualite')]
class MensualiteController extends AbstractController
{
    #[Route('/', name: 'app_mensualite')]
    public function index(): Response
    {
        return $this->render('mensualite/index.html.twig', [
            'titles' => 'Mensualite index',
        ]);
    }
    #[Route('/parannee', name: 'app_mensualite_annee')]
    public function annee(Request $request, InscriptionRepository $inscriptionRepository, PaiementRepository $paiementRepository): Response
    {
        $form = $this->createForm(EtatreductionsType::class);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
           dd($form);
        }
        
        return $this->render('mensualite/annee.html.twig', [
            'titles' => 'Mensualité par année',
            'form' => $form,
        
        ]);
    }
    #[Route('/parclasse', name: 'app_mensualite_classe')]
    public function classe(Request $request, InscriptionRepository $inscriptionRepository, PaiementRepository $paiementRepository): Response
    {
        $form = $this->createForm(ContactetudiantType::class);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
           $objannee = $form->get('anneescolaire')->getData();
           $annee = $objannee->getLibelleannee();
           $inscription = $inscriptionRepository->findByMensualiteAnnee($annee);
        }
        
        return $this->render('mensualite/classe.html.twig', [
            'titles' => 'Mensualité par classe',
        
        ]);
    }
}
