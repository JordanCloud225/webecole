<?php

namespace App\Controller;

use App\Form\SoldesEtudiantsType;
use App\Repository\InscriptionRepository;
use App\Repository\PaiementRepository;
use Doctrine\ORM\EntityManagerInterface;
use Dompdf\Dompdf;
use Dompdf\Options;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class SoldesdesetudiantsController extends AbstractController
{
    #[Route('/situation', name: 'app_soldesdesetudiants_situation')]
    public function situation(Request $request,InscriptionRepository $inscriptionRepository, PaiementRepository $paiementRepository): Response
    {
        $form = $this->createForm(SoldesEtudiantsType::class);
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
                $base_url = $_SERVER['SYMFONY_DEFAULT_ROUTE_URL'];
                //Recuperation du site
                $siteiua = $this->getUser()->getSiteiua();
                $base_url_image = $base_url . "images/logo.png";

                $pdfOptions = new Options();
                $pdfOptions->set('defaultFont', 'Georgia');
                $dompdf = new Dompdf($pdfOptions);

                $html = $this->renderView('soldesdesetudiants/situation/printsoldeclasse.html.twig', [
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
                $base_url = $_SERVER['SYMFONY_DEFAULT_ROUTE_URL'];
                //Recuperation du site
                $siteiua = $this->getUser()->getSiteiua();
                $base_url_image = $base_url . "images/logo.png";

                $pdfOptions = new Options();
                $pdfOptions->set('defaultFont', 'Georgia');
                $dompdf = new Dompdf($pdfOptions);

                $html = $this->renderView('soldesdesetudiants/situation/printsolde.html.twig', [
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
                $base_url = $_SERVER['SYMFONY_DEFAULT_ROUTE_URL'];
                //Recuperation du site
                $siteiua = $this->getUser()->getSiteiua();
                $base_url_image = $base_url . "images/logo.png";

                $pdfOptions = new Options();
                $pdfOptions->set('defaultFont', 'Georgia');
                $dompdf = new Dompdf($pdfOptions);

                $html = $this->renderView('soldesdesetudiants/situation/printnonsolde.html.twig', [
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
                $base_url = $_SERVER['SYMFONY_DEFAULT_ROUTE_URL'];
                //Recuperation du site
                $siteiua = $this->getUser()->getSiteiua();
                $base_url_image = $base_url . "images/logo.png";

                $pdfOptions = new Options();
                $pdfOptions->set('defaultFont', 'Georgia');
                $dompdf = new Dompdf($pdfOptions);

                $html = $this->renderView('soldesdesetudiants/situation/printfc.html.twig', [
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
                $base_url = $_SERVER['SYMFONY_DEFAULT_ROUTE_URL'];
                //Recuperation du site
                $siteiua = $this->getUser()->getSiteiua();
                $base_url_image = $base_url . "images/logo.png";

                $pdfOptions = new Options();
                $pdfOptions->set('defaultFont', 'Georgia');
                $dompdf = new Dompdf($pdfOptions);

                $html = $this->renderView('soldesdesetudiants/situation/printsoldetudiant.html.twig', [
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
                $base_url = $_SERVER['SYMFONY_DEFAULT_ROUTE_URL'];
                //Recuperation du site
                $siteiua = $this->getUser()->getSiteiua();
                $base_url_image = $base_url . "images/logo.png";

                $pdfOptions = new Options();
                $pdfOptions->set('defaultFont', 'Georgia');
                $dompdf = new Dompdf($pdfOptions);

                $html = $this->renderView('soldesdesetudiants/situation/printsoldeetudiantAn.html.twig', [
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

                $base_url = $_SERVER['SYMFONY_DEFAULT_ROUTE_URL'];
                //Recuperation du site
                $siteiua = $this->getUser()->getSiteiua();
                $base_url_image = $base_url . "images/logo.png";

                $pdfOptions = new Options();
                $pdfOptions->set('defaultFont', 'Georgia');
                $dompdf = new Dompdf($pdfOptions);

                $html = $this->renderView('soldesdesetudiants/situation/printnonsoldeetudiantAn.html.twig', [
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

        return $this->render('soldesdesetudiants/situation/index.html.twig', [
            'titles' => 'Etat Solde Situation',
            'form' => $form,
        ]);
    }
}
