<?php

namespace App\Controller;

use App\Form\AnneebacType;
use App\Repository\EtudiantRepository;
use App\Repository\InscriptionRepository;
use App\Service\PDFService;
use Dompdf\Dompdf;
use Dompdf\Options;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class AnneebacController extends AbstractController
{
    private $PDFService;

    public function __construct(PDFService $PDFService)
    {
        $this->PDFService = $PDFService;
    }
    #[Route('/anneebac', name: 'app_anneebac',)]
    public function index(Request $request, EtudiantRepository $etudiantRepository, InscriptionRepository $inscriptionRepository): Response
    {
        $form = $this->createForm(AnneebacType::class);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {

            $objannee = $form->get('anneescolaire')->getData();
            $objniveau = $form->get('niveau')->getData();
            $niveau = null;
            $matetud = null;
            $annee = null;
            $idannee = $objannee->getId();
            $idniveau = $objniveau->getId();
            $niveau = $objniveau->getLibelleniveau();
            $annee = $objannee->getLibelleannee();
            $ids = $this->getUser()->getSiteiua()->getId();
            $inscription = $inscriptionRepository->findbyanneebac($idannee,$idniveau, $ids);
            // foreach ($inscription as $inscriptions) {
            //     $matetud = $inscriptions->getMatetud();
            //     // Récupérer les informations de l'étudiant
            //     $etudiants = $etudiantRepository->findBy(['matetud' => $matetud], ['nometud' => 'ASC']);
            //         foreach ($etudiants as $etudiant) {
            //             // Combiner les informations de l'inscription et de l'étudiant
            //                 $inscriptions->nom = $etudiant->getNometud();
            //                 $inscriptions->prenom = $etudiant->getPrenometud();
            //                 $inscriptions->contactetudiant = $etudiant->getContactetudiant();
            //                 $inscriptions->anneebac = $etudiant->getAnneeobtbac();
            //                 $inscriptions->ecoleprove = $etudiant->getEcoleprove();
            //                 $inscriptions->villebac = $etudiant->getVillebac();
            //         }
            // }

            //Recuperation du site
            $siteiua = $this->getUser()->getSiteiua();
            $base_url_image = $this->PDFService->getlogo();

            $pdfOptions = new Options();
            $pdfOptions->set('defaultFont', 'Arial');
            $dompdf = new Dompdf($pdfOptions);
            // Préparer le HTML pour le PDF
            $html = $this->renderView('anneebac/print.html.twig', [
                'titles' => 'LISTE DES ETUDIANTS',
                'niveau' => $niveau,
                'annee' => $annee,
                'inscription' => $inscription,
                'base_url' => $base_url_image,
                'siteiua' => $siteiua,
            ]);
            // Charger le HTML dans Dompdf
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();

            $dompdf->stream("Liste des étudiant.pdf", [
                'Attachment' => false
            ]);
            exit;
        }
        return $this->render('anneebac/create.html.twig', [
            'titles' => 'année d\obtention du bac',
            'form' => $form,
        ]);
    }
}
