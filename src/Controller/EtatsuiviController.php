<?php

namespace App\Controller;

use App\Form\CompteurattestationType;
use App\Form\DatdebDatfinType;
use App\Form\EtatsuiviType;
use App\Repository\InscriptionRepository;
use App\Repository\PaiementRepository;
use App\Service\PDFService;
use Dompdf\Dompdf;
use Dompdf\Options;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/etatsuivi')]

class EtatsuiviController extends AbstractController
{
    private $PDFService;

    public function __construct(PDFService $PDFService)
    {
        $this->PDFService = $PDFService;
    }
    #[Route('/', name: 'app_etatsuivi')]
    public function index(): Response
    {
        return $this->render('etatsuivi/index.html.twig', [
            'titles' => 'Gestion des suivi',
        ]);
    }
    #[Route('/individuel', name: 'app_etatsuivi_individuel')]
    public function suiviindividuel(Request $request, PaiementRepository $paiementRepository, InscriptionRepository $inscriptionRepository): Response
    {
        $form = $this->createForm(EtatsuiviType::class);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $choix = $request->request->get('action');
            $ids = $this->getUser()->getSiteiua()->getId();

            if ($choix == 'individuel') {
                $objannee = $form->get('anneescolaire')->getData();
                $objetud = $form->get('matetud')->getData();
                $annee = $objannee->getLibelleannee();
                $idannee = $objannee->getId();
                $matetud = $objetud->getMatetud();
                $totalpaye = 0;
                $solde = 0;
                $paiement = $paiementRepository->findBySuiviIndividuel($annee,$matetud,$ids);
                foreach ($paiement as $paiements) {
                    $matetuds = $paiements->getMatetud();
                    $totalpaye += $paiements->getMontantverse();
                    $inscription = $inscriptionRepository->findBy(['matetud' => $matetuds]);
                        foreach ($inscription as $inscriptions) {
                            $paiements->nometud = $inscriptions->getNometud();
                            $paiements->prenometud = $inscriptions->getPrenometud();
                            $paiements->montant = $inscriptions->getMontant();
                            $solde = $inscriptions->getSolde();
                        }
                }
                $siteiua = $this->getUser()->getSiteiua();
                $base_url_image = $this->PDFService->getlogo();
    
                $pdfOptions = new Options();
                $pdfOptions->set('defaultFont', 'Georgia');
                $dompdf = new Dompdf($pdfOptions);
    
                $html = $this->renderView('etatsuivi/print.html.twig', [
                    'titles' => 'Etat Suivi',
                    'totalpaye' => $totalpaye,
                    'solde' => $solde,
                    'paiement' => $paiement,
                    'annee' => $annee,
                    'base_url' => $base_url_image,
                    'siteiua' => $siteiua,
                ]);
    
                $dompdf->loadhtml($html);
                $dompdf->setPaper('A4', 'portrait');
                $dompdf->render();
                $dompdf->stream("Suivi", [
                    'Attachment' => false
                ]);
                exit;
            }elseif ($choix == 'chronologique') {
                $objetud = $form->get('matetud')->getData();
                $matetud = $objetud->getMatetud();
                $totalpaye = 0;
                $paiement = $paiementRepository->findBySuiviChronologique($matetud,$ids);
                foreach ($paiement as $paiements) {
                    $totalpaye += $paiements['totalpaye'];
                }
                $solde = end($paiement)['solde'];  
                $annees = $paiementRepository->findbyfirstyear($matetud,$ids);
                $annee =$annees['annee'];
                $siteiua = $this->getUser()->getSiteiua();
                $base_url_image = $this->PDFService->getlogo();
    
                $pdfOptions = new Options();
                $pdfOptions->set('defaultFont', 'Georgia');
                $dompdf = new Dompdf($pdfOptions);
    
                $html = $this->renderView('etatsuivi/printchrono.html.twig', [
                    'titles' => 'Etat Suivi',
                    'totalpaye' => $totalpaye,
                    'solde' => $solde,
                    'paiement' => $paiement,
                    'annee' => $annee,
                    'base_url' => $base_url_image,
                    'siteiua' => $siteiua,
                ]);
    
                $dompdf->loadhtml($html);
                $dompdf->setPaper('A4', 'portrait');
                $dompdf->render();
                $dompdf->stream("Suivi des versements (Individuel)", [
                    'Attachment' => false
                ]);
                exit;
            }
        }
        return $this->render('etatsuivi/individuel.html.twig', [
            'titles' => 'Gestion des suivi',
            'form' => $form,
        ]);
    }
    #[Route('/periodique', name: 'app_etatsuivi_periodique')]
    public function suivichronologique(Request $request, PaiementRepository $paiementRepository, InscriptionRepository $inscriptionRepository): Response
    {
        $form = $this->createForm(CompteurattestationType::class);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $objannee = $form->get('anneescolaire')->getData();
            $datdeb = $form->get('datdeb')->getData();
            $datfin = $form->get('datfin')->getData();
            $annee = $objannee->getLibelleannee();
            $idannee = $objannee->getId();
            $ids = $this->getUser()->getSiteiua()->getId();
            $totalpaye = 0;
            $solde = 0;
            $paiement = $paiementRepository->findBySuiviPeriodique($idannee,$datdeb,$datfin,$ids);
            foreach ($paiement as $paiements) {
                $matetuds = $paiements->getMatetud();
                $totalpaye += $paiements->getMontantverse();
                $inscription = $inscriptionRepository->findBy(['matetud' => $matetuds]);
                    foreach ($inscription as $inscriptions) {
                        $paiements->nometud = $inscriptions->getNometud();
                        $paiements->prenometud = $inscriptions->getPrenometud();
                        $paiements->montant = $inscriptions->getMontant();
                        $solde = $inscriptions->getSolde();
                    }
            }
            $siteiua = $this->getUser()->getSiteiua();
                $base_url_image = $this->PDFService->getlogo();

            $pdfOptions = new Options();
            $pdfOptions->set('defaultFont', 'Georgia');
            $dompdf = new Dompdf($pdfOptions);

            $html = $this->renderView('etatsuivi/printperiodique.html.twig', [
                'titles' => 'Etat Suivi',
                'datdeb' => $datdeb,
                'datfin' => $datfin,
                'totalpaye' => $totalpaye,
                'solde' => $solde,
                'paiement' => $paiement,
                'annee' => $annee,
                'base_url' => $base_url_image,
                'siteiua' => $siteiua,
            ]);

            $dompdf->loadhtml($html);
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();
            $dompdf->stream("Suivi des versements (Periodique)", [
                'Attachment' => false
            ]);
            exit;
        }
        return $this->render('etatsuivi/periodique.html.twig', [
            'titles' => 'Gestion des suivi',
            'form' => $form,
        ]);
    }
    #[Route('/soldeedition', name: 'app_etatsuivi_soldeediton')]
    public function soldeedition(Request $request, PaiementRepository $paiementRepository, InscriptionRepository $inscriptionRepository): Response
    {
        $form = $this->createForm(EtatsuiviType::class);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $choix = $request->request->get('action');
            $ids = $this->getUser()->getSiteiua()->getId();
                $objetud = $form->get('matetud')->getData();
                $objannee = $form->get('anneescolaire')->getData();
                $annee = $objannee->getLibelleannee();
                $idannee = $objannee->getId();
                $matetud = $objetud->getMatetud();
                $totalpaye = 0;
                $paiement = $paiementRepository->findBysoldeedition($annee,$matetud,$ids);
                foreach ($paiement as $paiements) {
                    $totalpaye += $paiements['totalpaye'];
                }
                $solde = end($paiement)['solde'];  
                $annees = $paiementRepository->findbyfirstyear($matetud,$ids);
                $annee =$annees['annee'];
                $siteiua = $this->getUser()->getSiteiua();
                $base_url_image = $this->PDFService->getlogo();
    
                $pdfOptions = new Options();
                $pdfOptions->set('defaultFont', 'Georgia');
                $dompdf = new Dompdf($pdfOptions);
    
                $html = $this->renderView('etatsuivi/printchrono.html.twig', [
                    'titles' => 'Etat Suivi',
                    'totalpaye' => $totalpaye,
                    'solde' => $solde,
                    'paiement' => $paiement,
                    'annee' => $annee,
                    'base_url' => $base_url_image,
                    'siteiua' => $siteiua,
                ]);
    
                $dompdf->loadhtml($html);
                $dompdf->setPaper('A4', 'portrait');
                $dompdf->render();
                $dompdf->stream("Suivi des versements (Individuel)", [
                    'Attachment' => false
                ]);
                exit;
        }
        return $this->render('etatsuivi/soldeediton.html.twig', [
            'titles' => 'Gestion des suivi',
            'form' => $form,
        ]);
    }
}
