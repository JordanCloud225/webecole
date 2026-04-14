<?php

namespace App\Controller;

use App\Entity\Opdivers;
use App\Form\ComptetierType;
use App\Form\RecettediverstogeType;
use App\Form\RecettesdiversType;
use App\Repository\OpdiversRepository;
use App\Service\PDFService;
use Dompdf\Dompdf;
use Dompdf\Options;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class RecettesdiversesController extends AbstractController
{
    private $PDFService;

    public function __construct(PDFService $PDFService)
    {
        $this->PDFService = $PDFService;
    }
    #[Route('/recettesdiversescompt', name: 'app_recettesdiverses_compt')]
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
                $opdiversList = $opdiversRepository->findByPeriod($datdeb, $datfin,$ids);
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
    #[Route('/recettesdiversescomptcheq', name: 'app_recettesdiverses_comptcheq')]
    public function recettediverscomptcheq(Request $request, OpdiversRepository $opdiversRepository): Response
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
                $opdiversList = $opdiversRepository->findByPeriods($datdeb, $datfin,$ids);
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
    #[Route('/recettesdiversestoge', name: 'app_recettesdiverses_toge')]
    public function recettediverstoge(Request $request, OpdiversRepository $opdiversRepository): Response
    {
        // Création du formulaire pour sélectionner la période
        $form = $this->createForm(RecettediverstogeType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Récupérer les dates et le filtre éventuel (libellé d’opération)
            $datdeb = $form->get('datdeb')->getData();
            $datfin = $form->get('datfin')->getData();
            $objopdivers = $form->get('libelle')->getData();
            $libelle = $objopdivers->getLibelleop();
            $ids = $this->getUser()->getSiteiua()->getId();

            if ($datfin >= $datdeb) {
                $Tmontantverse = 0;
                $Tmontantespece = 0;
                $Tmontantcheque = 0;
                $Tmontantvirement = 0;
                $Tautremontant = 0;
                // Récupérer les enregistrements d'Opdivers dans la plage de dates
                $opdiversList = $opdiversRepository->findByPeriodtoge($datdeb, $datfin,$libelle,$ids);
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
                $html = $this->renderView('recettesdiverses/prints.html.twig', [
                    'title' => ' ETAT TOGE',
                    'datedebut' => $datdeb,
                    'datefin' => $datfin,
                    'libelle' => $libelle,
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
        return $this->render('recettesdiverses/creates.html.twig', [
            'form' => $form,
            'titles' => 'Recette Diverses',
        ]);
    }
}
