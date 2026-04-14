<?php

namespace App\Controller;

use App\Form\EtatsuiviType;
use App\Repository\EtudiantRepository;
use App\Repository\InscriptionRepository;
use App\Repository\PaiementRepository;
use App\Service\PDFService;
use Dompdf\Dompdf;
use Dompdf\Options;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class AttnonredevanceController extends AbstractController
{
    private $PDFService;

    public function __construct(PDFService $PDFService)
    {
        $this->PDFService = $PDFService;
    }
    #[Route('/attnonredevance', name: 'app_attnonredevance')]
    public function index(Request $request, InscriptionRepository $inscriptionRepository, EtudiantRepository $etudiantRepository, PaiementRepository $paiementRepository): Response
    {
        $form = $this->createForm(EtatsuiviType::class);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $choix = $request->request->get('action');
            $ids = $this->getUser()->getSiteiua()->getId();
            if ($choix == 'attestation') {
                $objannee = $form->get('anneescolaire')->getData();
                $objetud = $form->get('matetud')->getData();
                $idannee = $objannee->getId();
                $matetud = $objetud->getMatetud();
                $classe = null;
                $annee = null;
                $etudiant = $etudiantRepository->findByattnonredevance($idannee,$matetud,$ids);
                foreach ($etudiant as $etudiants) {
                    $matetud = $etudiants->getMatetud();
                    $inscription = $inscriptionRepository->findBy(['matetud' => $matetud]);
                        foreach ($inscription as $inscriptions) {
                            $classe = $inscriptions->getCodclass();
                            $annee = $inscriptions->getAnneescolaires()->getLibelleannee();
                        }
                }
                //Recuperation du site
                $siteiua = $this->getUser()->getSiteiua();
                $base_url_image = $this->PDFService->getlogo();

                $pdfOptions = new Options();
                $pdfOptions->set('defaultFont', 'Georgia');
                $dompdf = new Dompdf($pdfOptions);

                $html = $this->renderView('attnonredevance/print.html.twig', [
                    'titles' => 'Etat Suivi',
                    'classe' => $classe,
                    'annee' => $annee,
                    'matetud' => $matetud,
                    'base_url' => $base_url_image,
                    'siteiua' => $siteiua,
                ]);

                $dompdf->loadhtml($html);
                $dompdf->setPaper('A4', 'portrait');
                $dompdf->render();
                $dompdf->stream("Attestation de non redevance", [
                    'Attachment' => false
                ]);
                exit;
            }elseif ($choix == 'chronologique') {
                $objannee = $form->get('anneescolaire')->getData();
                $objetud = $form->get('matetud')->getData();
                $annee = $objannee->getLibelleannee();
                $idannee = $objannee->getId();
                $matetud = $objetud->getMatetud();
                $totalpaye = 0;
                $paiement = $paiementRepository->findBySuiviChronologique($matetud,$ids);
                foreach ($paiement as $paiements) {
                    $totalpaye += $paiements['totalpaye'];
                }
                $solde = end($paiement)['solde']; //dernier solde

                $base_url = $_SERVER['SYMFONY_DEFAULT_ROUTE_URL'];
                //Recuperation du site
                $siteiua = $this->getUser()->getSiteiua();
                $base_url_image = $this->PDFService->getlogo();

                $pdfOptions = new Options();
                $pdfOptions->set('defaultFont', 'Georgia');
                $dompdf = new Dompdf($pdfOptions);

                $html = $this->renderView('attnonredevance/printperiode.html.twig', [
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
                $dompdf->stream("Suivi de versements", [
                    'Attachment' => false
                ]);
                exit;
            }
        }
        return $this->render('attnonredevance/index.html.twig', [
            'titles' => 'Attestation de non redevance (Chronologique)',
            'form' => $form,
        ]);
    }
}