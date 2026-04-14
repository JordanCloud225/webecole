<?php

namespace App\Controller;

use App\Form\ComptetierType;
use App\Repository\InscriptionRepository;
use App\Repository\OpdiversRepository;
use App\Repository\PaiementRepository;
use App\Service\PDFService;
use Dompdf\Dompdf;
use Dompdf\Options;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class RecettecomptcheqController extends AbstractController
{
    private $PDFService;

    public function __construct(PDFService $PDFService)
    {
        $this->PDFService = $PDFService;
    }
    #[Route('/recettecomptcheq', name: 'app_recettecomptcheq')]
    public function index(Request $request, InscriptionRepository $inscriptionRepository, PaiementRepository $paiementRepository): Response
    {
        $form = $this->createForm(ComptetierType::class);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) 
        {
            $datdeb = $form->get('datdeb')->getData();
            $datfin = $form->get('datfin')->getData();
            $ids = $this->getUser()->getSiteiua()->getId();
            $Tmontantverse = 0;
            $Tmontantespece = 0;
            $Tmontantcheque = 0;
            $Tmontantvirement = 0;
            $Tautremontant = 0;
            $paiement = $paiementRepository->findByrecettecomptcheq($datdeb,$datfin,$ids);
            foreach($paiement as $paiements)
            {
                $Tmontantverse += $paiements->getMontantverse();
                $Tmontantespece += $paiements->getMtespecech();
                $Tmontantcheque += $paiements->getMtchequech();
                $Tmontantvirement += $paiements->getMtvirementch();
                $Tautremontant += $paiements->getMtautresch();
                $matetud = $paiements->getMatetud();
                $inscription = $inscriptionRepository->findBy(['matetud' => $matetud]);
                foreach ($inscription as $inscriptions) {
                    $paiements->nom = $inscriptions->getNometud();
                    $paiements->prenom = $inscriptions->getPrenometud();
                }
            }
            $siteiua = $this->getUser()->getSiteiua();
            $base_url_image = $this->PDFService->getlogo();

            $pdfOptions = new Options();
            $pdfOptions->set('defaultFont', 'Georgia');
            $dompdf = new Dompdf($pdfOptions);

            $html = $this->renderView('recettecomptcheq/print.html.twig', [
                'title' => ' ETAT DES RECETTES CHEQUE',
                    'datedebut' => $datdeb,
                    'datefin' => $datfin,
                    'paiement' => $paiement,
                    'Tmontantverse' => $Tmontantverse,
                    'Tmontantespece' => $Tmontantespece,
                    'Tmontantcheque' => $Tmontantcheque,
                    'Tmontantvirement' => $Tmontantvirement,
                    'Tautremontant' => $Tautremontant,
                    'siteiua' => $siteiua,
                    'base_url' => $base_url_image
            ]);

            $dompdf->loadhtml($html);
            $dompdf->setPaper('A4', 'landscape');
            $dompdf->render();

            $dompdf->stream("Liste des étudiants", [
                'Attachment' => false
            ]);
            exit;
        }
        return $this->render('recettecomptcheq/index.html.twig', [
            'titles' => 'Recette compt cheq ',
            'form' => $form,
        ]);
    }
    #[Route('/recettecaisse', name: 'app_recettecaisse')]
    public function recettecaisse (Request $request, InscriptionRepository $inscriptionRepository, PaiementRepository $paiementRepository): Response
    {
        $form = $this->createForm(ComptetierType::class);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) 
        {
            $datdeb = $form->get('datdeb')->getData();
            $datfin = $form->get('datfin')->getData();
            $ids = $this->getUser()->getSiteiua()->getId();
            $Tmontantverse = 0;
            $Tmontantespece = 0;
            $Tmontantcheque = 0;
            $Tmontantvirement = 0;
            $Tautremontant = 0;
            $paiement = $paiementRepository->findByrecettecaisse($datdeb,$datfin,$ids);
            foreach($paiement as $paiements)
            {
                $Tmontantverse += $paiements->getMontantverse();
                $Tmontantespece += $paiements->getMtespecech();
                $Tmontantcheque += $paiements->getMtchequech();
                $Tmontantvirement += $paiements->getMtvirementch();
                $Tautremontant += $paiements->getMtautresch();
                $matetud = $paiements->getMatetud();
                $inscription = $inscriptionRepository->findBy(['matetud' => $matetud]);
                foreach ($inscription as $inscriptions) {
                    $paiements->nom = $inscriptions->getNometud();
                    $paiements->prenom = $inscriptions->getPrenometud();
                }
            }
            $siteiua = $this->getUser()->getSiteiua();
            $base_url_image = $this->PDFService->getlogo();

            $pdfOptions = new Options();
            $pdfOptions->set('defaultFont', 'Georgia');
            $dompdf = new Dompdf($pdfOptions);

            $html = $this->renderView('recettecomptcheq/print.html.twig', [
                'title' => ' ETAT DES RECETTES CHEQUE',
                    'datedebut' => $datdeb,
                    'datefin' => $datfin,
                    'paiement' => $paiement,
                    'Tmontantverse' => $Tmontantverse,
                    'Tmontantespece' => $Tmontantespece,
                    'Tmontantcheque' => $Tmontantcheque,
                    'Tmontantvirement' => $Tmontantvirement,
                    'Tautremontant' => $Tautremontant,
                    'siteiua' => $siteiua,
                    'base_url' => $base_url_image
            ]);

            $dompdf->loadhtml($html);
            $dompdf->setPaper('A4', 'landscape');
            $dompdf->render();

            $dompdf->stream("Etat des recettes", [
                'Attachment' => false
            ]);
            exit;
        }
        return $this->render('recettecomptcheq/index.html.twig', [
            'titles' => 'Recette',
            'form' => $form,
        ]);
    }
    #[Route('/recettesformationcaisse', name: 'app_recette_formation')]
    public function recettediverscompt(Request $request, OpdiversRepository $opdiversRepository): Response
    {
        // Création du formulaire pour sélectionner la période
        $form = $this->createForm(ComptetierType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Récupérer les dates et le filtre éventuel (libellé d’opération)
            $datdeb = $form->get('datdeb')->getData();
            $datfin = $form->get('datfin')->getData();
            $ids = $this->getUser()->getSiteiua()->getId();

            if ($datfin >= $datdeb) {
                $Tmontantverse = 0;
                $Tmontantespece = 0;
                $Tmontantcheque = 0;
                $Tmontantvirement = 0;
                $Tautremontant = 0;
                // Récupérer les enregistrements d'Opdivers dans la plage de dates
                $opdiversList = $opdiversRepository->findByPeriod($datdeb,$datfin,$ids);
                foreach ($opdiversList as $opdivers) {
                    $Tmontantverse += $opdivers->getMontantverse();
                    $Tmontantespece += $opdivers->getMtespece();
                    $Tmontantcheque += $opdivers->getMtcheque();
                    $Tmontantvirement += $opdivers->getMtvirement();
                    $Tautremontant += $opdivers->getMtautre();
                }
                $siteiua = $this->getUser()->getSiteiua();
                $base_url_image = $this->PDFService->getlogo();
                // Configurer Dompdf pour la génération du PDF
                $pdfOptions = new Options();
                $pdfOptions->set('defaultFont', 'Arial');
                $dompdf = new Dompdf($pdfOptions);

                // Générer le contenu HTML pour le PDF
                $html = $this->renderView('recettesdiverses/print.html.twig', [
                    'title' => ' ETAT DES RECETTES DIVERSES',
                    'datedebut' => $datdeb,
                    'datefin' => $datfin,
                    'opdiversList' => $opdiversList,
                    'Tmontantverse' => $Tmontantverse,
                    'Tmontantespece' => $Tmontantespece,
                    'Tmontantcheque' => $Tmontantcheque,
                    'Tmontantvirement' => $Tmontantvirement,
                    'Tautremontant' => $Tautremontant,
                    'siteiua' => $siteiua,
                    'base_url' => $base_url_image
                ]);

                // Charger le HTML dans Dompdf et configurer la page
                $dompdf->loadHtml($html);
                $dompdf->setPaper('A4', 'Landscape');
                $dompdf->render();

                // Retourner le PDF directement à l'utilisateur
                $dompdf->stream("recette_opdivers_{$datdeb->format('Y-m-d')}_{$datfin->format('Y-m-d')}.pdf", [
                    "Attachment" => false
                ]);
                exit;
            } else {
                $this->addFlash('error', 'La date de fin doit être postérieure ou égale à la date de début.');
            }
        }

        // Affichage du formulaire
        return $this->render('recettesdiverses/create.html.twig', [
            'form' => $form,
            'titles' => 'Recette Diverses',
        ]);
    }
}
