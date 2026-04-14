<?php

namespace App\Controller;

use App\Form\ListcontactniveauType;
use App\Form\ListecontactType;
use App\Repository\EtudiantRepository;
use App\Repository\InscriptionRepository;
use App\Service\PDFService;
use Dompdf\Dompdf;
use Dompdf\Options;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ListcontactniveauController extends AbstractController
{
    private $PDFService;

    public function __construct(PDFService $PDFService)
    {
        $this->PDFService = $PDFService;
    }
    #[Route('/listcontactniveau', name: 'app_listcontactniveau')]
    public function index(Request $request, InscriptionRepository $inscriptionRepository, EtudiantRepository $etudiantRepository): Response
    {
        $ids = $this->getUser()->getSiteiua()->getId();
        $form = $this->createForm(ListcontactniveauType::class,null,['ids' => $ids]);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
        //recuperation des données du formulaire
        $choix = $request->request->all()['action'];
        $objannee = $form->get('anneescolaire')->getData();
        $idannee = $objannee->getId();
        $annee = $objannee->getLibelleannee();
        $objniveau = $form->get('niveau')->getdata();
        $idniveau = $objniveau->getId();
        $niveau = $objniveau->getLibelleniveau();
        $ids = $this->getUser()->getSiteiua()->getId();
        $etudinfo = [];
        if ($choix === "liste") {
           //recuperation des données selon les filtres
           $inscription = $inscriptionRepository->findByContactNiveau($idannee,$idniveau,$ids);
           foreach ($inscription as $inscriptions) {
               $matetud = $inscriptions->getMatetud();
               $etudiant = $etudiantRepository->findBy(['matetud' => $matetud]);
               foreach ($etudiant as $etudiants) {
                   $inscriptions->contact = $etudiants->getContactetudiant();
                   $inscriptions->celpere = $etudiants->getCelpere();
                   $inscriptions->celmere = $etudiants->getCelmere();
                   $inscriptions->celcorres = $etudiants->getCelcorrespondant(); 
                   $inscriptions->mail = $etudiants->getMail();
               }
           }
           $etudinfo = array_merge($etudinfo,$inscription);
       //création de l'etat
            $siteiua = $this->getUser()->getSiteiua();
            $base_url_image = $this->PDFService->getlogo();

                $pdfOptions = new Options();
                $pdfOptions->set('defaultFont', 'Georgia');
                $dompdf = new Dompdf($pdfOptions);

                $html = $this->renderView('listcontactniveau/print.html.twig', [
                    'titles' => 'LISTE DES CONTACTS',
                    'annee' => $annee,
                    'niveau' => $niveau,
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
        } else if ($choix === "contact") {
                       //recuperation des données selon les filtres
            $inscription = $inscriptionRepository->findByContactNiveau($idannee,$idniveau,$ids);
            foreach ($inscription as $inscriptions) {
                $matetud = $inscriptions->getMatetud();
                $etudiant = $etudiantRepository->findBy(['matetud' => $matetud]);
                foreach ($etudiant as $etudiants) {
                    $inscriptions->contact = $etudiants->getContactetudiant();
                    $inscriptions->celpere = $etudiants->getCelpere();
                    $inscriptions->celmere = $etudiants->getCelmere();
                    $inscriptions->celcorres = $etudiants->getCelcorrespondant(); 
                    $inscriptions->mail = $etudiants->getMail();
                }
            }
            $etudinfo = array_merge($etudinfo,$inscription);
        //création de l'etat
            $siteiua = $this->getUser()->getSiteiua();
            $base_url_image = $this->PDFService->getlogo();

                $pdfOptions = new Options();
                $pdfOptions->set('defaultFont', 'Georgia');
                $dompdf = new Dompdf($pdfOptions);

                $html = $this->renderView('listcontactniveau/printetudiant.html.twig', [
                    'titles' => 'LISTE DES ETUDIANTS',
                    'annee' => $annee,
                    'niveau' => $niveau,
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

        return $this->render('listcontactniveau/index.html.twig', [
            'titles' => 'Liste contact par niveau',
            'form' => $form,
        ]);
    }
    #[Route('/listecontact', name: 'app_listecontact')]
    public function indexedition(): Response
    {
        return $this->render('listecontact/index.html.twig', [
            'titles' => 'Liste contact',
        ]);
    }
    #[Route('/listecontactfiliere', name: 'app_listecontact_filiere')]
    public function filiere(Request $request, InscriptionRepository $inscriptionRepository): Response
    {
        $ids = $this->getUser()->getSiteiua()->getId();
        $form = $this->createForm(ListecontactType::class,null,['ids' => $ids]);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $objannee = $form->get('anneescolaire')->getData();
            $objfiliere = $form->get('filiere')->getData();
            $objniveau = $form->get('niveau')->getData();
            $idannee = $objannee->getId();
            $idfiliere = $objfiliere->getId();
            $idniveau = $objniveau->getId();
            $annee = $objannee->getLibelleannee();
            $filiere = $objfiliere->getLibellefiliere();
            $niveau = $objniveau->getLibelleniveau();
            $inscriptions = $inscriptionRepository->findbycontactfiliere($idannee, $idniveau, $idfiliere, $ids);
            $siteiua = $this->getUser()->getSiteiua();
            $base_url_image = $this->PDFService->getlogo();

                $pdfOptions = new Options();
                $pdfOptions->set('defaultFont', 'Georgia');
                $dompdf = new Dompdf($pdfOptions);

                $html = $this->renderView('listecontact/print.html.twig', [
                    'titles' => 'LISTE DES CONTACTS',
                    'annee' => $annee,
                    'niveau' => $niveau,
                    'filiere' => $filiere,
                    'inscription' => $inscriptions,
                    'base_url' => $base_url_image,
                    'siteiua' => $siteiua,
                ]);

                $dompdf->loadhtml($html);
                $dompdf->setPaper('A4', 'portrait');
                $dompdf->render();

                $dompdf->stream("Liste des étudiants", [
                    'Attachment' => false
                ]);
                exit;
        }
        return $this->render('listecontact/filiere.html.twig', [
            'titles' => '',
            'form' => $form->createView(),
        ]);
    }
    #[Route('/listecontactmesrs', name: 'app_listecontact_mesrs')]
    public function mesrs(Request $request, InscriptionRepository $inscriptionRepository): Response
    {
        $ids = $this->getUser()->getSiteiua()->getId();
        $form = $this->createForm(ListcontactniveauType::class,null,['ids' => $ids]);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $choix = $request->request->all()['action'];
            $objannee = $form->get('anneescolaire')->getData();
            $objniveau = $form->get('niveau')->getData();
            $idannee = $objannee->getId();
            $idniveau = $objniveau->getId();
            $annee = $objannee->getLibelleannee();
            $niveau = $objniveau->getLibelleniveau();
            if ($choix === "mesrs") {
                $inscriptions = $inscriptionRepository->findbycontactniveau($idannee, $idniveau, $ids);
                $siteiua = $this->getUser()->getSiteiua();
                $base_url_image = $this->PDFService->getlogo();

                $pdfOptions = new Options();
                $pdfOptions->set('defaultFont', 'Georgia');
                $dompdf = new Dompdf($pdfOptions);

                $html = $this->renderView('listecontact/printmesrs.html.twig', [
                    'titles' => 'Tableau par filiére du MESRS',
                    'annee' => $annee,
                    'niveau' => $niveau,
                    'inscription' => $inscriptions,
                    'base_url' => $base_url_image,
                    'siteiua' => $siteiua,
                ]);
            } else if ($choix === "contact") {
                $inscriptions = $inscriptionRepository->findbycontactniveau($idannee, $idniveau, $ids);
                $siteiua = $this->getUser()->getSiteiua();
            $base_url_image = $this->PDFService->getlogo();

                $pdfOptions = new Options();
                $pdfOptions->set('defaultFont', 'Georgia');
                $dompdf = new Dompdf($pdfOptions);

                $html = $this->renderView('listecontact/printconttable.html.twig', [
                    'titles' => 'LISTE DES CONTACTS',
                    'annee' => $annee,
                    'niveau' => $niveau,
                    'inscription' => $inscriptions,
                    'base_url' => $base_url_image,
                    'siteiua' => $siteiua,
                ]);
            }



                $dompdf->loadhtml($html);
                $dompdf->setPaper('A4', 'landscape');
                $dompdf->render();

                $dompdf->stream("Liste des étudiants", [
                    'Attachment' => false
                ]);
                exit;
        }
        return $this->render('listecontact/mesrs.html.twig', [
            'titles' => '',
            'form' => $form->createView(),
        ]);
    }
}
