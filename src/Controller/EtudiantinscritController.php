<?php

namespace App\Controller;

use App\Form\CompteurattestationType;
use App\Form\EtudiantinscritType;
use App\Repository\EtudiantRepository;
use App\Repository\InscriptionRepository;
use App\Service\PDFService;
use Dompdf\Dompdf;
use Dompdf\Options;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/etudiantinscrit')]

class EtudiantinscritController extends AbstractController
{
    private $PDFService;

    public function __construct(PDFService $PDFService)
    {
        $this->PDFService = $PDFService;
    }
    #[Route('/', name: 'app_etudiantinscrit')]
    public function index(): Response
    {
        return $this->render('etudiantinscrit/index.html.twig', [
            'titles' => 'Etudiant inscrit',
        ]);
    }
    #[Route('/parclasse', name: 'app_etudiantinscrit_parclasse')]
    public function classe(Request $request, InscriptionRepository $inscriptionRepository, EtudiantRepository $etudiantRepository): Response
    {
        $form = $this->createForm(EtudiantinscritType::class);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $objannee = $form->get('anneescolaire')->getData();
            $annee = $objannee->getLibelleannee();
            $idannee = $objannee->getId();
            $objclasse = $form->get('classe')->getData();
            $classe = $objclasse->getCodegrclass();
            $datdeb = $form->get('datdeb')->getData();
            $datfin = $form->get('datfin')->getData();
            $ids = $this->getUser()->getSiteiua()->getId();
            $inscription = $inscriptionRepository->findbyetudinscritparclasse($idannee,$classe,$datdeb,$datfin,$ids);
            foreach ($inscription as $inscriptions) {
                $matetud = $inscriptions->getMatetud();
                $etudiant = $etudiantRepository->findby(['matetud' => $matetud]); 
                foreach ($etudiant as $etudiants) {
                    $inscriptions->contactetud = $etudiants->getContactetudiant();
                    $inscriptions->contactpere = $etudiants->getCelpere();
                    $inscriptions->contact = $etudiants->getContactwhatetud();
                    $inscriptions->contactcorresp = $etudiants->getCelcorrespondant();
                }
            }
            $siteiua = $this->getUser()->getSiteiua();
            $base_url_image = $this->PDFService->getlogo();

            $pdfOptions = new Options();
            $pdfOptions->set('defaultFont', 'Georgia');
            $dompdf = new Dompdf($pdfOptions);

            $html = $this->renderView('etudiantinscrit/printparclasse.html.twig', [
                'titles' => 'ETUDIANT INSCRIT PAR CLASSE ET PAR PERIODE',
                'annee' => $annee,
                'classe' => $classe,
                'datdeb' => $datdeb,
                'datfin' => $datfin,
                'inscription' => $inscription,
                'base_url' => $base_url_image,
                'siteiua' => $siteiua,
            ]);

            $dompdf->loadhtml($html);
            $dompdf->setPaper('A4', 'landscape');
            $dompdf->render();

            $dompdf->stream("Etudiant inscrit par classe ", [
                'Attachment' => false
            ]);
            exit;
        }
        return $this->render('etudiantinscrit/parclasse.html.twig', [
            'titles' => 'Etudiant inscrit par classe',
            'form' => $form,
        ]);
    }
    #[Route('/parannee', name: 'app_etudiantinscrit_parannee')]
    public function annee(Request $request, InscriptionRepository $inscriptionRepository, EtudiantRepository $etudiantRepository): Response
    {
        $form = $this->createForm(CompteurattestationType::class);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $objannee = $form->get('anneescolaire')->getData();
            $annee = $objannee->getLibelleannee();
            $idannee = $objannee->getId();
            $datdeb = $form->get('datdeb')->getData();
            $datfin = $form->get('datfin')->getData();
            $ids = $this->getUser()->getSiteiua()->getId();
            $inscription = $inscriptionRepository->findbyetudinscritparannee($idannee,$datdeb,$datfin,$ids);
            foreach ($inscription as $inscriptions) {
                $matetud = $inscriptions->getMatetud();
                $etudiant = $etudiantRepository->findby(['matetud' => $matetud]); 
                foreach ($etudiant as $etudiants) {
                    $inscriptions->contactetud = $etudiants->getContactetudiant();
                    $inscriptions->contactpere = $etudiants->getCelpere();
                    $inscriptions->contact = $etudiants->getContactwhatetud();
                    $inscriptions->contactcorresp = $etudiants->getCelcorrespondant();
                }
            }
            $siteiua = $this->getUser()->getSiteiua();
            $base_url_image = $this->PDFService->getlogo();

            $pdfOptions = new Options();
            $pdfOptions->set('defaultFont', 'Georgia');
            $dompdf = new Dompdf($pdfOptions);

            $html = $this->renderView('etudiantinscrit/printparannee.html.twig', [
                'titles' => 'ETUDIANT INSCRIT PAR CLASSE ET PAR PERIODE',
                'annee' => $annee,
                'datdeb' => $datdeb,
                'datfin' => $datfin,
                'inscription' => $inscription,
                'base_url' => $base_url_image,
                'siteiua' => $siteiua,
            ]);

            $dompdf->loadhtml($html);
            $dompdf->setPaper('A4', 'landscape');
            $dompdf->render();

            $dompdf->stream("Etudiant inscrit par année ", [
                'Attachment' => false
            ]);
            exit;
        }
        return $this->render('etudiantinscrit/parannee.html.twig', [
            'titles' => 'Etudiant inscrit par classe',
            'form' => $form,
        ]);
    }
}
