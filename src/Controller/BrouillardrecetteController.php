<?php

namespace App\Controller;

use App\Form\BrouillardrecetteType;
use App\Repository\CumulcaissrecetteRepository;
use App\Repository\InscriptionRepository;
use App\Repository\PaiementRepository;
use App\Service\PDFService;
use Dompdf\Dompdf;
use Dompdf\Options;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class BrouillardrecetteController extends AbstractController
{
    private $PDFService;

    public function __construct(PDFService $PDFService)
    {
        $this->PDFService = $PDFService;
    }
    #[Route('/brouillardrecette', name: 'app_brouillardrecette')]
    public function index(Request $request, PaiementRepository $paiementRepository, InscriptionRepository $inscriptionRepository, CumulcaissrecetteRepository $cumulcaissrecetteRepository): Response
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
            $tmontant = 0;
            $tmontantverse = 0;
            $tsolde = 0;

            if ($action === 'suivi') {
                $paiement = $paiementRepository->findByPeriodSimple($datdeb1, $datfin1, $ids);
                if (!empty($paiement)) {
                    $etudinfos = [];
                    foreach ($paiement as $paiements) {
                        $matetud = $paiements->getMatetud();
                        $tmontantverse += $paiements->getMontantverse();
                        $matetud = $paiements->getMatetud();
                        $inscription = $inscriptionRepository->findBy(['matetud' => $matetud]);
                         foreach ($inscription as $inscriptions) { 
                            $paiements->nometud = $inscriptions->getNometud();
                            $paiements->prenometud = $inscriptions->getPrenometud();
                            $paiements->etudiants = $inscriptions->getEtudiants();
                            $paiements->montant = $inscriptions->getMontant();
                            $paiements->solde = $inscriptions->getSolde();
                            $tsolde += $inscriptions->getSolde();
                            $tmontant += $inscriptions->getMontant();
                        }
                    }
                    $etudinfos = array_merge($etudinfos, $paiement);
                }
                $siteiua = $this->getUser()->getSiteiua();
                $base_url_image = $this->PDFService->getlogo();

                $pdfOptions = new Options();
                $pdfOptions->set('defaultFont', 'Georgia');
                $dompdf = new Dompdf($pdfOptions);

                $html = $this->renderView('brouillardrecette/printsuivi.html.twig', [
                    'titles' => 'Bilan recette',
                    'datdeb' => $datdeb1,
                    'datfin' => $datfin1,
                    'etudinfos' => $etudinfos,
                    'tmontant' => $tmontant,
                    'tmontantverse' => $tmontantverse,
                    'tsolde' => $tsolde,
                    'base_url' => $base_url_image,
                    'siteiua' => $siteiua,
                ]);
                $dompdf->loadhtml($html);
                $dompdf->setPaper('A4', 'landscape');
                $dompdf->render();
                $dompdf->stream("Liste des Recetts ", [
                    'Attachment' => false
                ]);
                exit;
            } elseif ($action === 'recette') {
                $paiement = $paiementRepository->findForBrouillardRecette($datdeb1, $datfin1, $ids);
                if (!empty($paiement)) {
                    $etudinfos = [];
                    $tdebit = 0;
                    $tcredit = 0;
                    foreach ($paiement as $paiements) {
                        $matetud = $paiements->getMatetud();
                        $tdebit += $paiements->getMontantverse();
                        $tcredit += $paiements->getMtimpot();
                        $inscription = $inscriptionRepository->findBy(['matetud' => $matetud, 'enattente' => 1]);
                        foreach ($inscription as $inscriptions) {
                            $paiements->compteclient = $inscriptions->getCompteclient();
                            $paiements->nometud = $inscriptions->getNometud();
                            $paiements->prenometud = $inscriptions->getPrenometud();
                        }
                    }
                    $etudinfos = array_merge($etudinfos, $paiement);
                }

                $siteiua = $this->getUser()->getSiteiua();
                $base_url_image = $this->PDFService->getlogo();

                $pdfOptions = new Options();
                $pdfOptions->set('defaultFont', 'Georgia');
                $dompdf = new Dompdf($pdfOptions);
                $total = 0;
                $html = $this->renderView('brouillardrecette/printrecette.html.twig', [
                    'titles' => 'Bilan recette',
                    'datdeb' => $datdeb1,
                    'datfin' => $datfin1,
                    'etudinfos' => $etudinfos,
                    'tdebit' => $tdebit,
                    'tcredit' => $tcredit,
                    'base_url' => $base_url_image,
                    'siteiua' => $siteiua,
                ]);
                $dompdf->loadhtml($html);
                $dompdf->setPaper('A4', 'portrait');
                $dompdf->render();

                $dompdf->stream("Liste des Recetts ", [
                    'Attachment' => false
                ]);
                exit;
            } elseif ($action === 'valider') {
                $cumulcaissrecette = $cumulcaissrecetteRepository->findByRecapBrouillardRecette($ids);
                $totaldebit = 0;
                $totalcredit = 0;
                foreach ($cumulcaissrecette as $cumulcaissrecettes) {
                    $totaldebit = ($cumulcaissrecettes->getMtautresch()) + ($cumulcaissrecettes->getMtvirementch()) + ($cumulcaissrecettes->getMtchequech()) + ($cumulcaissrecettes->getMtespecech());
                    $totalcredit = ($cumulcaissrecettes->getMtimpot()) + ($cumulcaissrecettes->getMontantcaisse());
                }
                $siteiua = $this->getUser()->getSiteiua();
                $base_url_image = $this->PDFService->getlogo();

                $pdfOptions = new Options();
                $pdfOptions->set('defaultFont', 'Georgia');
                $dompdf = new Dompdf($pdfOptions);
                $total = 0;
                $html = $this->renderView('brouillardrecette/printrecap.html.twig', [
                    'titles' => 'ETAT RECAPITULATIF DES RECETTES',
                    'datdeb' => $datdeb1,
                    'datfin' => $datfin1,
                    'base_url' => $base_url_image,
                    'siteiua' => $siteiua,
                    'cumulcaissrecette' => $cumulcaissrecette,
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
        return $this->render('brouillardrecette/index.html.twig', [
            'titles' => 'Brouillard Recette',
            'form' => $form
        ]);
    }
}
