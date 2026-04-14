<?php

namespace App\Controller;

use App\Form\SoldeperiodetudiantType;
use App\Form\BilanarriereType;
use App\Repository\InscriptionRepository;
use App\Repository\PaiecumulRepository;
use App\Service\PDFService;
use Dompdf\Dompdf;
use Dompdf\Options;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/soldeperiodetudiant')]
class SoldeperiodetudiantController extends AbstractController
{
    private $PDFService;

    public function __construct(PDFService $PDFService)
    {
        $this->PDFService = $PDFService;
    }
    #[Route('/', name: 'app_soldeperiodetudiant')]
    public function index(): Response
    {
        return $this->render('soldeperiodetudiant/index.html.twig', [
            'titles' => 'Solde periodique des etudiants',
        ]);
    }
    #[Route('/classe', name: 'app_soldeperiodetudiant_classe')]
    public function classe(Request $request, InscriptionRepository $inscriptionRepository): Response
    {
        $form = $this->createForm(SoldeperiodetudiantType::class);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) 
        {
            $objanneescolaire = $form->get('anneescolaire')->getData();
            $idannee = $objanneescolaire->getId();
            $annee = $objanneescolaire->getLibelleannee();
            $objclasse = $form->get('classe')->getData();
            $classe = $objclasse->getCodegrclass();
            $datdeb = $form->get('datdeb')->getData();
            $datfin = $form->get('datfin')->getData();
            $ids = $this->getUser()->getSiteiua()->getId();
            $Ttotalpayé = 0;
            $Tmontant = 0;
            $Tsolde = 0;
            $inscription = $inscriptionRepository->findBysoldeperiodetud($idannee, $classe,$ids);
            foreach ($inscription as $inscriptions) {
                $Ttotalpayé += $inscriptions['totalMontantVerse'];
                 $Tmontant += $inscriptions[0]->getMontant();
                 $Tsolde += $inscriptions[0]->getSolde();
                 $inscriptions[0]->totalpaye = $inscriptions['totalMontantVerse'];
            }   

            $siteiua = $this->getUser()->getSiteiua();
            $base_url_image = $this->PDFService->getlogo();

            $pdfOptions = new Options();
            $pdfOptions->set('defaultFont', 'Georgia');
            $dompdf = new Dompdf($pdfOptions);

            $html = $this->renderView('soldeperiodetudiant/printclasse.html.twig', [
                'title' => 'SOLDE DES ETUDIANTS PERIODIQUE PAR CLASSE',
                    'datdeb' => $datdeb,
                    'datfin' => $datfin,
                    'annee' => $annee,
                    'classe' => $classe,
                    'Ttotalpayé' => $Ttotalpayé,
                    'Tmontant' => $Tmontant,
                    'Tsolde' => $Tsolde,
                    'inscriptions' => $inscription,
                    'base_url' => $base_url_image,
                    'siteiua' => $siteiua,
            ]);

            $dompdf->loadhtml($html);
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();

            $dompdf->stream("Solde des etudiant (periodique)", [
                'Attachment' => false
            ]);
            exit;
        }
        return $this->render('soldeperiodetudiant/classe.html.twig', [
            'titles' => 'Solde periode etudiant',
            'form' => $form
        ]);
    }
    #[Route('/annee', name: 'app_soldeperiodetudiant_annee')]
    public function annee(Request $request, InscriptionRepository $inscriptionRepository): Response
    {
        $form = $this->createForm(BilanarriereType::class);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) 
        {
            $objanneescolaire = $form->get('anneescolaire')->getData();
            $idannee = $objanneescolaire->getId();
            $annee = $objanneescolaire->getLibelleannee();
            $datdeb = $form->get('datdeb')->getData();
            $datfin = $form->get('datfin')->getData();
            $ids = $this->getUser()->getSiteiua()->getId();
            $Ttotalpayé = 0;
            $Tmontant = 0;
            $Tsolde = 0;
            $inscription = $inscriptionRepository->findBysoldeperiodetudan($idannee,$ids);
            foreach ($inscription as $inscriptions) {
                $Ttotalpayé += $inscriptions['totalMontantVerse'];
                 $Tmontant += $inscriptions[0]->getMontant();
                 $Tsolde += $inscriptions[0]->getSolde();
                 $inscriptions[0]->totalpaye = $inscriptions['totalMontantVerse'];
            }   
            $siteiua = $this->getUser()->getSiteiua();
            $base_url_image = $this->PDFService->getlogo();

            $pdfOptions = new Options();
            $pdfOptions->set('defaultFont', 'Georgia');
            $dompdf = new Dompdf($pdfOptions);

            $html = $this->renderView('soldeperiodetudiant/printannee.html.twig', [
                'title' => 'SOLDE DES ETUDIANTS PERIODIQUE PAR ANNEE',
                    'datdeb' => $datdeb,
                    'datfin' => $datfin,
                    'annee' => $annee,
                    'Ttotalpayé' => $Ttotalpayé,
                    'Tmontant' => $Tmontant,
                    'Tsolde' => $Tsolde,
                    'inscriptions' => $inscription,
                    'base_url' => $base_url_image,
                    'siteiua' => $siteiua,
            ]);

            $dompdf->loadhtml($html);
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();

            $dompdf->stream("Solde des etudiant (periodique)", [
                'Attachment' => false
            ]);
            exit;
        }
        return $this->render('soldeperiodetudiant/annee.html.twig', [
            'titles' => 'Solde periode etudiant',
            'form' => $form
        ]);
    }
}
