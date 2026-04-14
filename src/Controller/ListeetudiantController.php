<?php

namespace App\Controller;

use App\Form\ContactetudiantType;
use App\Form\EtudiantinscritType;
use App\Form\RelanceType;
use App\Repository\InscriptionRepository;
use App\Service\PDFService;
use Dompdf\Dompdf;
use Dompdf\Options;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/listeetudiant')]
class ListeetudiantController extends AbstractController
{
    private $PDFService;

    public function __construct(PDFService $PDFService)
    {
        $this->PDFService = $PDFService;
    }
    #[Route('/', name: 'app_listeetudiant')]
    public function index(): Response
    {
        return $this->render('listeetudiant/index.html.twig', [
            'titles' => '',
        ]);
    }
    #[Route('/listeassure', name: 'app_listeetudiant_assure')]
    public function assure(Request $request, InscriptionRepository $inscriptionRepository): Response
    {
        $ids = $this->getUser()->getSiteiua()->getId();
        $form = $this->createForm(EtudiantinscritType::class);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $choix = $request->request->get('action');
            $data = $form->getData();
            if ($choix == 'ok') 
            {
                $datdeb = $data['datdeb'];
                $datfin = $data['datfin'];
                $anneescolaire = $data['anneescolaire']->getLibelleannee();
                $idannee = $data['anneescolaire']->getId();
                $classe = $data['classe']->getCodegrclass();
                $inscription = $inscriptionRepository->findByAssure($idannee, $classe, $datdeb, $datfin, $ids);
                $siteiua = $this->getUser()->getSiteiua();
                $base_url_image = $this->PDFService->getlogo();
                $pdfOptions = new Options();
                $pdfOptions->set('defaultFont', 'Arial');
                $dompdf = new Dompdf($pdfOptions);
                // Préparer le HTML pour le PDF
                $html = $this->renderView('listeetudiant/printassure.html.twig', [
                    'titles' => 'ETUDIANTS INSCRITS PAR CLASSE ET PAR PERIODE',
                    'annee' => $anneescolaire,
                    'classe' => $classe,
                    'datdeb' => $datdeb,
                    'datfin' => $datfin,
                    'inscription'=> $inscription,
                    'base_url' => $base_url_image,
                    'siteiua' => $siteiua,
                ]);

                $dompdf->loadHtml($html);
                $dompdf->setPaper('A4', 'landscape');
                $dompdf->render();

                $dompdf->stream("Liste des étudiants assurés.pdf", [
                    "Attachment" => false
                ]);
                exit;
            } else if ($choix == 'ans') {
                $anneescolaire = $data['anneescolaire']->getLibelleannee();
                $idannee = $data['anneescolaire']->getId();                
                $inscription = $inscriptionRepository->findByAssureAns($idannee, $ids);
                $siteiua = $this->getUser()->getSiteiua();
                $base_url_image = $this->PDFService->getlogo();
                $pdfOptions = new Options();
                $pdfOptions->set('defaultFont', 'Arial');
                $dompdf = new Dompdf($pdfOptions);
                // Préparer le HTML pour le PDF
                $html = $this->renderView('listeetudiant/printassureans.html.twig', [
                    'titles' => 'ETUDIANTS INSCRITS PAR CLASSE ET PAR PERIODE',
                    'annee' => $anneescolaire,
                    'inscription'=> $inscription,
                    'base_url' => $base_url_image,
                    'siteiua' => $siteiua,
                ]);

                $dompdf->loadHtml($html);
                $dompdf->setPaper('A4', 'landscape');
                $dompdf->render();

                $dompdf->stream("Liste des étudiants assurés.pdf", [
                    "Attachment" => false
                ]);
                exit;
            }
            
            // Do something with the data, like saving it to the database
        }
        return $this->render('listeetudiant/assure.html.twig', [
            'titles' => '',
            'form' => $form
        ]);
    }
    #[Route('/nationalite', name: 'app_listeetudiant_nationalite')]
    public function nationalite(Request $request, InscriptionRepository $inscriptionRepository): Response
    {
        $ids = $this->getUser()->getSiteiua()->getId();
        $form = $this->createForm(ContactetudiantType::class);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $data = $form->getData();
            $anneescolaire = $data['anneescolaires']->getLibelleannee();
            $idannee = $data['anneescolaires']->getId();
            $classe = $data['codclass']->getCodegrclass();
            $inscription = $inscriptionRepository->findByNationalite($idannee, $classe, $ids);
                $siteiua = $this->getUser()->getSiteiua();
                $base_url_image = $this->PDFService->getlogo();
                $pdfOptions = new Options();
                $pdfOptions->set('defaultFont', 'Arial');
                $dompdf = new Dompdf($pdfOptions);
                // Préparer le HTML pour le PDF
                $html = $this->renderView('listeetudiant/printnationalite.html.twig', [
                    'titles' => 'EFFECTIF DES ETUDIANTS PAR CLASSE,GENRE,NATIONALITE',
                    'annee' => $anneescolaire,
                    'classe' => $classe,
                    'inscription'=> $inscription,
                    'base_url' => $base_url_image,
                    'siteiua' => $siteiua,
                ]);

                $dompdf->loadHtml($html);
                $dompdf->setPaper('A4', 'landscape');
                $dompdf->render();

                $dompdf->stream("Liste des étudiants assurés.pdf", [
                    "Attachment" => false
                ]);
                exit;
            
            
            // Do something with the data, like saving it to the database
        }
        return $this->render('listeetudiant/nationalite.html.twig', [
            'titles' => '',
            'form' => $form
        ]);
    }
     #[Route('/etranger', name: 'app_listeetudiant_etranger')]
    public function etranger(Request $request, InscriptionRepository $inscriptionRepository): Response
    {
        $ids = $this->getUser()->getSiteiua()->getId();
        $form = $this->createForm(RelanceType::class);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $data = $form->getData();
            $anneescolaire = $data['anneescolaire']->getLibelleannee();
            $idannee = $data['anneescolaire']->getId();
            $inscription = $inscriptionRepository->findByEtranger($idannee , $ids);
                $siteiua = $this->getUser()->getSiteiua();
                $base_url_image = $this->PDFService->getlogo();
                $pdfOptions = new Options();
                $pdfOptions->set('defaultFont', 'Arial');
                $dompdf = new Dompdf($pdfOptions);
                // Préparer le HTML pour le PDF
                $html = $this->renderView('listeetudiant/printetranger.html.twig', [
                    'titles' => 'LISTE DES ETUDIANTS ETRANGERS',
                    'annee' => $anneescolaire,
                    'inscription'=> $inscription,
                    'base_url' => $base_url_image,
                    'siteiua' => $siteiua,
                ]);

                $dompdf->loadHtml($html);
                $dompdf->setPaper('A4', 'landscape');
                $dompdf->render();

                $dompdf->stream("Liste des étudiants etrangers.pdf", [
                    "Attachment" => false
                ]);
                exit;
            
            
            // Do something with the data, like saving it to the database
        }
        return $this->render('listeetudiant/etranger.html.twig', [
            'titles' => '',
            'form' => $form
        ]);
    }

}
