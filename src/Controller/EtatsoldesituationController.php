<?php

namespace App\Controller;

use App\Form\EtatsoldeclasseType;
use App\Form\EtatsoldeetudiantType;
use App\Form\EtatsoldesituationType;
use App\Form\RecettesType;
use App\Repository\InscriptionRepository;
use App\Repository\PaiementRepository;
use App\Service\PDFService;
use Dompdf\Dompdf;
use Dompdf\Options;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/etatsoldesituation')]
class EtatsoldesituationController extends AbstractController
{  private $PDFService;

    public function __construct(PDFService $PDFService)
    {
        $this->PDFService = $PDFService;
    }
    #[Route('/', name: 'app_etatsoldesituation_index', methods: ['GET'])]
    public function index(): Response
    {
        
        return $this->render('etatsoldesituation/index.html.twig', [
            'titles' => 'ETATS SOLDE',
        ]);
    }
    #[Route('/situation', name: 'app_etatsoldesituation_situation')]
    public function situation(Request $request,InscriptionRepository $inscriptionRepository, PaiementRepository $paiementRepository): Response
    {
        $form = $this->createForm(EtatsoldesituationType::class);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $action = $request->request->get('action');
            $ids = $this->getUser()->getSiteiua()->getId();
            if ($action == 'ok') 
            {
                $objannee = $form->get('anneescolaire')->getData();
                $objclasse = $form->get('classe')->getData();
                $idannee = $objannee->getId();
                $annee = $objannee->getLibelleannee();
                $classe = $objclasse->getCodegrclass();
                $etudinfo = [];
                $Ttotalpaye = 0;
                $Tmontant = 0;
                $Tsolde = 0;

                $inscription = $inscriptionRepository->findBySoldeClasseok($idannee,$classe,$ids);
                foreach ($inscription as $inscriptions) {
                   $Tmontant += $inscriptions->getMontant();
                   $Tsolde += $inscriptions->getSolde();
                   $Ttotalpaye += $inscriptions->getTotmt();
                }
                $etudinfo = array_merge($etudinfo, $inscription);
                $siteiua = $this->getUser()->getSiteiua();
                $base_url_image = $this->PDFService->getlogo();

                $pdfOptions = new Options();
                $pdfOptions->set('defaultFont', 'Georgia');
                $dompdf = new Dompdf($pdfOptions);

                $html = $this->renderView('etatsoldesituation/situation/printsoldeclasse.html.twig', [
                    'titles' => 'Solde classe',
                    'base_url' => $base_url_image,
                    'siteiua' => $siteiua,
                    'etudinfo' => $etudinfo,
                    'Ttotalpaye' => $Ttotalpaye,
                    'Tmontant' => $Tmontant,
                    'Tsolde' => $Tsolde,
                    'annee' => $annee,
                    'classe' => $classe,
                ]);

                $dompdf->loadhtml($html);
                $dompdf->setPaper('A4', 'portrait');
                $dompdf->render();

                $dompdf->stream("Solde des étudiants par classe ", [
                    'Attachment' => false
                ]);
                exit;
            } else if( $action == 'ScolariteSoldee')
            {
                $objannee = $form->get('anneescolaire')->getData();
                $objclasse = $form->get('classe')->getData();
                $idannee = $objannee->getId();
                $annee = $objannee->getLibelleannee();
                $classe = $objclasse->getCodegrclass();
                $etudinfo = [];
                $Ttotalpaye = 0;
                $Tmontant = 0;
                $Tsolde = 0;

                $inscription = $inscriptionRepository->findBySoldeClasse($idannee,$classe,$ids);
                
                foreach ($inscription as $inscriptions) {
                   $Tmontant += $inscriptions->getMontant();
                   $Tsolde += $inscriptions->getSolde();
                   $Ttotalpaye += $inscriptions->getTotmt();
                }
                $etudinfo = array_merge($etudinfo, $inscription);
                $siteiua = $this->getUser()->getSiteiua();
                $base_url_image = $this->PDFService->getlogo();

                $pdfOptions = new Options();
                $pdfOptions->set('defaultFont', 'Georgia');
                $dompdf = new Dompdf($pdfOptions);

                $html = $this->renderView('etatsoldesituation/situation/printsolde.html.twig', [
                    'titles' => 'Liste des etudiants ayants soldés',
                    'base_url' => $base_url_image,
                    'siteiua' => $siteiua,
                    'etudinfo' => $etudinfo,
                    'Ttotalpaye' => $Ttotalpaye,
                    'Tmontant' => $Tmontant,
                    'Tsolde' => $Tsolde,
                    'annee' => $annee,
                    'classe' => $classe,
                ]);

                $dompdf->loadhtml($html);
                $dompdf->setPaper('A4', 'portrait');
                $dompdf->render();

                $dompdf->stream("Etudiant ayant soldé ", [
                    'Attachment' => false
                ]);
                exit;

            }else if ($action == 'PasSoldee')
            {
                $objannee = $form->get('anneescolaire')->getData();
                $objclasse = $form->get('classe')->getData();
                $idannee = $objannee->getId();
                $annee = $objannee->getLibelleannee();
                $classe = $objclasse->getCodegrclass();
                $etudinfo = [];
                $Ttotalpaye = 0;
                $Tmontant = 0;
                $Tsolde = 0;

                $inscription = $inscriptionRepository->findByNonsoldeClasse($idannee,$classe,$ids);
            
                foreach ($inscription as $inscriptions) {
                   $Tmontant += $inscriptions->getMontant();
                   $Tsolde += $inscriptions->getSolde();
                   $Ttotalpaye += $inscriptions->getTotmt();
                }
                $etudinfo = array_merge($etudinfo, $inscription);
                $siteiua = $this->getUser()->getSiteiua();
                $base_url_image = $this->PDFService->getlogo();

                $pdfOptions = new Options();
                $pdfOptions->set('defaultFont', 'Georgia');
                $dompdf = new Dompdf($pdfOptions);

                $html = $this->renderView('etatsoldesituation/situation/printnonsolde.html.twig', [
                    'titles' => 'Liste des etudiants n\'ayant pas soldé',
                    'base_url' => $base_url_image,
                    'siteiua' => $siteiua,
                    'etudinfo' => $etudinfo,
                    'Ttotalpaye' => $Ttotalpaye,
                    'Tmontant' => $Tmontant,
                    'Tsolde' => $Tsolde,
                    'annee' => $annee,
                    'classe' => $classe,
                ]);

                $dompdf->loadhtml($html);
                $dompdf->setPaper('A4', 'portrait');
                $dompdf->render();

                $dompdf->stream("Etudiant n'ayant soldé ", [
                    'Attachment' => false
                ]);
                exit;
            } else if ($action == 'fc')
            {
                $objannee = $form->get('anneescolaires')->getData();
                $idannee = $objannee->getId();
                $annee = $objannee->getLibelleannee();
                $etudinfo = [];
                $Ttotalpaye = 0;
                $Tmontant = 0;
                $Tsolde = 0;

                $inscription = $inscriptionRepository->findByFcA($idannee,$ids);
                
                foreach ($inscription as $inscriptions) {
                   $Tmontant += $inscriptions->getMontant();
                   $Tsolde += $inscriptions->getSolde();
                   $Ttotalpaye += $inscriptions->getTotmt();
                }
                $etudinfo = array_merge($etudinfo, $inscription);
                $siteiua = $this->getUser()->getSiteiua();
                $base_url_image = $this->PDFService->getlogo();

                $pdfOptions = new Options();
                $pdfOptions->set('defaultFont', 'Georgia');
                $dompdf = new Dompdf($pdfOptions);

                $html = $this->renderView('etatsoldesituation/situation/printfc.html.twig', [
                    'titles' => 'Sole des etudiants par an',
                    'base_url' => $base_url_image,
                    'siteiua' => $siteiua,
                    'etudinfo' => $etudinfo,
                    'Ttotalpaye' => $Ttotalpaye,
                    'Tmontant' => $Tmontant,
                    'Tsolde' => $Tsolde,
                    'annee' => $annee,
                ]);

                $dompdf->loadhtml($html);
                $dompdf->setPaper('A4', 'portrait');
                $dompdf->render();

                $dompdf->stream("Solde des etudiants par an ", [
                    'Attachment' => false
                ]);
                exit;
            } else if ($action == 'OkA')
            {
                $objannee = $form->get('anneescolaires')->getData();
                $idannee = $objannee->getId();
                $annee = $objannee->getLibelleannee();
                $etudinfo = [];
                $Ttotalpaye = 0;
                $Tmontant = 0;
                $Tsolde = 0;

                $inscription = $inscriptionRepository->findBySoldeEtudiant($idannee,$ids);
                
                foreach ($inscription as $inscriptions) {
                   $Tmontant += $inscriptions->getMontant();
                   $Tsolde += $inscriptions->getSolde();
                   $Ttotalpaye += $inscriptions->getTotmt();
                }
                $etudinfo = array_merge($etudinfo, $inscription);
                $siteiua = $this->getUser()->getSiteiua();
                $base_url_image = $this->PDFService->getlogo();

                $pdfOptions = new Options();
                $pdfOptions->set('defaultFont', 'Georgia');
                $dompdf = new Dompdf($pdfOptions);

                $html = $this->renderView('etatsoldesituation/situation/printsoldetudiant.html.twig', [
                    'titles' => 'Sole des etudiants ',
                    'base_url' => $base_url_image,
                    'siteiua' => $siteiua,
                    'etudinfo' => $etudinfo,
                    'Ttotalpaye' => $Ttotalpaye,
                    'Tmontant' => $Tmontant,
                    'Tsolde' => $Tsolde,
                    'annee' => $annee,
                ]);

                $dompdf->loadhtml($html);
                $dompdf->setPaper('A4', 'portrait');
                $dompdf->render();

                $dompdf->stream("Solde des etudiants ", [
                    'Attachment' => false
                ]);
                exit;
            } else if ($action == 'ScolariteSoldeeA')
            {
                
                $objannee = $form->get('anneescolaires')->getData();
                $idannee = $objannee->getId();
                $annee = $objannee->getLibelleannee();
                $etudinfo = [];
                $Ttotalpaye = 0;
                $Tmontant = 0;
                $Tsolde = 0;

                $inscription = $inscriptionRepository->findBySoldeEtudiantAn($idannee,$ids);
                foreach($inscription as $inscriptions) {
                   $Tmontant += $inscriptions->getMontant();
                   $Tsolde += $inscriptions->getSolde();
                   $Ttotalpaye += $inscriptions->getTotmt();
                }
                $etudinfo = array_merge($etudinfo, $inscription);
                $siteiua = $this->getUser()->getSiteiua();
                $base_url_image = $this->PDFService->getlogo();

                $pdfOptions = new Options();
                $pdfOptions->set('defaultFont', 'Georgia');
                $dompdf = new Dompdf($pdfOptions);

                $html = $this->renderView('etatsoldesituation/situation/printsoldeetudiantAn.html.twig', [
                    'titles' => 'Liste des etudiants ayants soldés par an',
                    'base_url' => $base_url_image,
                    'siteiua' => $siteiua,
                    'etudinfo' => $etudinfo,
                    'Ttotalpaye' => $Ttotalpaye,
                    'Tmontant' => $Tmontant,
                    'Tsolde' => $Tsolde,
                    'annee' => $annee,
                ]);

                $dompdf->loadhtml($html);
                $dompdf->setPaper('A4', 'portrait');
                $dompdf->render();

                $dompdf->stream("Etudiant ayant soldé par an ", [
                    'Attachment' => false
                ]);
                exit;
            } else if ($action == 'PasSoldeeA')
            {
                $objannee = $form->get('anneescolaires')->getData();
                $idannee = $objannee->getId();
                $annee = $objannee->getLibelleannee();
                $etudinfo = [];
                $Ttotalpaye = 0;
                $Tmontant = 0;
                $Tsolde = 0;

                $inscription = $inscriptionRepository->findByNonSoldeEtudiantAn($idannee,$ids);
                $inscriptionFiltres = array_filter($inscription, function ($inscriptions){
                    return $inscriptions->getSolde() === 0;
                });
                foreach ($inscriptionFiltres as $inscriptions) {
                   $Tmontant += $inscriptions->getMontant();
                   $Tsolde += $inscriptions->getSolde();
                   $Ttotalpaye += $inscriptions->getTotmt();
                }
                $etudinfo = array_merge($etudinfo, $inscription);

                $siteiua = $this->getUser()->getSiteiua();
                $base_url_image = $this->PDFService->getlogo();

                $pdfOptions = new Options();
                $pdfOptions->set('defaultFont', 'Georgia');
                $dompdf = new Dompdf($pdfOptions);

                $html = $this->renderView('etatsoldesituation/situation/printnonsoldeetudiantAn.html.twig', [
                    'titles' => 'Liste des etudiants n\'ayant pas soldé par an',
                    'base_url' => $base_url_image,
                    'siteiua' => $siteiua,
                    'etudinfo' => $etudinfo,
                    'Ttotalpaye' => $Ttotalpaye,
                    'Tmontant' => $Tmontant,
                    'Tsolde' => $Tsolde,
                    'annee' => $annee,
                ]);

                $dompdf->loadhtml($html);
                $dompdf->setPaper('A4', 'portrait');
                $dompdf->render();

                $dompdf->stream("Etudiant n'ayant soldé par an", [
                    'Attachment' => false
                ]);
                exit;
            }
        }

        return $this->render('etatsoldesituation/situation/index.html.twig', [
            'titles' => 'Etat Solde Situation',
            'form' => $form,
        ]);
    }
    
    #[Route('/classe', name: 'app_etatsolde_classe')]
    public function classe(Request $request, InscriptionRepository $inscriptionRepository, PaiementRepository $paiementRepository): Response
    {
        $form = $this->createForm(EtatsoldeclasseType::class);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid())
        {
            $objannee = $form->get('anneescolaire')->getData();
            $annee = $objannee->getLibelleannee();
            $objclasse = $form->get('classe')->getData();
            $classe = $objclasse->getCodegrclass();
            $ids = $this->getUser()->getSiteiua()->getId();
            $etudinfo = [];
           

            $paiement = $paiementRepository->findByEcheanceSolde($annee,$classe,$ids);
            foreach ($paiement as $paiements) {
                $matetud = $paiements->getMatetud();
                $inscription = $inscriptionRepository->findBy(['matetud' => $matetud]);
                foreach ($inscription as $inscriptions) {
                    $janp=0;
                    $fevp=0;
                    $marsp=0;
                    $avrilp=0;
                    $maip=0;
                    $juinp=0;
                    $juilletp=0;
                    $aoutp=0;
                    $septp=0;
                    $octp=0;
                    $novp=0;
                    $decp=0;
        
                    $jand=0;
                    $fevd=0;
                    $marsd=0;
                    $avrild=0;
                    $maid=0;
                    $juind=0;
                    $juilletd=0;
                    $aoutd=0;
                    $septd=0;
                    $octd=0;
                    $novd=0;
                    $decd=0;
                    switch ($paiements->getOrdmois()) {
                        case 1:
                            $janp += $paiements->getMontantverse();
                            $jand = $janp - $inscriptions->getEcheancej();
                            break;
                
                        case 2:
                            $fevp += $paiements->getMontantverse();
                            $fevd = $fevp - $inscriptions->getEcheancef();
                            break;
                
                        case 3:
                            $marsp += $paiements->getMontantverse();
                            $marsd = $marsp - $inscriptions->getEcheancem();
                            break;
                
                        case 4:
                            $avrilp += $paiements->getMontantverse();
                            $avrild = $avrilp - $inscriptions->getEcheancea();
                            break;
                
                        case 5:
                            $maip += $paiements->getMontantverse();
                            $maid = $maip - $inscriptions->getEcheancemai();
                            break;
                
                        case 6:
                            $juinp += $paiements->getMontantverse();
                            $juind = $juinp - $inscriptions->getEcheancejuin();
                            break;
                
                        case 7:
                            $juilletp += $paiements->getMontantverse();
                            $juilletd = $juilletp - $inscriptions->getEcheancejuill();
                            break;
                
                        case 8:
                            $aoutp += $paiements->getMontantverse();
                            $aoutd = $aoutp - $inscriptions->getEcheanceaout();
                            break;
                
                        case 9:
                            $septp += $paiements->getMontantverse();
                            $septd = $septp - $inscriptions->getEcheancesept();
                            break;
                
                        case 10:
                            $octp += $paiements->getMontantverse();
                            $octd = $octp - $inscriptions->getEcheanceoct();
                            break;
                
                        case 11:
                            $novp += $paiements->getMontantverse();
                            $novd = $novp - $inscriptions->getEcheancenov();
                            break;
                
                        case 12:
                            $decp += $paiements->getMontantverse();
                            $decd = $decp - $inscriptions->getEcheancedec();
                            break;
                    }
                }
                $paiements->janp = $janp;
                $paiements->jand = $jand;
                $paiements->fevp = $fevp;
                $paiements->fevd = $fevd;
                $paiements->marsp = $marsp;
                $paiements->marsd = $marsd;
                $paiements->avrilp = $avrilp;
                $paiements->avrild = $avrild;
                $paiements->maip = $maip;
                $paiements->maid = $maid;
                $paiements->juinp = $juinp;
                $paiements->juind = $juind;
                $paiements->juilletp = $juilletp;
                $paiements->juilletd = $juilletd;
                $paiements->aoutp = $aoutp;
                $paiements->aoutd = $aoutd;
                $paiements->septp = $septp;
                $paiements->septd = $septd;
                $paiements->octp = $octp;
                $paiements->octd = $octd;
                $paiements->novp = $novp;
                $paiements->novd = $novd;
                $paiements->decp = $decp;
                $paiements->decd = $decd;
            } 
            //$inscription = $inscription + $MoisPaiement;
            //$etudinfo = array_merge($etudinfo, $paiement,$MoisPaiement);
            $siteiua = $this->getUser()->getSiteiua();
            $base_url_image = $this->PDFService->getlogo();

                $pdfOptions = new Options();
                $pdfOptions->set('defaultFont', 'Georgia');
                $dompdf = new Dompdf($pdfOptions);

                $html = $this->renderView('etatsoldesituation/classe/print.html.twig', [
                    'titles' => 'ETAT DES SOLDES',
                    'base_url' => $base_url_image,
                    'siteiua' => $siteiua,
                    'etudinfo' => $etudinfo,
                    'annee' => $annee,
                    'classe' => $classe,
                ]);

                $dompdf->loadhtml($html);
                $dompdf->setPaper('A4', 'landscape');
                $dompdf->render();

                $dompdf->stream("Solde des étudiants par classe ", [
                    'Attachment' => false
                ]);
                exit;
        }
        return $this->render('etatsoldesituation/classe/index.html.twig', [
            'titles' => 'Etat solde classe',
            'form' => $form,
        ]);
    }
    
    #[Route('/etudiants', name: 'app_etatsoldeetudiants')]
    public function etudiants(Request $request, InscriptionRepository $inscriptionRepository): Response
    {
        $form = $this->createForm(EtatsoldeetudiantType::class);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) 
        {
            $action = $request->request->get('action');
            $ids = $this->getUser()->getSiteiua()->getId();

            if ($action == 'Fc') {
                $Ttotalpaye = 0;
                $Tmontant = 0;
                $Tsolde = 0;
                $etudinfo = [];
                $objannee = $form->get('anneescolaire')->getData();
                $idannee = $objannee->getId();
                $annee = $objannee->getLibelleannee();
                $inscription = $inscriptionRepository->findBySoldeEtudiantsToutFc($idannee,$ids);
                foreach ($inscription as $inscriptions) {
                    $Tmontant += $inscriptions->getMontant();
                    $Tsolde += $inscriptions->getSolde();
                    $Ttotalpaye += $inscriptions->getTotmt();
                }
                $etudinfo = array_merge($etudinfo,$inscription);
                $siteiua = $this->getUser()->getSiteiua();
                $base_url_image = $this->PDFService->getlogo();

                $pdfOptions = new Options();
                $pdfOptions->set('defaultFont', 'Georgia');
                $dompdf = new Dompdf($pdfOptions);

                $html = $this->renderView('etatsoldesituation/etudiants/printfc.html.twig', [
                    'titles' => 'ETAT DES SOLDES',
                    'base_url' => $base_url_image,
                    'siteiua' => $siteiua,
                    'Tmontant' => $Tmontant,
                    'Tsolde' => $Tsolde,
                    'Ttotalpaye' => $Ttotalpaye,
                    'etudinfo' => $etudinfo,
                    'annee' => $annee,
                ]);

                $dompdf->loadhtml($html);
                $dompdf->setPaper('A4', 'landscape');
                $dompdf->render();

                $dompdf->stream("Solde des étudiants toute formation continue ", [
                    'Attachment' => false
                ]);
                exit;
            } else if ($action == 'Tout') {
                $Ttotalpaye = 0;
                $Tmontant = 0;
                $Tsolde = 0;
                $etudinfo = [];
                $objannee = $form->get('anneescolaire')->getData();
                $idannee = $objannee->getId();
                $annee = $objannee->getLibelleannee();
                $inscription = $inscriptionRepository->findBySoldeEtudiantsTout($idannee,$ids);
                foreach ($inscription as $inscriptions) {
                    $Tmontant += $inscriptions->getMontant();
                    $Tsolde += $inscriptions->getSolde();
                    $Ttotalpaye += $inscriptions->getTotmt();
                 }
                 $etudinfo = array_merge($etudinfo,$inscription);
                 $siteiua = $this->getUser()->getSiteiua();
                 $base_url_image = $this->PDFService->getlogo();
    
                $pdfOptions = new Options();
                $pdfOptions->set('defaultFont', 'Georgia');
                $dompdf = new Dompdf($pdfOptions);
    
                $html = $this->renderView('etatsoldesituation/etudiants/printtout.html.twig', [
                    'titles' => 'ETAT DES SOLDES',
                    'base_url' => $base_url_image,
                    'siteiua' => $siteiua,
                    'Tmontant' => $Tmontant,
                    'Tsolde' => $Tsolde,
                    'Ttotalpaye' => $Ttotalpaye,
                    'etudinfo' => $etudinfo,
                    'annee' => $annee,
                ]);
    
                $dompdf->loadhtml($html);
                $dompdf->setPaper('A4', 'landscape');
                $dompdf->render();
    
                $dompdf->stream("Solde des étudiants ", [
                    'Attachment' => false
                ]);
                exit;
            } else if ($action == 'ok') {
                $Ttotalpaye = 0;
                $Tmontant = 0;
                $Tsolde = 0;
                $etudinfo = [];
                $objannee = $form->get('anneescolaire')->getData();
                $idannee = $objannee->getId();
                $annee = $objannee->getLibelleannee();
                $inscription = $inscriptionRepository->findBySoldeEtudiants($idannee,$ids);
                foreach ($inscription as $inscriptions) {
                    $Tmontant += $inscriptions->getMontant();
                    $Tsolde += $inscriptions->getSolde();
                    $Ttotalpaye += $inscriptions->getTotmt();
                 }
                 $etudinfo = array_merge($etudinfo,$inscription);
                 $siteiua = $this->getUser()->getSiteiua();
                 $base_url_image = $this->PDFService->getlogo();
    
                $pdfOptions = new Options();
                $pdfOptions->set('defaultFont', 'Georgia');
                $dompdf = new Dompdf($pdfOptions);
    
                $html = $this->renderView('etatsoldesituation/etudiants/printok.html.twig', [
                    'titles' => 'ETAT DES SOLDES',
                    'base_url' => $base_url_image,
                    'siteiua' => $siteiua,
                    'Tmontant' => $Tmontant,
                    'Tsolde' => $Tsolde,
                    'Ttotalpaye' => $Ttotalpaye,
                    'etudinfo' => $etudinfo,
                    'annee' => $annee,
                ]);
    
                $dompdf->loadhtml($html);
                $dompdf->setPaper('A4', 'landscape');
                $dompdf->render();
    
                $dompdf->stream("Solde des étudiants ", [
                    'Attachment' => false
                ]);
                exit;
            }
        }
        return $this->render('etatsoldesituation/etudiants/index.html.twig', [
            'titles' => 'Etat solde par etudiant',
            'form' => $form,
        ]);
    }
    #[Route('/formationcontinue', name: 'app_etatsolde_formationcontinue')]
    public function formationcontinue(Request $request, InscriptionRepository $inscriptionRepository): Response
    {
        $form = $this->createForm(EtatsoldeetudiantType::class);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) 
        {
            $action = $request->request->get('action');
            $ids = $this->getUser()->getSiteiua()->getId();

            if ($action == 'Fi') {
                $Ttotalpaye = 0;
                $Tmontant = 0;
                $Tsolde = 0;
                $etudinfo = [];
                $objannee = $form->get('anneescolaire')->getData();
                $idannee = $objannee->getId();
                $annee = $objannee->getLibelleannee();
                $inscription = $inscriptionRepository->findBySoldeEtudiantsFormIn($idannee,$ids);
                foreach ($inscription as $inscriptions) {
                    $Tmontant += $inscriptions->getMontant();
                    $Tsolde += $inscriptions->getSolde();
                    $Ttotalpaye += $inscriptions->getTotmt();
                }
                $etudinfo = array_merge($etudinfo,$inscription);
                $siteiua = $this->getUser()->getSiteiua();
                $base_url_image = $this->PDFService->getlogo();

                $pdfOptions = new Options();
                $pdfOptions->set('defaultFont', 'Georgia');
                $dompdf = new Dompdf($pdfOptions);

                $html = $this->renderView('etatsoldesituation/formationcontiue/print.html.twig', [
                    'titles' => 'ETAT DES SOLDES',
                    'base_url' => $base_url_image,
                    'siteiua' => $siteiua,
                    'Tmontant' => $Tmontant,
                    'Tsolde' => $Tsolde,
                    'Ttotalpaye' => $Ttotalpaye,
                    'etudinfo' => $etudinfo,
                    'annee' => $annee,
                ]);

                $dompdf->loadhtml($html);
                $dompdf->setPaper('A4', 'landscape');
                $dompdf->render();

                $dompdf->stream("Solde des étudiants toute formation continue ", [
                    'Attachment' => false
                ]);
                exit;
            } elseif ($action == 'Fc') {
                    $Ttotalpaye = 0;
                    $Tmontant = 0;
                    $Tsolde = 0;
                    $etudinfo = [];
                    $objannee = $form->get('anneescolaire')->getData();
                    $idannee = $objannee->getId();
                    $annee = $objannee->getLibelleannee();
                    $inscription = $inscriptionRepository->findBySoldeEtudiantsToutFc($idannee,$ids);
                    foreach ($inscription as $inscriptions) {
                        $Tmontant += $inscriptions->getMontant();
                        $Tsolde += $inscriptions->getSolde();
                        $Ttotalpaye += $inscriptions->getTotmt();
                    }
                    $etudinfo = array_merge($etudinfo,$inscription);
                    $siteiua = $this->getUser()->getSiteiua();
                    $base_url_image = $this->PDFService->getlogo();
    
                    $pdfOptions = new Options();
                    $pdfOptions->set('defaultFont', 'Georgia');
                    $dompdf = new Dompdf($pdfOptions);
    
                    $html = $this->renderView('etatsoldesituation/etudiants/printfc.html.twig', [
                        'titles' => 'ETAT DES SOLDES',
                        'base_url' => $base_url_image,
                        'siteiua' => $siteiua,
                        'Tmontant' => $Tmontant,
                        'Tsolde' => $Tsolde,
                        'Ttotalpaye' => $Ttotalpaye,
                        'etudinfo' => $etudinfo,
                        'annee' => $annee,
                    ]);
    
                    $dompdf->loadhtml($html);
                    $dompdf->setPaper('A4', 'landscape');
                    $dompdf->render();
    
                    $dompdf->stream("Solde des étudiants toute formation continue ", [
                        'Attachment' => false
                    ]);
                    exit;
                } else if ($action == 'Tout') {
                    $Ttotalpaye = 0;
                    $Tmontant = 0;
                    $Tsolde = 0;
                    $etudinfo = [];
                    $objannee = $form->get('anneescolaire')->getData();
                    $idannee = $objannee->getId();
                    $annee = $objannee->getLibelleannee();
                    $inscription = $inscriptionRepository->findBySoldeEtudiantsTout($idannee,$ids);
                    foreach ($inscription as $inscriptions) {
                        $Tmontant += $inscriptions->getMontant();
                        $Tsolde += $inscriptions->getSolde();
                        $Ttotalpaye += $inscriptions->getTotmt();
                     }
                     $etudinfo = array_merge($etudinfo,$inscription);
                     $siteiua = $this->getUser()->getSiteiua();
                     $base_url_image = $this->PDFService->getlogo();
        
                    $pdfOptions = new Options();
                    $pdfOptions->set('defaultFont', 'Georgia');
                    $dompdf = new Dompdf($pdfOptions);
        
                    $html = $this->renderView('etatsoldesituation/etudiants/printtout.html.twig', [
                        'titles' => 'ETAT DES SOLDES',
                        'base_url' => $base_url_image,
                        'siteiua' => $siteiua,
                        'Tmontant' => $Tmontant,
                        'Tsolde' => $Tsolde,
                        'Ttotalpaye' => $Ttotalpaye,
                        'etudinfo' => $etudinfo,
                        'annee' => $annee,
                    ]);
        
                    $dompdf->loadhtml($html);
                    $dompdf->setPaper('A4', 'landscape');
                    $dompdf->render();
        
                    $dompdf->stream("Solde des étudiants ", [
                        'Attachment' => false
                    ]);
                    exit;
                }
        }
        return $this->render('etatsoldesituation/formationcontiue/index.html.twig', [
            'titles' => 'Etat solde Formation In.',
            'form' => $form,
        ]);
    }
    #[Route('/departements', name: 'app_etatsoldeclasse_departement')]
    public function departements(Request $request, InscriptionRepository $inscriptionRepository): Response
    {
        $form = $this->createForm(EtatsoldeetudiantType::class);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $objannee = $form->get('anneescolaire')->getData();
            $idannee = $objannee->getId();
            $annee = $objannee->getLibelleannee();
            $ids = $this->getUser()->getSiteiua()->getId();
            $tscolarite = 0;
            $treglement = 0;
            $tsolde = 0;
            $inscription = $inscriptionRepository->findByDepartementEtRegroupement($idannee,$ids);
            foreach ($inscription as $inscriptions) {
                $tscolarite += $inscriptions['totalScolarite'];
                $treglement += $inscriptions['totalReglement'];
                $tsolde += $inscriptions['totalSolde'];
            }
            $siteiua = $this->getUser()->getSiteiua();
            $base_url_image = $this->PDFService->getlogo();

            $pdfOptions = new Options();
            $pdfOptions->set('defaultFont', 'Georgia');
            $dompdf = new Dompdf($pdfOptions);

            $html = $this->renderView('etatsoldesituation/departements/print.html.twig', [
                'titles' => 'Etat solde',
                'base_url' => $base_url_image,
                'siteiua' => $siteiua,
                'inscription' => $inscription,
                'tscolarite' => $tscolarite,
                'treglement' => $treglement,
                'Tsolde' => $tsolde,
                'annee' => $annee,
            ]);

            $dompdf->loadhtml($html);
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();

            $dompdf->stream("Etat Solde ", [
                'Attachment' => false
            ]);
            exit;          
        }
        return $this->render('etatsoldesituation/departements/index.html.twig', [
            'titles' => 'Etat solde classe par departements',
            'form' => $form,
        ]);
    }
    #[Route('/soldenegatif', name: 'app_etatsoldenegatif_index', methods: ['GET'])]
    public function indexsoldenegatif(): Response
    {
        
        return $this->render('etatsoldesituation/soldenegatif/index.html.twig', [
            'titles' => 'ETATS SOLDE NEGATIF',
        ]);
    }
    #[Route('/soldesoldenegatifannee', name: 'app_etatsolde_negatif_annee')]
    public function soldenegatifannee(Request $request, InscriptionRepository $inscriptionRepository): Response
    {
        $form = $this->createForm(EtatsoldeetudiantType::class);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) 
        {
            $objannee = $form->get('anneescolaire')->getData();
            $idannee = $objannee->getId();
            $annee = $objannee->getLibelleannee();
            $ids = $this->getUser()->getSiteiua()->getId();
            $etudinfo = [];
            $Ttotalpaye = 0;
            $Tmontant = 0;
            $Tsolde = 0;

            $inscription = $inscriptionRepository->findBySoldeEtudiantsNegatif($idannee,$ids);
            
            foreach ($inscription as $inscriptions) {
                $Tmontant += $inscriptions->getMontant();
                $Tsolde += $inscriptions->getSolde();
                $Ttotalpaye += $inscriptions->getTotmt();
            }
            $etudinfo = array_merge($etudinfo, $inscription);
            $siteiua = $this->getUser()->getSiteiua();
            $base_url_image = $this->PDFService->getlogo();

            $pdfOptions = new Options();
            $pdfOptions->set('defaultFont', 'Georgia');
            $dompdf = new Dompdf($pdfOptions);

            $html = $this->renderView('etatsoldesituation/soldenegatif/printannee.html.twig', [
                'titles' => 'Etat solde',
                'base_url' => $base_url_image,
                'siteiua' => $siteiua,
                'etudinfo' => $etudinfo,
                'Ttotalpaye' => $Ttotalpaye,
                'Tmontant' => $Tmontant,
                'Tsolde' => $Tsolde,
                'annee' => $annee,
            ]);

            $dompdf->loadhtml($html);
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();

            $dompdf->stream("Etat Solde ", [
                'Attachment' => false
            ]);
            exit;
        }
        return $this->render('etatsoldesituation/soldenegatif/annee.html.twig', [
            'titles' => 'Etat solde ',
            'form' => $form,
        ]);
    }
    #[Route('/soldenegatifclasse', name: 'app_etatsolde_negatif_classe')]
    public function soldenegatifclasse(Request $request, InscriptionRepository $inscriptionRepository): Response
    {
        $form = $this->createForm(EtatsoldeclasseType::class);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) 
        {
            $objclasse = $form->get('classe')->getData();
            $objannee = $form->get('anneescolaire')->getData();
            $idannee = $objannee->getId();
            $annee = $objannee->getLibelleannee();
            $classe = $objclasse->getCodegrclass();
            $ids = $this->getUser()->getSiteiua()->getId();
            $etudinfo = [];
            $Ttotalpaye = 0;
            $Tmontant = 0;
            $Tsolde = 0;
            $inscription = $inscriptionRepository->findBySoldeEtudiantsNegatifclasse($idannee,$classe,$ids);
            foreach ($inscription as $inscriptions) {
                $Tmontant += $inscriptions->getMontant();
                $Tsolde += $inscriptions->getSolde();
                $Ttotalpaye += $inscriptions->getTotmt();
            }
            $etudinfo = array_merge($etudinfo, $inscription);
            $siteiua = $this->getUser()->getSiteiua();
            $base_url_image = $this->PDFService->getlogo();

            $pdfOptions = new Options();
            $pdfOptions->set('defaultFont', 'Georgia');
            $dompdf = new Dompdf($pdfOptions);

            $html = $this->renderView('etatsoldesituation/soldenegatif/printclasse.html.twig', [
                'titles' => 'Etat solde',
                'base_url' => $base_url_image,
                'siteiua' => $siteiua,
                'classe' => $classe,
                'etudinfo' => $etudinfo,
                'Ttotalpaye' => $Ttotalpaye,
                'Tmontant' => $Tmontant,
                'Tsolde' => $Tsolde,
                'annee' => $annee,
            ]);

            $dompdf->loadhtml($html);
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();

            $dompdf->stream("Etat Solde ", [
                'Attachment' => false
            ]);
            exit;
        }
        return $this->render('etatsoldesituation/soldenegatif/classe.html.twig', [
            'titles' => 'Etat solde ',
            'form' => $form,
        ]);
    }
    #[Route('/soldenegatifparcours', name: 'app_etatsolde_negatif_parcours')]
    public function soldenegatifparcours(Request $request, InscriptionRepository $inscriptionRepository): Response
    {
        $form = $this->createForm(EtatsoldeetudiantType::class);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) 
        {
            $objannee = $form->get('anneescolaire')->getData();
            $idannee = $objannee->getId();
            $annee = $objannee->getLibelleannee();
            $ids = $this->getUser()->getSiteiua()->getId();
            $etudinfo = [];
            $Ttotalpaye = 0;
            $Tmontant = 0;
            $Tsolde = 0;

            $inscription = $inscriptionRepository->findBySoldeEtudiantsNegatifparcours($idannee,$ids);
            
            foreach ($inscription as $inscriptions) {
                $Tmontant += $inscriptions->getMontant();
                $Tsolde += $inscriptions->getSolde();
                $Ttotalpaye += $inscriptions->getTotmt();
            }
            $etudinfo = array_merge($etudinfo, $inscription);
            $siteiua = $this->getUser()->getSiteiua();
            $base_url_image = $this->PDFService->getlogo();

            $pdfOptions = new Options();
            $pdfOptions->set('defaultFont', 'Georgia');
            $dompdf = new Dompdf($pdfOptions);

            $html = $this->renderView('etatsoldesituation/soldenegatif/printparcours.html.twig', [
                'titles' => 'Etat solde',
                'base_url' => $base_url_image,
                'siteiua' => $siteiua,
                'etudinfo' => $etudinfo,
                'Ttotalpaye' => $Ttotalpaye,
                'Tmontant' => $Tmontant,
                'Tsolde' => $Tsolde,
                'annee' => $annee,
            ]);

            $dompdf->loadhtml($html);
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();

            $dompdf->stream("Etat Solde ", [
                'Attachment' => false
            ]);
            exit;
        }
        return $this->render('etatsoldesituation/soldenegatif/parcours.html.twig', [
            'titles' => 'Etat solde ',
            'form' => $form,
        ]);
    }
    #[Route('/parcoursperiodique', name: 'app_etatsoldeclasse_parcoursperiodique')]
    public function parcoursperiodique(Request $request): Response
    {
        $form = $this->createForm(RecettesType::class);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            // echo ('requete complexe etant donné qu\'il repose sur une table... incompris par Jordan');
        }
        return $this->render('etatsoldesituation/parcoursperiodique/index.html.twig', [
            'titles' => 'Etat solde selon parcours periodique',
            'form' => $form,
        ]);
    }


}
