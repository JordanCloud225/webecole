<?php

namespace App\Controller;

use App\Form\BilanimpotsType;
use App\Repository\InscriptionRepository;
use App\Repository\PaiementRepository;
use App\Service\PDFService;
use Dompdf\Dompdf;
use Dompdf\Options;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class BilanimpotsController extends AbstractController
{
    private $PDFService;

    public function __construct(PDFService $PDFService)
    {
        $this->PDFService = $PDFService;
    }
    #[Route('/bilanimpots', name: 'app_bilanimpots')]
    public function index(Request $request, PaiementRepository $paiementRepository, InscriptionRepository $inscriptionRepository): Response
    {
        $form = $this->createform(BilanimpotsType::class);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $action = $request->request->get('action');
            $ids = $this->getUser()->getSiteiua()->getId();
            if ($action == 'detail') {
                $datdeb =  $form->get('datdeb1')->getData();
                $datfin =  $form->get('datfin1')->getData();
                $totalmontantverse = 0;
                $totalmontantespece = 0;
                $totalmontantcheque = 0;
                $totalmontantvirement = 0;
                $totalmontantautre = 0;
                $totalimpot = 0;
                $paiement = $paiementRepository->findByBilanImpotdetails($datdeb, $datfin,$ids);
                foreach ($paiement as $paiements) {
                    $totalmontantverse += $paiements[0]->getMontantverse();
                    $totalmontantespece += $paiements[0]->getMtespecech();
                    $totalmontantcheque += $paiements[0]->getMtchequech();
                    $totalmontantvirement += $paiements[0]->getMtvirementch();
                    $totalmontantautre += $paiements[0]->getMtautresch();
                    $totalimpot += $paiements[0]->getMtimpot();
                }
                //Recuperation du site
                $siteiua = $this->getUser()->getSiteiua();
                $base_url_image = $this->PDFService->getlogo();

                $pdfOptions = new Options();
                $pdfOptions->set('defaultFont', 'Georgia');
                $dompdf = new Dompdf($pdfOptions);

                $html = $this->renderView('bilanimpots/print.html.twig', [
                    'titles' => 'Bilan impots',
                    'datdeb' => $datdeb,
                    'datfin' => $datfin,
                    'paiement' => $paiement,
                    'totalmontantverse' => $totalmontantverse,
                    'totalmontantespece' => $totalmontantespece,
                    'totalmontantcheque' => $totalmontantcheque,
                    'totalmontantvirement' => $totalmontantvirement,
                    'totalmontantautre' => $totalmontantautre,
                    'totalimpot' => $totalimpot,
                    'base_url' => $base_url_image,
                    'siteiua' => $siteiua,
                ]);
                $dompdf->loadhtml($html);
                $dompdf->setPaper('A4', 'landscape');
                $dompdf->render();

                $dompdf->stream("Liste des Recetts arriéré", [
                    'Attachment' => false
                ]);
                exit;
            } elseif ($action == 'recap') {
                $datdeb =  $form->get('datdeb2')->getData();
                $datfin =  $form->get('datfin2')->getData();
            }
        }
        return $this->render('bilanimpots/index.html.twig', [
            'titles' => 'Bilan Impots',
            'form' => $form
        ]);
    }
}
