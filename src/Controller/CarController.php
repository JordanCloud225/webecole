<?php

namespace App\Controller;

use App\Entity\Inscriptioncar;
use App\Form\DatdebDatfinType;
use App\Form\EtudiantparclasseType;
use App\Form\JournalcarType;
use App\Form\ListeabonnecarType;
use App\Form\ParcarType;
use App\Form\ParlignecarType;
use App\Form\RecettemoisType;
use App\Form\SuivicarType;
use App\Repository\InscriptioncarRepository;
use App\Repository\OpdivercarRepository;
use App\Repository\OpdiversRepository;
use App\Service\PDFService;
use Dompdf\Dompdf;
use Dompdf\Options;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/car',)]

class CarController extends AbstractController
{
    private $PDFService;

    public function __construct(PDFService $PDFService)
    {
        $this->PDFService = $PDFService;
    }
    #[Route('/', name: 'app_car')]
    public function index(): Response
    {
        return $this->render('car/index.html.twig', [
            'titles' => 'Index Car',
        ]);
    }
    #[Route('/recette', name: 'app_car_recette')]
    public function recette(Request $request, OpdivercarRepository $opdivercarRepository): Response
    {
        $form = $this->createForm(DatdebDatfinType::class);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $datdeb = $form->get('datdeb')->getData();
            $datfin = $form->get('datfin')->getData();
            $ids = $this->getUser()->getSiteiua()->getId();
            $Tmontantverse = 0;
            $Tmontantespece = 0;
            $Tmontantcheque = 0;
            $Tmontantvirement = 0;
            $Tautremontant = 0;

            $opdivercar = $opdivercarRepository->findByPeriod($datdeb,$datfin,$ids);
            foreach ($opdivercar as $opdivercars) {
                 $Tmontantverse += $opdivercars->getMontantverse();
                $Tmontantespece += $opdivercars->getMtespece();
                $Tmontantcheque += $opdivercars->getMtcheque();
                $Tmontantvirement += $opdivercars->getMtvirement();
                $Tautremontant += $opdivercars->getMtautres();
            }

                $siteiua = $this->getUser()->getSiteiua();
                $base_url_image = $this->PDFService->getlogo();

                $pdfOptions = new Options();
                $pdfOptions->set('defaultFont', 'Georgia');
                $dompdf = new Dompdf($pdfOptions);

                $html = $this->renderView('car/printrecette.html.twig', [
                    'title' => 'ETAT RECETTES CAR',
                    'datdeb' => $datdeb,
                    'datfin' => $datfin,
                    'Tautremontant' => $Tautremontant,
                    'Tmontantvirement' => $Tmontantvirement,
                    'Tmontantcheque' => $Tmontantcheque,
                    'Tmontantespece' => $Tmontantespece,
                    'Tmontantverse' => $Tmontantverse,
                    'opdivercar' => $opdivercar,
                    'base_url' => $base_url_image,
                    'siteiua' => $siteiua,
                ]);

                $dompdf->loadhtml($html);
                $dompdf->setPaper('A4', 'landscape');
                $dompdf->render();

                $dompdf->stream("Recette (Périodique)", [
                    'Attachment' => false
                ]);
            
            exit;
        }
        return $this->render('car/recette.html.twig', [
            'titles' => 'Recette',
            'form' => $form,
        ]);
    }
    #[Route('/recettemois', name: 'app_car_recettemois')]
    public function recettemois(Request $request, OpdivercarRepository $opdivercarRepository): Response
    {
        $form = $this->createForm(RecettemoisType::class);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $objannee = $form->get('anneescolaire')->getData();
            $annee = $objannee->getLibelleannee();
            $ordmois = (int)$form->get('mois')->getData();
            $ids = $this->getUser()->getSiteiua()->getId();
            $Tmontantverse = 0;
            $Tmontantespece = 0;
            $Tmontantcheque = 0;
            $Tmontantvirement = 0;
            $Tautremontant = 0;

            $opdivercar = $opdivercarRepository->findBymonthandyear($annee,$ordmois,$ids);
            foreach ($opdivercar as $opdivercars) {
                 $Tmontantverse += $opdivercars->getMontantverse();
                $Tmontantespece += $opdivercars->getMtespece();
                $Tmontantcheque += $opdivercars->getMtcheque();
                $Tmontantvirement += $opdivercars->getMtvirement();
                $Tautremontant += $opdivercars->getMtautres();
            }
            $MoisAn = [
                '1' => 'Janvier',
                '2' => 'Février',
                '3' => 'Mars',
                '4' => 'Avril',
                '5' => 'Mai',
                '6' => 'Juin',
                '7' => 'Juillet',
                '8' => 'Août',
                '9' => 'Septembre',
                '10' => 'Octobre',
                '11' => 'Novembre',
                '12' => 'Décembre',
            ]; 
            $Mois = $MoisAn[$ordmois];
            $siteiua = $this->getUser()->getSiteiua();
            $base_url_image = $this->PDFService->getlogo();

                $pdfOptions = new Options();
                $pdfOptions->set('defaultFont', 'Georgia');
                $dompdf = new Dompdf($pdfOptions);

                $html = $this->renderView('car/printrecettemois.html.twig', [
                    'title' => 'ETAT RECETTES CAR',
                    'annee' => $annee,
                    'mois' => $Mois,
                    'Tautremontant' => $Tautremontant,
                    'Tmontantvirement' => $Tmontantvirement,
                    'Tmontantcheque' => $Tmontantcheque,
                    'Tmontantespece' => $Tmontantespece,
                    'Tmontantverse' => $Tmontantverse,
                    'opdivercar' => $opdivercar,
                    'base_url' => $base_url_image,
                    'siteiua' => $siteiua,
                ]);

                $dompdf->loadhtml($html);
                $dompdf->setPaper('A4', 'landscape');
                $dompdf->render();

                $dompdf->stream("Recette mensuel", [
                    'Attachment' => false
                ]);
            
            exit;
        }
        return $this->render('car/recettemois.html.twig', [
            'titles' => 'Recette',
            'form' => $form,
        ]);
    }
    #[Route('/journalcar', name: 'app_car_recette_journalcar')]
    public function journalcar(Request $request, InscriptioncarRepository $inscriptioncarRepository): Response
    {   //printjournalcar est a refaire (disposition)
        $form = $this->createForm(JournalcarType::class);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
           $objannee = $form->get('anneescolaire')->getData();
           $annee = $objannee->getLibelleannee();
           $objtrajet = $form->get('ligne')->getData();
           $ligne = $objtrajet->getTrajet();
           $mois = $form->get('mois')->getData();
           $datdeb = $form->get('datdeb')->getData();
           $datfin = $form->get('datfin')->getData();
           $ids = $this->getUser()->getSiteiua()->getId();

           $inscription = $inscriptioncarRepository->findbyjournalligne($annee, $ligne, $mois, $ids);
           $base_url = $_SERVER['SYMFONY_DEFAULT_ROUTE_URL'];
                //Recuperation du site
                $siteiua = $this->getUser()->getSiteiua();
                $base_url_image = $base_url . "images/logo.png";

                $pdfOptions = new Options();
                $pdfOptions->set('defaultFont', 'Georgia');
                $dompdf = new Dompdf($pdfOptions);

                $html = $this->renderView('car/printjournalcar.html.twig', [
                    'title' => 'ETAT RECETTES CAR',
                    'datdeb' => $datdeb,
                    'datfin' => $datfin,
                    'annee' => $annee,
                    'ligne' => $ligne,
                    'inscription' => $inscription,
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
        return $this->render('car/journalcar.html.twig', [
            'titles' => 'Journal ligne Car',
            'form' => $form,
        ]);
    }
    #[Route('/listeabonne', name: 'app_car_listeabonne')]
    public function listeabonne(Request $request, OpdiversRepository $opdiversRepository): Response
    { 
        $form = $this->createForm(ListeabonnecarType::class);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $objannee = $form->get('anneescolaire')->getData();
            $annee = $objannee->getLibelleannee();
            $objmodalite = $form->get('modalite')->getData();
            $modalite = $objmodalite->getCodemodalite();
            $ids = $this->getUser()->getSiteiua()->getId();
            $solde = 0;
            $tmontant = 0;
            $ttotalpaye = 0;
            $tsolde = 0;
            $opdiver = $opdiversRepository->findbyabonnecar($annee,$modalite,$ids);
            foreach ($opdiver as $opdivers) {
                $tsolde += $opdivers['solde'];
                $tmontant += $opdivers['montant'];
                $ttotalpaye += $opdivers['totalpaye'];
            }
            $siteiua = $this->getUser()->getSiteiua();
            $base_url_image = $this->PDFService->getlogo();

            $pdfOptions = new Options();
            $pdfOptions->set('defaultFont', 'Georgia');
            $dompdf = new Dompdf($pdfOptions);

            $html = $this->renderView('car/printlisteabonne.html.twig', [
                'titles' => 'Liste des inscrits',
                'annee' => $annee,
                'modalite' => $modalite,
                'ttotalpaye' => $ttotalpaye,
                'tmontant' => $tmontant,
                'tsolde' => $tsolde,
                'opdiver' => $opdiver,
                'base_url' => $base_url_image,
                'siteiua' => $siteiua,
            ]);

            $dompdf->loadhtml($html);
            $dompdf->setPaper('A4', 'landscape');
            $dompdf->render();

            $dompdf->stream("Liste des abonnés aux cars", [
                'Attachment' => false
            ]);
        
        exit;
        }
        return $this->render('car/listeabonne.html.twig', [
            'titles' => 'Index Car',
            'form' => $form,
        ]);
    }
    #[Route('/suivicar', name: 'app_car_suivicar')]
    public function suivicar(Request $request, OpdivercarRepository $opdivercarRepository): Response
    {
        $form = $this->createForm(SuivicarType::class);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $objannee = $form->get('anneescolaire')->getData();
            $annee = $objannee->getLibelleannee();
            $objetud = $form->get('matetud')->getData();
            $matetud = $objetud->getMatetud();
            $ordmois = (int)$form->get('mois')->getData();
            $ids = $this->getUser()->getSiteiua()->getId();
            $totalpaye = 0;
            $totalmontant = 0;
            $opdiver = $opdivercarRepository->findbysuivicar($annee, $matetud ,$ordmois, $ids);
            foreach ($opdiver as $opdivers) {
                $totalpaye += $opdivers->getMontantverse(); 
                $totalmontant += $opdivers->getMtmontant(); 
            }
            $solde = $totalmontant - $totalpaye;
            $MoisAn = [
                '1' => 'Janvier',
                '2' => 'Février',
                '3' => 'Mars',
                '4' => 'Avril',
                '5' => 'Mai',
                '6' => 'Juin',
                '7' => 'Juillet',
                '8' => 'Août',
                '9' => 'Septembre',
                '10' => 'Octobre',
                '11' => 'Novembre',
                '12' => 'Décembre',
            ]; 
            $Mois = $MoisAn[$ordmois];
            $siteiua = $this->getUser()->getSiteiua();
            $base_url_image = $this->PDFService->getlogo();

                $pdfOptions = new Options();
                $pdfOptions->set('defaultFont', 'Georgia');
                $dompdf = new Dompdf($pdfOptions);

                $html = $this->renderView('car/printsuivicar.html.twig', [
                    'title' => 'SUIVI DES VERSEMENTS',
                    'annee' => $annee,
                    'Mois' => $Mois,
                    'solde' => $solde,
                    'totalpaye' => $totalpaye,
                    'opdiver' => $opdiver,
                    'base_url' => $base_url_image,
                    'siteiua' => $siteiua,
                ]);

                $dompdf->loadhtml($html);
                $dompdf->setPaper('A4', 'portrait');
                $dompdf->render();
                $dompdf->stream("Suivi des versement car", [
                    'Attachment' => false
                ]);
            
            exit;
        }
        return $this->render('car/suivicar.html.twig', [
            'titles' => 'Suivi Car',
            'form' => $form
        ]);
    }
    #[Route('/nombreetud', name: 'app_car_nombreetud')]
    public function nombreetud(Request $request, InscriptioncarRepository $inscriptioncarRepository): Response
    {
        $form = $this->createForm(RecettemoisType::class);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $objannee = $form->get('anneescolaire')->getData();
            $annee = $objannee->getLibelleannee();
            $ordmois = (int)$form->get('mois')->getData();
            $ids = $this->getUser()->getSiteiua()->getId();
            $totalinscrit = 0;
            $MoisAn = [
                '1' => 'Janvier',
                '2' => 'Février',
                '3' => 'Mars',
                '4' => 'Avril',
                '5' => 'Mai',
                '6' => 'Juin',
                '7' => 'Juillet',
                '8' => 'Août',
                '9' => 'Septembre',
                '10' => 'Octobre',
                '11' => 'Novembre',
                '12' => 'Décembre',
            ]; 
            $mois = $MoisAn[$ordmois];
            $inscription = $inscriptioncarRepository->findbyetudligne($annee, $mois, $ids);
            foreach ($inscription as $inscriptions) {
               $totalinscrit += $inscriptions['nbrligne'];
            }
            $siteiua = $this->getUser()->getSiteiua();
            $base_url_image = $this->PDFService->getlogo();

            $pdfOptions = new Options();
            $pdfOptions->set('defaultFont', 'Georgia');
            $dompdf = new Dompdf($pdfOptions);

            $html = $this->renderView('car/printnbreetud.html.twig', [
                'title' => 'SUIVI DES VERSEMENTS',
                'annee' => $annee,
                'Mois' => $mois,
                'inscription' => $inscription,
                'totalinscrit' => $totalinscrit,
                'base_url' => $base_url_image,
                'siteiua' => $siteiua,
            ]);

            $dompdf->loadhtml($html);
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();
            $dompdf->stream("Effectif Inscrit Car ", [
                'Attachment' => false
            ]);
        
        exit;
        }
        return $this->render('car/nbreetud.html.twig', [
            'titles' => '',
            'form' => $form
        ]);
    }
    #[Route('/parlignecar', name: 'app_car_lignecar')]
    public function parlignecar(Request $request, OpdivercarRepository $opdivercarRepository): Response
    {
        $form = $this->createForm(ParlignecarType::class);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $objannee = $form->get('anneescolaire')->getData();
            $objtrajet = $form->get('trajet')->getData();
            $trajet = $objtrajet->getTrajet();
            $annee = $objannee->getLibelleannee();
            $ordmois = (int)$form->get('mois')->getData();
            $ids = $this->getUser()->getSiteiua()->getId();
            $Tmontant = 0;

            $opdivercar = $opdivercarRepository->findbyLigneCar($annee,$trajet,$ids);
            foreach ($opdivercar as $opdivercars) {
                $Tmontant += $opdivercars->getMontantverse();
            }
            $MoisAn = [
                '1' => 'Janvier',
                '2' => 'Février',
                '3' => 'Mars',
                '4' => 'Avril',
                '5' => 'Mai',
                '6' => 'Juin',
                '7' => 'Juillet',
                '8' => 'Août',
                '9' => 'Septembre',
                '10' => 'Octobre',
                '11' => 'Novembre',
                '12' => 'Décembre',
            ]; 
            $Mois = $MoisAn[$ordmois];
            $siteiua = $this->getUser()->getSiteiua();
            $base_url_image = $this->PDFService->getlogo();

                $pdfOptions = new Options();
                $pdfOptions->set('defaultFont', 'Georgia');
                $dompdf = new Dompdf($pdfOptions);

                $html = $this->renderView('car/printparlignecar.html.twig', [
                    'title' => 'ETAT RECAPITULATIF DES PAIEMENTS CAR',
                    'annee' => $annee,
                    'mois' => $Mois,
                    'Tmontant' => $Tmontant,
                    'opdivercar' => $opdivercar,
                    'base_url' => $base_url_image,
                    'siteiua' => $siteiua,
                ]);

                $dompdf->loadhtml($html);
                $dompdf->setPaper('A4', 'landscape');
                $dompdf->render();

                $dompdf->stream("ETAT RECAPITULATIF DES PAIEMENTS CAR (Ligne car)", [
                    'Attachment' => false
                ]);
            exit;
        }
        return $this->render('car/parlignecar.html.twig', [
            'titles' => '',
            'form' => $form,
        ]);
    }
    #[Route('/parcar', name: 'app_car_parcar')]
    public function parcar(Request $request, OpdivercarRepository $opdivercarRepository): Response
    {
        $form = $this->createForm(ParcarType::class);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $objannee = $form->get('anneescolaire')->getData();
            $annee = $objannee->getLibelleannee();
            $ordmois = (int)$form->get('mois')->getData();
            $ids = $this->getUser()->getSiteiua()->getId();
            $Tmontant = 0;
            $MoisAn = [
                '1' => 'Janvier',
                '2' => 'Février',
                '3' => 'Mars',
                '4' => 'Avril',
                '5' => 'Mai',
                '6' => 'Juin',
                '7' => 'Juillet',
                '8' => 'Août',
                '9' => 'Septembre',
                '10' => 'Octobre',
                '11' => 'Novembre',
                '12' => 'Décembre',
            ]; 
            $Mois = $MoisAn[$ordmois];
            $opdivercar = $opdivercarRepository->findbyParCar($annee,$ordmois,$ids);
            foreach ($opdivercar as $opdivercars) {
                $Tmontant += $opdivercars->getMontantverse();
            }
          
            $siteiua = $this->getUser()->getSiteiua();
            $base_url_image = $this->PDFService->getlogo();

                $pdfOptions = new Options();
                $pdfOptions->set('defaultFont', 'Georgia');
                $dompdf = new Dompdf($pdfOptions);

                $html = $this->renderView('car/printparcar.html.twig', [
                    'title' => 'ETAT RECAPITULATIF DES PAIEMENTS CAR',
                    'annee' => $annee,
                    'mois' => $Mois,
                    'Tmontant' => $Tmontant,
                    'opdivercar' => $opdivercar,
                    'base_url' => $base_url_image,
                    'siteiua' => $siteiua,
                ]);

                $dompdf->loadhtml($html);
                $dompdf->setPaper('A4', 'landscape');
                $dompdf->render();

                $dompdf->stream("ETAT RECAPITULATIF DES PAIEMENTS CAR (Car)", [
                    'Attachment' => false
                ]);
            exit;
        }
        return $this->render('car/parcar.html.twig', [
            'titles' => '',
            'form' => $form,
        ]);
    }
    #[Route('/carannee', name: 'app_car_carannee')]
    public function carannee(Request $request, OpdivercarRepository $opdivercarRepository, InscriptioncarRepository $inscriptioncarRepository): Response
    {
        $form = $this->createForm(EtudiantparclasseType::class);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $objannee = $form->get('anneescolaire')->getData();
            $annee = $objannee->getLibelleannee();
            $ids = $this->getUser()->getSiteiua()->getId();
            $Tmontant = 0;
            $tsolde = 0;
            $action = $request->request->get('action');
            if ($action == 'solde') {
                $inscription = $inscriptioncarRepository->findbysoldecarannee($annee,$ids);
                foreach ($inscription as $inscriptions) {
                    $inscriptions->totalpaye = $inscriptions->getMontant() - $inscriptions->getSolde();
                    $Tmontant += $inscriptions->getMontant();
                    $tsolde += $inscriptions->getSolde();
                }
                $ttotalpaye = $Tmontant - $tsolde;
                $siteiua = $this->getUser()->getSiteiua();
                $base_url_image = $this->PDFService->getlogo();

                $pdfOptions = new Options();
                $pdfOptions->set('defaultFont', 'Georgia');
                $dompdf = new Dompdf($pdfOptions);

                $html = $this->renderView('car/printparcaranneesolde.html.twig', [
                    'title' => 'ETAT RECAPITULATIF DES PAIEMENTS CAR',
                    'annee' => $annee,
                    'Tmontant' => $Tmontant,
                    'tsolde' => $tsolde,
                    'ttotalpaye' => $ttotalpaye,
                    'inscription' => $inscription,
                    'base_url' => $base_url_image,
                    'siteiua' => $siteiua,
                ]);
                $dompdf->loadhtml($html);
                $dompdf->setPaper('A4', 'landscape');
                $dompdf->render();
                $dompdf->stream("ETAT RECAPITULATIF DES PAIEMENTS CAR (Solde)", [
                    'Attachment' => false
                ]);
                exit;
            } elseif ($action == 'ok') {
                $opdivercar = $opdivercarRepository->findbycarannee($annee,$ids);
                foreach ($opdivercar as $opdivercars) {
                    $Tmontant += $opdivercars->getMontantverse();
                }
                $siteiua = $this->getUser()->getSiteiua();
                $base_url_image = $this->PDFService->getlogo();

                $pdfOptions = new Options();
                $pdfOptions->set('defaultFont', 'Georgia');
                $dompdf = new Dompdf($pdfOptions);

                $html = $this->renderView('car/printparcarannee.html.twig', [
                    'title' => 'ETAT RECAPITULATIF DES PAIEMENTS CAR',
                    'annee' => $annee,
                    'Tmontant' => $Tmontant,
                    'opdivercar' => $opdivercar,
                    'base_url' => $base_url_image,
                    'siteiua' => $siteiua,
                ]);
                $dompdf->loadhtml($html);
                $dompdf->setPaper('A4', 'landscape');
                $dompdf->render();
                $dompdf->stream("ETAT RECAPITULATIF DES PAIEMENTS CAR (Annuel)", [
                    'Attachment' => false
                ]);
                exit;
            }
            
        }
        return $this->render('car/carannee.html.twig', [
            'titles' => '',
            'form' => $form,
        ]);
    }
}
