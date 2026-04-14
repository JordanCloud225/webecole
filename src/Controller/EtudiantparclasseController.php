<?php

namespace App\Controller;

use App\Form\CompteurattestationType;
use App\Form\EtudiantparclasseType;
use App\Repository\AnneescolaireRepository;
use App\Repository\InscriptionRepository;
use App\Service\PDFService;
use Dompdf\Dompdf;
use Dompdf\Options;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/etudiantparclasse')]

class EtudiantparclasseController extends AbstractController
{
    private $PDFService;

    public function __construct(PDFService $PDFService)
    {
        $this->PDFService = $PDFService;
    }
    #[Route('/', name: 'app_etudiantparclasse_index')]
    public function index(): Response
    {
        return $this->render('etudiantparclasse/index.html.twig', [
            'titles' => 'Nombre  d\'étudiants par classe',
        ]);
    }
    #[Route('/Annuel', name: 'app_etudiantparclasse')]
    public function annuel(Request $request, InscriptionRepository $inscriptionRepository, AnneescolaireRepository $anneescolaireRepository): Response
    {
        $form = $this->createForm(EtudiantparclasseType::class);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            
        $totalinscription = 0;
        
        $anneescolaires = $form->get('anneescolaire')->getData();
        $annee = $anneescolaires->getLibelleannee();
        $idanneescolaire = $anneescolaires->getId();
        $ids = $this->getUser()->getSiteiua()->getId();
        $inscription = $inscriptionRepository->findnombreEleveParClasse($idanneescolaire,$ids);
        foreach ($inscription as $value) {
            $totalinscription += $value['nombreEleves'];
        }
            $siteiua = $this->getUser()->getSiteiua();
            $base_url_image = $this->PDFService->getlogo();
            $pdfOptions = new Options();
            $pdfOptions->set('defaultFont', 'Arial');
            $dompdf = new Dompdf($pdfOptions);

            // Préparer le HTML pour le PDF
            $html = $this->renderView('etudiantparclasse/print.html.twig', [
                'annee' => $annee,
                'totalinscription' => $totalinscription,
                'inscription'=> $inscription,
                'base_url' => $base_url_image,
                'siteiua' => $siteiua,
            ]);

            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();

            $dompdf->stream("Nombre d'étudiant par classe (Annuel).pdf", [
                "Attachment" => false
            ]);
            exit;
        }
        return $this->render('etudiantparclasse/annuel.html.twig', [
            'titles' => '',
            'form' => $form->createView(),
        ]);
    }
    #[Route('/periodique', name: 'app_etudiantparclasse_periodique')]
    public function periodiqueparniveau(Request $request, InscriptionRepository $inscriptionRepository, AnneescolaireRepository $anneescolaireRepository): Response
    {
        
        $form = $this->createForm(CompteurattestationType::class);
        $form->handleRequest($request);

        $totalinscription = 0;
        
        if ($form->isSubmitted() && $form->isValid()) {
            
            $anneescolaires = $form->get('anneescolaire')->getData();
            $annee = $anneescolaires->getLibelleannee();
            $idanneescolaire = $anneescolaires->getId();
            $datdeb = $form->get('datdeb')->getData();
            $datfin = $form->get('datfin')->getData();
            $ids = $this->getUser()->getSiteiua()->getId();
            $inscription = $inscriptionRepository->findnombreEleveParClasseperodique($idanneescolaire,$datdeb,$datfin,$ids);
            foreach ($inscription as $value) {
                $totalinscription += $value['nombreEleves'];
               }
                $siteiua = $this->getUser()->getSiteiua();
                $base_url_image = $this->PDFService->getlogo();
                $pdfOptions = new Options();
                $pdfOptions->set('defaultFont', 'Arial');
                $dompdf = new Dompdf($pdfOptions);

                // Préparer le HTML pour le PDF
                $html = $this->renderView('etudiantparclasse/printperiode.html.twig', [
                    'annee' => $annee,
                    'datdeb' => $datdeb,
                    'datfin' => $datfin,
                    'inscription' => $inscription,
                    'totalinscription' => $totalinscription,
                    'base_url' => $base_url_image,
                    'siteiua' => $siteiua,
                ]);

                $dompdf->loadHtml($html);
                $dompdf->setPaper('A4', 'portrait');
                $dompdf->render();

                $dompdf->stream("Nombre d'étudiant par classe (Période).pdf", [
                    "Attachment" => false
                ]);
                exit;
            }
        return $this->render('etudiantparclasse/periodique.html.twig', [
            'titles' => '',
            'form' => $form,
        ]);
    }
    #[Route('/periodiqueniveau', name: 'app_etudiantparclasse_periodique_niveau')]
    public function periodique(Request $request, InscriptionRepository $inscriptionRepository, AnneescolaireRepository $anneescolaireRepository): Response
    {
        
        $form = $this->createForm(CompteurattestationType::class);
        $form->handleRequest($request);      
                                                                                                                                                                                                                                                   
        if ($form->isSubmitted() && $form->isValid()) {
            $totalinscription = 0;

            $anneescolaires = $form->get('anneescolaire')->getData();
            $annee = $anneescolaires->getLibelleannee();
            $idanneescolaire = $anneescolaires->getId();
            $datdeb = $form->get('datdeb')->getData();
            $datfin = $form->get('datfin')->getData();         
            $ids = $this->getUser()->getSiteiua()->getId();
            $inscription = $inscriptionRepository->findnombreEleveParClasseNiveauperodique($idanneescolaire,$datdeb,$datfin,$ids);
            foreach ($inscription as $value) {
                $totalinscription += $value['nombreEleves'];
            }
                $siteiua = $this->getUser()->getSiteiua();
                $base_url_image = $this->PDFService->getlogo();
                $pdfOptions = new Options();
                $pdfOptions->set('defaultFont', 'Arial');
                $dompdf = new Dompdf($pdfOptions);

                // Préparer le HTML pour le PDF
                $html = $this->renderView('etudiantparclasse/printniveau.html.twig', [
                    'annee' => $annee,
                    'datdeb' => $datdeb,
                    'datfin' => $datfin,
                    'anneescolaire' => $anneescolaires,
                    'totalinscription' => $totalinscription,
                    'inscription'=> $inscription,
                    'base_url' => $base_url_image,
                    'siteiua' => $siteiua,
                ]);

                $dompdf->loadHtml($html);
                $dompdf->setPaper('A4', 'portrait');
                $dompdf->render();

                $dompdf->stream("Nombre d'étudiant par niveau et classe (Période).pdf", [
                    "Attachment" => false
                ]);
                exit;
            }
        return $this->render('etudiantparclasse/niveau.html.twig', [
            'titles' => '',
            'form' => $form->createView(),
        ]);
    }
    #[Route('/indexedition', name: 'app_etudiantparclasse_indexedition')]
    public function indexedition(): Response
    {
        return $this->render('etudiantparclasse/indexedition.html.twig', [
            'titles' => '',
        ]);
    }
    #[Route('/periodiquefiliere', name: 'app_etudiantparclasse_periodique_filiere')]
    public function periodiquefiliere(Request $request, InscriptionRepository $inscriptionRepository, AnneescolaireRepository $anneescolaireRepository): Response
    {
        $form = $this->createForm(CompteurattestationType::class);
        $form->handleRequest($request);      
                                                                                                                                                                                                                                                   
        if ($form->isSubmitted() && $form->isValid()) {
            $totalinscription = 0;

            $anneescolaires = $form->get('anneescolaire')->getData();
            $annee = $anneescolaires->getLibelleannee();
            $idanneescolaire = $anneescolaires->getId();
            $datdeb = $form->get('datdeb')->getData();
            $datfin = $form->get('datfin')->getData();         
            $ids = $this->getUser()->getSiteiua()->getId();
            $inscription = $inscriptionRepository->findnombreEleveParClassefiliereperodique($idanneescolaire,$datdeb,$datfin,$ids);
            foreach ($inscription as $value) {
                $totalinscription += $value['nombreEleves'];
            }
                $siteiua = $this->getUser()->getSiteiua();
                $base_url_image = $this->PDFService->getlogo();
                $pdfOptions = new Options();
                $pdfOptions->set('defaultFont', 'Arial');
                $dompdf = new Dompdf($pdfOptions);

                // Préparer le HTML pour le PDF
                $html = $this->renderView('etudiantparclasse/printfiliere.html.twig', [
                    'annee' => $annee,
                    'datdeb' => $datdeb,
                    'datfin' => $datfin,
                    'anneescolaire' => $anneescolaires,
                    'totalinscription' => $totalinscription,
                    'inscription'=> $inscription,
                    'base_url' => $base_url_image,
                    'siteiua' => $siteiua,
                ]);

                $dompdf->loadHtml($html);
                $dompdf->setPaper('A4', 'portrait');
                $dompdf->render();

                $dompdf->stream("Nombre d'étudiant par filière et classe (Période).pdf", [
                    "Attachment" => false
                ]);
                exit;
            }
        return $this->render('etudiantparclasse/filiere.html.twig', [
            'titles' => '',
            'form' => $form->createView(),
        ]);
    }
}
