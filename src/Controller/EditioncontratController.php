<?php

namespace App\Controller;

use App\Form\DatdebDatfinType;
use App\Form\EtatreductionsType;
use App\Repository\ContratRepository;
use Dompdf\Dompdf;
use Dompdf\Options;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class EditioncontratController extends AbstractController
{
    #[Route('/editioncontrat', name: 'app_editioncontrat')]
    public function editioncontrat(Request $request, ContratRepository $contratRepository): Response
    {
        $form = $this->createForm(EtatreductionsType::class);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
           $objannee = $form->get('anneescolaire')->getData();
           $annee = $objannee->getLibelleannee();
           $idannee = $objannee->getId();
           $ids = $this->getUser()->getSiteiua()->getId();
           $totalcontrat = 0;
           $contrat = $contratRepository->findbyEdition($idannee, $ids);
           foreach ($contrat as $value) {
            $totalcontrat += $value['nombreEleves'];
           }
               $pdfOptions = new Options();
               $pdfOptions->set('defaultFont', 'Arial');
               $dompdf = new Dompdf($pdfOptions);

               // Préparer le HTML pour le PDF
               $html = $this->renderView('editioncontrat/print.html.twig', [
                   'annee' => $annee,
                   'totalcontrat' => $totalcontrat,
                   'contrat'=> $contrat,
               ]);

               $dompdf->loadHtml($html);
               $dompdf->setPaper('A4', 'portrait');
               $dompdf->render();

               $dompdf->stream("Edition_Contrat.pdf", [
                   "Attachment" => false
               ]);
               exit;
        }
        return $this->render('editioncontrat/index.html.twig', [
            'titles' => 'Edition Contrat',
            'form' => $form
        ]);
    }
    #[Route('/editioncontratperiodique', name: 'app_editioncontrat_periodique')]
    public function editioncontratperiodique(Request $request, ContratRepository $contratRepository): Response
    {
        $form = $this->createForm(DatdebDatfinType::class);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $datdeb = $form->get('datdeb')->getData();
            $datfin = $form->get('datfin')->getData();
           $ids = $this->getUser()->getSiteiua()->getId();
           $totalcontrat = 0;
           $contrat = $contratRepository->findbyEditionPeriode($datdeb, $datfin, $ids);
           foreach ($contrat as $value) {
            $totalcontrat += $value['nbrtypecontrat'];
           }
               $pdfOptions = new Options();
               $pdfOptions->set('defaultFont', 'Arial');
               $dompdf = new Dompdf($pdfOptions);

               // Préparer le HTML pour le PDF
               $html = $this->renderView('editioncontrat/printperiode.html.twig', [
                'datfin' => $datfin,
                'datdeb' => $datdeb,
                'totalcontrat' => $totalcontrat,
                'contrat'=> $contrat,
               ]);

               $dompdf->loadHtml($html);
               $dompdf->setPaper('A4', 'portrait');
               $dompdf->render();

               $dompdf->stream("Edition_Contrat.pdf", [
                   "Attachment" => false
               ]);
               exit;
        }
        return $this->render('editioncontrat/indexperiode.html.twig', [
            'titles' => 'Edition Contrat',
            'form' => $form
        ]);
    }
}
