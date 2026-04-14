<?php

namespace App\Controller;

use App\Form\BilanarriereType;
use App\Repository\InscriptionRepository;
use App\Repository\PaiementRepository;
use App\Service\PDFService;
use Dompdf\Dompdf;
use Dompdf\Options;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class BilanarriereController extends AbstractController
{
    private $PDFService;

    public function __construct(PDFService $PDFService)
    {
        $this->PDFService = $PDFService;
    }
    #[Route('/bilanarriere', name: 'app_bilanarriere')]
    public function index(Request $request, PaiementRepository $paiementRepository, InscriptionRepository $inscriptionRepository): Response
    {
        $form = $this->createForm(BilanarriereType::class);
        $form->handleRequest($request);
        if ($form->isSubmitted() &&  $form->isValid()) {
            $objannee = $form->get('anneescolaire')->getData();
            $datdeb = $form->get('datdeb')->getData();
            $datfin = $form->get('datfin')->getData();
            $annee = $objannee->getLibelleannee();
            $ids = $this->getUser()->getSiteiua()->getId();
            $Tmontantverse = 0;
            $Tmontantespece = 0;
            $Tmontantcheque = 0;
            $Tmontantvirement = 0;
            $Tautremontant = 0;
            $Timpot = 0;
            $paiement = $paiementRepository->findByBilanArriere($annee,$datdeb, $datfin,$ids);
            foreach ($paiement as $paiements) {
                $Tmontantverse += $paiements[0]->getMontantverse();
                $Tmontantespece += $paiements[0]->getMtespecech();
                $Tmontantcheque += $paiements[0]->getMtchequech();
                $Tmontantvirement += $paiements[0]->getMtvirementch();
                $Tautremontant += $paiements[0]->getMtautresch();
                $Timpot += $paiements[0]->getMtimpot();
            }
            //Recuperation du site
            $siteiua = $this->getUser()->getSiteiua();
            $base_url_image = $this->PDFService->getlogo();

            $pdfOptions = new Options();
            $pdfOptions->set('defaultFont', 'Georgia');
            $dompdf = new Dompdf($pdfOptions);

            $html = $this->renderView('bilanarriere/print.html.twig', [
                'titles' => 'Bilan recette',
                'datdeb' => $datdeb,
                'datfin' => $datfin,
                'paiement' => $paiement,
                'Tmontantverse' => $Tmontantverse,
                'Tmontantespece' => $Tmontantespece,
                'Tmontantcheque' => $Tmontantcheque,
                'Tmontantvirement' => $Tmontantvirement,
                'Tautremontant' => $Tautremontant,
                'Timpot' => $Timpot,
                'base_url' => $base_url_image,
                'siteiua' => $siteiua,
            ]);

            $dompdf->loadhtml($html);
            $dompdf->setPaper('A4', 'landscape');
            $dompdf->render();

            $dompdf->stream("Liste des Recetts arriéré", [
                'Attachment' => false
            ]);
            exit;
        }
        return $this->render('bilanarriere/index.html.twig', [
            'titles' => 'Bilan recette arriéré',
            'form' => $form,
        ]);
    }
}
