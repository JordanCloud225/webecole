<?php

namespace App\Controller;

use App\Form\ListeformationcontinueType;
use App\Repository\EtudiantRepository;
use App\Repository\InscriptionRepository;
use App\Service\PDFService;
use Dompdf\Dompdf;
use Dompdf\Options;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ListeformationcontinueController extends AbstractController
{
    private $PDFService;

    public function __construct(PDFService $PDFService)
    {
        $this->PDFService = $PDFService;
    }
    #[Route('/listeformationcontinue', name: 'app_listeformationcontinue')]
    public function index(Request $request, InscriptionRepository $inscriptionRepository, EtudiantRepository $etudiantRepository): Response
    {
        $form = $this->createForm(ListeformationcontinueType::class);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $objannee = $form->get('anneescolaire')->getData();
            $annee = $objannee->getId();
            $objniveau = $form->get('niveau')->getData();
            $objclasse = $form->get('classe')->getData();
            $ids = $this->getUser()->getSiteiua()->getId();
            if (!empty($objannee) && $objniveau === null  && $objclasse === null) {

                $annees = $objannee->getLibelleannee();
                $inscription = $inscriptionRepository->findByAnneeFormation($annee,$ids);
                $etudinfo = [];

                if (!empty($inscription) and $inscription != null) {
                    foreach ($inscription as $inscriptions) {
                        $matetud = $inscriptions->getMatetud();
                        $etudiant = $etudiantRepository->findBy(['matetud' => $matetud]);
                        foreach ($etudiant as $etudiants) {
                            $inscriptions->celpere = $etudiants->getCelpere();
                            $inscriptions->celmere = $etudiants->getCelmere();
                            $inscriptions->celcor = $etudiants->getCelcorrespondant();
                            $inscriptions->contactetud = $etudiants->getContactetudiant();
                            $inscriptions->mail = $etudiants->getMail();
                        }
                    }
                    $etudinfo = array_merge($etudinfo, $inscription);

                    $siteiua = $this->getUser()->getSiteiua();
                    $base_url_image = $this->PDFService->getlogo();

                    $pdfOptions = new Options();
                    $pdfOptions->set('defaultFont', 'Georgia');
                    $dompdf = new Dompdf($pdfOptions);

                    $html = $this->renderView('listeformationcontinue/printannee.html.twig', [
                        'titles' => 'Liste des étudiants',
                        'annees' => $annees,
                        'etudinfo' => $etudinfo,
                        'base_url' => $base_url_image,
                        'siteiua' => $siteiua,
                    ]);

                    $dompdf->loadhtml($html);
                    $dompdf->setPaper('A4', 'landscape');
                    $dompdf->render();

                    $dompdf->stream("Liste des étudiants", [
                        'Attachment' => false
                    ]);
                }
                exit;
            } elseif (!empty($objniveau) && !empty($objannee) && $objclasse === null) {
                $niveau = $objniveau->getId();
                $niveaus = $objniveau->getLibelleniveau();
                $annees = $objannee->getLibelleannee();

                $inscription = $inscriptionRepository->findByNiveauFormation($annee, $niveau,$ids);
                $etudinfo = [];

                if (!empty($inscription) and $inscription != null) {
                    foreach ($inscription as $inscriptions) {
                        $matetud = $inscriptions->getMatetud();
                        $etudiant = $etudiantRepository->findBy(['matetud' => $matetud]);
                        foreach ($etudiant as $etudiants) {
                            $inscriptions->celpere = $etudiants->getCelpere();
                            $inscriptions->celmere = $etudiants->getCelmere();
                            $inscriptions->celcor = $etudiants->getCelcorrespondant();
                            $inscriptions->contactetud = $etudiants->getContactetudiant();
                            $inscriptions->mail = $etudiants->getMail();
                        }
                    }

                    $etudinfo = array_merge($etudinfo, $inscription);

                    $siteiua = $this->getUser()->getSiteiua();
                    $base_url_image = $this->PDFService->getlogo();

                    $pdfOptions = new Options();
                    $pdfOptions->set('defaultFont', 'Georgia');
                    $dompdf = new Dompdf($pdfOptions);

                    $html = $this->renderView('listeformationcontinue/printniveau.html.twig', [
                        'titles' => 'Liste des étudiants',
                        'niveau' => $niveaus,
                        'annees' => $annees,
                        'etudinfo' => $etudinfo,
                        'base_url' => $base_url_image,
                        'siteiua' => $siteiua,
                    ]);

                    $dompdf->loadhtml($html);
                    $dompdf->setPaper('A4', 'landscape');
                    $dompdf->render();

                    $dompdf->stream("Liste des étudiants", [
                        'Attachment' => false
                    ]);
                }
                exit;
            } elseif (!empty($objclasse) && !empty($objannee) && $objniveau === null) {
                $classe = $objclasse->getCodegrclass();
                $annees = $objannee->getLibelleannee();

                $inscription = $inscriptionRepository->findByClasseFormation($annee, $classe,$ids);
                $etudinfo = [];

                if (!empty($inscription) and $inscription != null) {
                    foreach ($inscription as $inscriptions) {
                        $matetud = $inscriptions->getMatetud();
                        $etudiant = $etudiantRepository->findBy(['matetud' => $matetud]);
                        foreach ($etudiant as $etudiants) {
                            $inscriptions->celpere = $etudiants->getCelpere();
                            $inscriptions->celmere = $etudiants->getCelmere();
                            $inscriptions->celcor = $etudiants->getCelcorrespondant();
                            $inscriptions->contactetud = $etudiants->getContactetudiant();
                            $inscriptions->mail = $etudiants->getMail();
                        }
                    }
                    $etudinfo = array_merge($etudinfo, $inscription);

                    $siteiua = $this->getUser()->getSiteiua();
                    $base_url_image = $this->PDFService->getlogo();

                    $pdfOptions = new Options();
                    $pdfOptions->set('defaultFont', 'Georgia');
                    $dompdf = new Dompdf($pdfOptions);

                    $html = $this->renderView('listeformationcontinue/printclasse.html.twig', [
                        'titles' => 'Liste des étudiants',
                        'classe' => $classe,
                        'annees' => $annees,
                        'etudinfo' => $etudinfo,
                        'base_url' => $base_url_image,
                        'siteiua' => $siteiua,
                    ]);

                    $dompdf->loadhtml($html);
                    $dompdf->setPaper('A4', 'landscape');
                    $dompdf->render();

                    $dompdf->stream("Liste des étudiants", [
                        'Attachment' => false
                    ]);
                    exit;
                }
            }else if (!empty($objclasse) && !empty($objniveau) && !empty($objannee) ) {
                
                $classe = $objclasse->getCodegrclass();
                $annees = $objannee->getLibelleannee();
                $niveaus = $objniveau->getId();
                $niveau = $objniveau->getLibelleniveau();

                $inscription = $inscriptionRepository->findByClasseNiveauFormation($annee, $classe, $niveaus, $ids);
                $etudinfo = [];

                if (!empty($inscription) and $inscription != null) {
                    foreach ($inscription as $inscriptions) {
                        $matetud = $inscriptions->getMatetud();
                        $etudiant = $etudiantRepository->findBy(['matetud' => $matetud]);
                        foreach ($etudiant as $etudiants) {
                            $inscriptions->celpere = $etudiants->getCelpere();
                            $inscriptions->celmere = $etudiants->getCelmere();
                            $inscriptions->celcor = $etudiants->getCelcorrespondant();
                            $inscriptions->contactetud = $etudiants->getContactetudiant();
                            $inscriptions->mail = $etudiants->getMail();
                        }
                    }
                    $etudinfo = array_merge($etudinfo, $inscription);

                    $siteiua = $this->getUser()->getSiteiua();
                    $base_url_image = $this->PDFService->getlogo();

                    $pdfOptions = new Options();
                    $pdfOptions->set('defaultFont', 'Georgia');
                    $dompdf = new Dompdf($pdfOptions);

                    $html = $this->renderView('listeformationcontinue/printclasseniveau.html.twig', [
                        'titles' => 'Liste des étudiants',
                        'classe' => $classe,
                        'niveau' => $niveau,
                        'annees' => $annees,
                        'etudinfo' => $etudinfo,
                        'base_url' => $base_url_image,
                        'siteiua' => $siteiua,
                    ]);

                    $dompdf->loadhtml($html);
                    $dompdf->setPaper('A4', 'landscape');
                    $dompdf->render();

                    $dompdf->stream("Liste des étudiants", [
                        'Attachment' => false
                    ]);
                    exit;
                }
            }
        }
        return $this->render('listeformationcontinue/index.html.twig', [
            'titles' => 'Liste formation continue',
            'form' => $form
        ]);
    }
}
