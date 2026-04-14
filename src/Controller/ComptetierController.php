<?php

namespace App\Controller;

use App\Form\ComptetierType;
use App\Repository\InscriptionRepository;
use App\Service\PDFService;
use Dompdf\Dompdf;
use Dompdf\Options;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ComptetierController extends AbstractController
{
    private $PDFService;

    public function __construct(PDFService $PDFService)
    {
        $this->PDFService = $PDFService;
    }
    #[Route('/comptetier', name: 'app_comptetier')]
    public function index(Request $request, InscriptionRepository $inscriptionRepository): Response
    {
        $form = $this->createForm(ComptetierType::class);
        $form->handleRequest($request);
        if ($form->isSubmitted() &&  $form->isValid()) {
            $datdeb = $form->get('datdeb')->getData();
            $datfin = $form->get('datfin')->getData();
            $ids = $this->getUser()->getSiteiua()->getId();
            $inscription = $inscriptionRepository->findByPeriodForCompteurTier($datdeb, $datfin,$ids);

       //Recuperation du site
            $siteiua = $this->getUser()->getSiteiua();
            $base_url_image = $this->PDFService->getlogo();

            $pdfOptions = new Options();
            $pdfOptions->set('defaultFont', 'Arial');
            $dompdf = new Dompdf($pdfOptions);
            // Préparer le HTML pour le PDF
            $html = $this->renderView('comptetier/print.html.twig', [
                'titles' => 'Liste des Comptes Tier',
                'datdeb' => $datdeb,
                'datfin' => $datfin,
                'inscription' => $inscription,
                'base_url' => $base_url_image,
                'siteiua' => $siteiua,
            ]);
            // Charger le HTML dans Dompdf
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();

            $dompdf->stream("Liste des Comptes Tier.pdf", [
                'Attachment' => false
            ]);
            exit;
        }
        return $this->render('comptetier/index.html.twig', [
            'titles' => 'Compte Tier',
            'form' => $form
        ]);
    }
}
