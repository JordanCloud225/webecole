<?php

namespace App\Controller;

use App\Form\EtatsuiviType;
use App\Form\SituationechanneeType;
use App\Form\SituationecheanceType;
use App\Repository\EtudiantRepository;
use App\Repository\InscriptionRepository;
use App\Service\PDFService;
use Dompdf\Dompdf;
use Dompdf\Options;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/echeance')]
class EcheanceController extends AbstractController
{
    private $PDFService;

    public function __construct(PDFService $PDFService)
    {
        $this->PDFService = $PDFService;
    }
    #[Route('/', name:'app_echeance', methods: ['GET', 'POST'])]
    public function index(Request $request, InscriptionRepository $inscriptionRepository): Response
    {
        return $this->render('echeance/index.html.twig', [
            'titles' => 'Echeance ',
        ]);
    }
    #[Route('/individuel', name:'app_echeance_indiviuel', methods: ['GET', 'POST'])]
    public function echind(Request $request, InscriptionRepository $inscriptionRepository): Response
    {
        $form = $this->createForm(EtatsuiviType::class);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $objannee = $form->get('anneescolaire')->getData();
            $objetudiant = $form->get('matetud')->getData();
            $idannee= $objannee->getId();
            $annee= $objannee->getLibelleannee();
            $matricule= $objetudiant->getMatetud();
            $ids = $this->getUser()->getSiteiua()->getId();
            $inscription = $inscriptionRepository->findbyEcheanceIndividuel($idannee,$matricule,$ids);
            $siteiua = $this->getUser()->getSiteiua();
            $base_url_image = $this->PDFService->getlogo();

            $pdfOptions = new Options();
            $pdfOptions->set('defaultFont', 'Calibri');
            $dompdf = new Dompdf($pdfOptions);

            $html = $this->renderView('echeance/printindividuel.html.twig', [
                'titles' => 'ECHEANCE',
                'inscription' => $inscription,
                'base_url' => $base_url_image,
                'siteiua' => $siteiua,
            ]);

            $dompdf->loadhtml($html);
            $dompdf->setPaper('A4', 'landscape');
            $dompdf->render();
            $dompdf->stream("Echeance Individuel", [
                'Attachment' => false
            ]);
            exit;
        }

        return $this->render('echeance/individuel.html.twig', [
            'titles' => 'Echéance Individuel',
            'form' => $form,
        ]);
    }
    #[Route('/echeanceparclasse', name:'app_echeance_situationclasse', methods: ['GET', 'POST'])]
    public function sitclasse(Request $request, InscriptionRepository $inscriptionRepository, EtudiantRepository $etudiantRepository): Response
    {
        $form = $this->createForm(SituationecheanceType::class);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $objannee = $form->get('anneescolaire')->getData();
            $objclasse = $form->get('classe')->getData();
            $mois = $form->get('echeance')->getData();
            $datdelai = $form->get('datdelai')->getData();
            $idannee= $objannee->getId();
            $annee= $objannee->getLibelleannee();
            $classe = $objclasse->getCodegrclass();
            $ids = $this->getUser()->getSiteiua()->getId();
            $ttotalpaye = 0;
            $tsolde = 0;
            $tmtecheance = 0;

            $inscription = $inscriptionRepository->findbyecheancesitclasse($idannee,$classe,$ids);
            foreach ($inscription as $inscriptions) {
                $matetud = $inscriptions->getMatetud();
                $etudiant = $etudiantRepository->findBy(['matetud' => $matetud]);
                foreach ($etudiant as $etudiants) {
                    $inscriptions->contact = $etudiants->getContactetudiant();
                }
                $tsolde += $inscriptions->getSolde();
                $ttotalpaye += $inscriptions->getTotmt();
                $tmtecheance += $inscriptions->getMontant();
            }
            $siteiua = $this->getUser()->getSiteiua();
            $base_url_image = $this->PDFService->getlogo();

            $pdfOptions = new Options();
            $pdfOptions->set('defaultFont', 'Calibri');
            $dompdf = new Dompdf($pdfOptions);

            $html = $this->renderView('echeance/printsitechclasse.html.twig', [
                'titles' => 'SOLDE DES ECHEANCES DES ETUDIANTS PAR CLASSE',
                'inscription' => $inscription,
                'classe' => $classe,
                'annee' => $annee,
                'tmtecheance' => $tmtecheance,
                'tsolde' => $tsolde,
                'ttotalpaye' => $ttotalpaye,
                'base_url' => $base_url_image,
                'siteiua' => $siteiua,
            ]);

            $dompdf->loadhtml($html);
            $dompdf->setPaper('A4', 'landscape');
            $dompdf->render();
            $dompdf->stream("Situation des Echeances", [
                'Attachment' => false
            ]);
            exit;
        }

        return $this->render('echeance/situationecheaneclasse.html.twig', [
            'titles' => 'Echéance Classe',
            'form' => $form,
        ]);
    }
    #[Route('/echeanceparannee', name:'app_echeance_situationannee', methods: ['GET', 'POST'])]
    public function sitannee(Request $request, InscriptionRepository $inscriptionRepository, EtudiantRepository $etudiantRepository): Response
    {
        $form = $this->createForm(SituationechanneeType::class);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $objannee = $form->get('anneescolaire')->getData();
            $mois = $form->get('echeance')->getData();
            $datdelai = $form->get('datdelai')->getData();
            $idannee= $objannee->getId();
            $annee= $objannee->getLibelleannee();
            $ids = $this->getUser()->getSiteiua()->getId();
            $ttotalpaye = 0;
            $tsolde = 0;
            $tmtecheance = 0;

            $inscription = $inscriptionRepository->findbyecheancesitannee($idannee,$ids);
            foreach ($inscription as $inscriptions) {
                $matetud = $inscriptions->getMatetud();
                $etudiant = $etudiantRepository->findBy(['matetud' => $matetud]);
                foreach ($etudiant as $etudiants) {
                    $inscriptions->contact = $etudiants->getContactetudiant();
                }
                $tsolde += $inscriptions->getSolde();
                $ttotalpaye += $inscriptions->getTotmt();
                $tmtecheance += $inscriptions->getMontant();
            }
            $siteiua = $this->getUser()->getSiteiua();
            $base_url_image = $this->PDFService->getlogo();

            $pdfOptions = new Options();
            $pdfOptions->set('defaultFont', 'Calibri');
            $dompdf = new Dompdf($pdfOptions);

            $html = $this->renderView('echeance/printsitchannee.html.twig', [
                'titles' => 'SOLDE DES ECHEANCES DES ETUDIANTS ',
                'inscription' => $inscription,
                'annee' => $annee,
                'tmtecheance' => $tmtecheance,
                'tsolde' => $tsolde,
                'ttotalpaye' => $ttotalpaye,
                'base_url' => $base_url_image,
                'siteiua' => $siteiua,
            ]);
            $dompdf->loadhtml($html);
            $dompdf->setPaper('A4', 'landscape');
            $dompdf->render();
            $dompdf->stream("Situation des Echeances", [
                'Attachment' => false
            ]);
            exit;
        }
        return $this->render('echeance/situationecheanceannee.html.twig', [
            'titles' => 'Echéance Année',
            'form' => $form,
        ]);
    }
}
