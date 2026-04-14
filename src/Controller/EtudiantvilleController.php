<?php

namespace App\Controller;

use App\Entity\Inscription;
use App\Form\EtatreductionsType;
use App\Repository\InscriptionRepository;
use Dompdf\Dompdf;
use Dompdf\Options;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class EtudiantvilleController extends AbstractController
{
    #[Route('/etudiantville', name: 'app_etudiantville')]
    public function index(Request $request, InscriptionRepository $inscriptionRepository): Response
    {
        $form = $this->createForm(EtatreductionsType::class);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $action = $request->request->get('action');
            $objannee = $form->get('anneescolaire')->getData();
            $idannee = $objannee->getId();
            $annee = $objannee->getLibelleannee();
            $ids = $this->getUser()->getSiteiua()->getId();

            if ($action == 'inscription') {
              $inscription = $inscriptionRepository->findbyEtudVilleIns($idannee, $ids);
              $pdfOptions = new Options();
              $pdfOptions->set('defaultFont', 'Georgia');
              $dompdf = new Dompdf($pdfOptions);
  
              $html = $this->renderView('etudiantville/print.html.twig', [
                  'titles' => 'LISTE DES ETUDIANTS (INSCRIPTION)',
                  'annee' => $annee,
                  'inscription' => $inscription,
              ]);
            } elseif ($action === 'reinscription') {
                $inscription = $inscriptionRepository->findbyEtudVilleReins($idannee, $ids);
                $pdfOptions = new Options();
                $pdfOptions->set('defaultFont', 'Georgia');
                $dompdf = new Dompdf($pdfOptions);
    
                $html = $this->renderView('etudiantville/print.html.twig', [
                    'titles' => 'LISTE DES ETUDIANTS (REINSCRIPTION)',
                    'annee' => $annee,
                    'inscription' => $inscription,
                ]);
            } elseif ($action === 'tous') {
                $inscription = $inscriptionRepository->findbyEtudVille($idannee, $ids);
                $pdfOptions = new Options();
                $pdfOptions->set('defaultFont', 'Georgia');
                $dompdf = new Dompdf($pdfOptions);
    
                $html = $this->renderView('etudiantville/print.html.twig', [
                    'titles' => 'LISTE DES ETUDIANTS',
                    'annee' => $annee,
                    'inscription' => $inscription,
                ]);
            }


            $dompdf->loadhtml($html);
            $dompdf->setPaper('A4', 'landscape');
            $dompdf->render();
            $dompdf->stream("liste des Etudiants", [
                'Attachment' => false
            ]);
            exit;
        }
        return $this->render('etudiantville/index.html.twig', [
            'titles' => 'Etudiantville',
            'form' => $form,
        ]);
    }
}
