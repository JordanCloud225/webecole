<?php

namespace App\Controller;

use App\Form\BrouillardrecetteType;
use App\Repository\CumulcaissventeRepository;
use App\Repository\InscriptionRepository;
use App\Service\PDFService;
use Dompdf\Dompdf;
use Dompdf\Options;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class BrouillardventeController extends AbstractController
{
    private $PDFService;

    public function __construct(PDFService $PDFService)
    {
        $this->PDFService = $PDFService;
    }
    #[Route('/brouillardvente', name: 'app_brouillardvente')]
    public function index(Request $request, InscriptionRepository $inscriptionRepository, CumulcaissventeRepository $cumulcaissventeRepository): Response
    {
        
        $form = $this->createForm(BrouillardrecetteType::class);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $action = $request->request->get('action');
            $datdeb1 = $form->get('datdeb1')->getData();
            $datfin1 = $form->get('datfin1')->getData();
            $datdeb2 = $form->get('datdeb2')->getData();
            $datdeb2 = $form->get('datfin2')->getData();
            $ids = $this->getUser()->getSiteiua()->getId();

            if ($action === 'vente') {
                $inscription = $inscriptionRepository->findByPeriod($datdeb1, $datfin1, $ids);
                $totalcredit = 0;
                $totaldebit = 0;
                foreach ($inscription as $inscriptions) {
                    $totalcredit += $inscriptions->getMontantscolarite() + $inscriptions->getMontinscription();
                    $totaldebit +=  $inscriptions->getMtclient();
                }
                $siteiua = $this->getUser()->getSiteiua();
                $base_url_image = $this->PDFService->getlogo();

                $pdfOptions = new Options();
                $pdfOptions->set('defaultFont', 'Georgia');
                $dompdf = new Dompdf($pdfOptions);

                $html = $this->renderView('brouillardvente/printvente.html.twig', [
                    'titles' => 'Bilan Vente',
                    'datdeb' => $datdeb1,
                    'datfin' => $datfin1,
                    'base_url' => $base_url_image,
                    'siteiua' => $siteiua,
                    'inscription' => $inscription,
                    'totalcredit' => $totalcredit,
                    'totaldebit' => $totaldebit
                ]);

                $dompdf->loadhtml($html);
                $dompdf->setPaper('A4', 'landscape');
                $dompdf->render();

                $dompdf->stream("Liste des vente ", [
                    'Attachment' => false
                ]);
                exit;
            } elseif ($action === 'valider') {
                $cumulcaissvente = $cumulcaissventeRepository->findBy(['enattente' => 1, 'siteiua' => $ids]);
                $totaldebit = 0;
                $totalcredit = 0;
                foreach ($cumulcaissvente as $cumulcaissventes) {
                    $totaldebit = ($cumulcaissventes->getMtclient()) + ($cumulcaissventes->getMtvirementch());
                    $totalcredit = ($cumulcaissventes->getMontantscolarite()) + ($cumulcaissventes->getMontantinscript());
                }

                $siteiua = $this->getUser()->getSiteiua();
                $base_url_image = $this->PDFService->getlogo();

                $pdfOptions = new Options();
                $pdfOptions->set('defaultFont', 'Georgia');
                $dompdf = new Dompdf($pdfOptions);
                $total = 0;
                $html = $this->renderView('brouillardvente/printrecap.html.twig', [
                    'titles' => 'ETAT RECAPITULATIF DES RECETTES',
                    'datdeb' => $datdeb1,
                    'datfin' => $datfin1,
                    'base_url' => $base_url_image,
                    'siteiua' => $siteiua,
                    'cumulcaissvente' => $cumulcaissvente,
                    'totaldebit' => $totaldebit,
                    'totalcredit' => $totalcredit
                ]);

                $dompdf->loadhtml($html);
                $dompdf->setPaper('A4', 'portrait');
                $dompdf->render();

                $dompdf->stream("Liste des Recetts ", [
                    'Attachment' => false
                ]);
                exit;
            }
        }
        return $this->render('brouillardvente/index.html.twig', [
            'titles' => 'Brouillard vente',
            'form' => $form
        ]);
    }
}
