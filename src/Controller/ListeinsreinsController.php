<?php

namespace App\Controller;

use App\Form\CompteurattestationType;
use App\Repository\InscriptionRepository;
use App\Service\PDFService;
use Dompdf\Dompdf;
use Dompdf\Options;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ListeinsreinsController extends AbstractController
{
    private $PDFService;

    public function __construct(PDFService $PDFService)
    {
        $this->PDFService = $PDFService;
    }
    #[Route('/listeinsreins', name: 'app_listeinsreins')]
    public function index(Request $request, InscriptionRepository $inscriptionRepository): Response
    {
        $form= $this->createForm(CompteurattestationType::class);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $action = $request->request->get('action');
            $objannee = $form->get('anneescolaire')->getData();
            $datdeb = $form->get('datdeb')->getData();
            $datfin = $form->get('datfin')->getData();
            $idannee = $objannee->getId();
            $annee = $objannee->getLibelleannee();
            $ids = $this->getUser()->getSiteiua()->getId();
            if ($action == 'inscription') {
                $inscription = $inscriptionRepository->findbylistIns($idannee, $datdeb, $datfin, $ids);

                $siteiua = $this->getUser()->getSiteiua();
                $base_url_image = $this->PDFService->getlogo();
                $pdfOptions = new Options();
                $pdfOptions->set('defaultFont', 'Georgia');
                $dompdf = new Dompdf($pdfOptions);
    
                $html = $this->renderView('listeinsreins/print.html.twig', [
                    'titles' => 'INSCRIPTION',
                    'datdeb' => $datdeb,
                    'datfin' => $datfin,
                    'annee' => $annee,
                    'inscription' => $inscription,
                    'base_url' => $base_url_image,
                    'siteiua' => $siteiua,
                ]);
            } elseif ($action == 'reinscription') {
                $inscription = $inscriptionRepository->findbylistReins($idannee, $datdeb, $datfin, $ids);

                $siteiua = $this->getUser()->getSiteiua();
                $base_url_image = $this->PDFService->getlogo();
                $pdfOptions = new Options();
                $pdfOptions->set('defaultFont', 'Georgia');
                $dompdf = new Dompdf($pdfOptions);
    
                $html = $this->renderView('listeinsreins/print.html.twig', [
                    'titles' => 'REINSCRIPTION',
                    'datdeb' => $datdeb,
                    'datfin' => $datfin,
                    'annee' => $annee,
                    'inscription' => $inscription,
                    'base_url' => $base_url_image,
                    'siteiua' => $siteiua,
                ]);
            } 
            
            $dompdf->loadhtml($html);
            $dompdf->setPaper('A4', 'landscape');
            $dompdf->render();
            $dompdf->stream("liste des ...", [
                'Attachment' => false
            ]);
            exit;
        }
        return $this->render('listeinsreins/index.html.twig', [
            'titles' => '',
            'form' => $form->createView(),
        ]);
    }
}
