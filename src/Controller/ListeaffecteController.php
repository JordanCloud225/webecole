<?php

namespace App\Controller;

use App\Form\ListeaffecteType;
use App\Repository\EtudiantRepository;
use App\Repository\InscriptionRepository;
use App\Service\PDFService;
use Dompdf\Dompdf;
use Dompdf\Options;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ListeaffecteController extends AbstractController
{
    private $PDFService;

    public function __construct(PDFService $PDFService)
    {
        $this->PDFService = $PDFService;
    }
    #[Route('/listeaffecte', name: 'app_listeaffecte')]
    public function index(Request $request, InscriptionRepository $inscriptionRepository, EtudiantRepository $etudiantRepository): Response
    {
        $form = $this->createForm(ListeaffecteType::class);
        $form->handleRequest($request);
        if($form->isSubmitted() && $form->isValid())
        {
        //recuperation des differentes données du formulaire

            $typetud = strtoupper($request->request->all('listeaffecte')['typetud']);
            $objannee = $form->get('anneescolaire')->getData();
            $annee = $objannee->getLibelleannee();
            $objclasse = $form->get('classe')->getData();
            $objniveau = $form->get('niveau')->getData();
            $ids = $this->getUser()->getSiteiua()->getId();
        //Liste des etudiants par année
            if (!empty($objannee) && $objclasse === NULL && $objniveau === NULL) {
                $idannee = $objannee->getId();
                $etudinfo = [];
        //Liste des étudiants affecté par année
                if($typetud == 'AFFECTE'){
                    $inscription = $inscriptionRepository->findByAnneeAFFECTE($idannee,$ids);
                    foreach ($inscription as $inscriptions) {
                        $matetud = $inscriptions->getMatetud();
                        $etudiant = $etudiantRepository->findBy(['matetud' => $matetud]);
                        foreach ($etudiant as $etudiants) {
                            $inscriptions->contact = $etudiants->getContactetudiant();
                            $inscriptions->contpere = $etudiants->getCelpere();
                            $inscriptions->contmere = $etudiants->getCelmere();
                            $inscriptions->mail = $etudiants->getMailetud();
                        }
                    }
        //Liste des étudiants non affecté par année
            } elseif ($typetud == 'NONAFFECTE') {
                    $inscription = $inscriptionRepository->findByAnneeNONAFFECTE($idannee,$ids);
                    foreach ($inscription as $inscriptions) {
                        $matetud = $inscriptions->getMatetud();
                        $etudiant = $etudiantRepository->findBy(['matetud' => $matetud]);
                        foreach ($etudiant as $etudiants) {
                            $inscriptions->contact = $etudiants->getContactetudiant();
                            $inscriptions->contpere = $etudiants->getCelpere();
                            $inscriptions->contmere = $etudiants->getCelmere();
                            $inscriptions->mail = $etudiants->getMailetud();
                        }
                    }
            } 
            //recuperation des infos des etudiants affecté ou non affecté par année
                $etudinfo = array_merge($etudinfo,$inscription);

                    //Recuperation du site
                    $siteiua = $this->getUser()->getSiteiua();
                    $base_url_image = $this->PDFService->getlogo();

                    $pdfOptions = new Options();
                    $pdfOptions->set('defaultFont', 'Georgia');
                    $dompdf = new Dompdf($pdfOptions);
        //etat des etudiants affecté ou non affecté par année
                    $html = $this->renderView('listeaffecte/printannee.html.twig', [
                        'titles' => 'LISTE DES ETUDIANTS',
                        'annee' => $annee,
                        'typetud' => $typetud,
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
        //liste des etudiants par année, classe et niveau                         
            } elseif(!empty($objannee) && !empty($objclasse) || !empty($objniveau) ){
                $idannee = $objannee->getId();
                $filtre = $request->request->all('listeaffecte')['filtre'];
        //Liste des étudiants par année et classe        
                if ($filtre == 'classe') {
                    $classe = $objclasse->getCodegrclass();
                    $etudinfo = [];
        //Liste des étudiants affecté par année et classe
                    if($typetud == 'AFFECTE'){
                        $inscription = $inscriptionRepository->findByAnClassAffecte($idannee,$classe,$ids);
                        foreach ($inscription as $inscriptions) {
                            $matetud = $inscriptions->getMatetud();
                            $etudiant = $etudiantRepository->findBy(['matetud' => $matetud]);
                            foreach ($etudiant as $etudiants) {
                                $inscriptions->contact = $etudiants->getContactetudiant();
                                $inscriptions->contpere = $etudiants->getCelpere();
                                $inscriptions->contmere = $etudiants->getCelmere();
                                $inscriptions->mail = $etudiants->getMailetud();
                            }
                        }
        //Liste des étudiants non affecté par année et classe
                    } elseif ($typetud == 'NONAFFECTE') {
                        $inscription = $inscriptionRepository->findByAnClassNonAffecte($idannee,$classe,$ids);
                        foreach ($inscription as $inscriptions) {
                            $matetud = $inscriptions->getMatetud();
                            $etudiant = $etudiantRepository->findBy(['matetud' => $matetud]);
                            foreach ($etudiant as $etudiants) {
                                $inscriptions->contact = $etudiants->getContactetudiant();
                                $inscriptions->contpere = $etudiants->getCelpere();
                                $inscriptions->contmere = $etudiants->getCelmere();
                                $inscriptions->mail = $etudiants->getMailetud();
                            }
                        }
                    } 
            //recuperation des infos des etudiants affecté ou non affecté par année
                    $etudinfo = array_merge($etudinfo,$inscription);

                    //Recuperation du site
                    $siteiua = $this->getUser()->getSiteiua();
                    $base_url_image = $this->PDFService->getlogo();

                    $pdfOptions = new Options();
                    $pdfOptions->set('defaultFont', 'Georgia');
                    $dompdf = new Dompdf($pdfOptions);
        //etat des etudiants affecté ou non affecté par année et classe
                    $html = $this->renderView('listeaffecte/printclasse.html.twig', [
                        'titles' => 'LISTE DES ETUDIANTS',
                        'classe' => $classe,
                        'annee' => $annee,
                        'typetud' =>$typetud,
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
        //liste des etudiants affecté et non affecté par année et par niveau
                } elseif ($filtre == 'niveau') {
                    $idniveau = $objniveau->getID();
                    $niveau = $objniveau->getLibelleniveau();
                    $etudinfo = [];
        //liste des etudiants affecté par année et par niveau
                    if($typetud == 'AFFECTE'){
                        $inscription = $inscriptionRepository->findByAnNivAffecte($idannee,$idniveau,$ids);
                        foreach ($inscription as $inscriptions) {
                            $matetud = $inscriptions->getMatetud();
                            $etudiant = $etudiantRepository->findBy(['matetud' => $matetud]);
                            foreach ($etudiant as $etudiants) {
                                $inscriptions->contact = $etudiants->getContactetudiant();
                                $inscriptions->contpere = $etudiants->getCelpere();
                                $inscriptions->contmere = $etudiants->getCelmere();
                                $inscriptions->mail = $etudiants->getMailetud();
                            }
                        }
        //liste des etudiants non affecté par année et par niveau
                    } elseif ($typetud == 'NONAFFECTE') {
                        $inscription = $inscriptionRepository->findByAnNivNonAffecte($idannee,$idniveau,$ids);
                        foreach ($inscription as $inscriptions) {
                            $matetud = $inscriptions->getMatetud();
                            $etudiant = $etudiantRepository->findBy(['matetud' => $matetud]);
                            foreach ($etudiant as $etudiants) {
                                $inscriptions->contact = $etudiants->getContactetudiant();
                                $inscriptions->contpere = $etudiants->getCelpere();
                                $inscriptions->contmere = $etudiants->getCelmere();
                                $inscriptions->mail = $etudiants->getMailetud();
                            }
                        }
                    } 
            //recuperation des infos des etudiants affecté ou non affecté par année
                    $etudinfo = array_merge($etudinfo,$inscription);

                    //Recuperation du site
                    $siteiua = $this->getUser()->getSiteiua();
                    $base_url_image = $this->PDFService->getlogo();

                    $pdfOptions = new Options();
                    $pdfOptions->set('defaultFont', 'Georgia');
                    $dompdf = new Dompdf($pdfOptions);
        //etat des etudiants affecté ou non affecté par année et niveau
                    $html = $this->renderView('listeaffecte/printniveau.html.twig', [
                        'titles' => 'LISTE DES ETUDIANTS',
                        'niveau' => $niveau,
                        'typetud' => $typetud,
                        'annee' => $annee,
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
        return $this->render('listeaffecte/index.html.twig', [
            'titles' => 'Liste des étudiants',
            'form' => $form,
        ]);
    }
}
