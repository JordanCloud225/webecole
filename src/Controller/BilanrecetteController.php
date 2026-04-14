<?php

namespace App\Controller;

use App\Form\BilanrecetteType;
use App\Repository\InscriptionRepository;
use App\Repository\PaiementRepository;
use App\Service\PDFService;
use Dompdf\Dompdf;
use Dompdf\Options;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class BilanrecetteController extends AbstractController
{
    private $PDFService;

    public function __construct(PDFService $PDFService)
    {
        $this->PDFService = $PDFService;
    }
    #[Route('/bilanrecette', name: 'app_bilanrecette')]
    public function index(Request $request, PaiementRepository $paiementRepository, InscriptionRepository $inscriptionRepository): Response
    {
        
        $form = $this->createForm(BilanrecetteType::class);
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
            $Timpot = 0;
            $paiement = $paiementRepository->findByPeriod($datdeb, $datfin, $ids); // recuperer les paiements par periode
            if (!empty($paiement)) {
                $etudiantinfos = [];
                foreach ($paiement as $paiements) {
                    $matetud =  $paiements->getMatetud();
                    $Tmontantverse += $paiements->getMontantverse();
                    $Tmontantespece += $paiements->getMtespecech();
                    $Tmontantcheque += $paiements->getMtchequech();
                    $Tmontantvirement += $paiements->getMtvirementch();
                    $Tautremontant += $paiements->getMtautresch();
                    $Timpot += $paiements->getMtimpot();
                    $inscription = $inscriptionRepository->findBy(['matetud' => $matetud, 'enattente' => 1]);
                    foreach ($inscription as $inscriptions) {
                        $paiements->nometud = $inscriptions->getNometud();
                        $paiements->prenometud = $inscriptions->getPrenometud();
                    }
                }
                $etudiantinfos = array_merge($etudiantinfos, $paiement);
            }
            //Recuperation du site
            $siteiua = $this->getUser()->getSiteiua();
            $base_url_image = $this->PDFService->getlogo();

            $pdfOptions = new Options();
            $pdfOptions->set('defaultFont', 'Georgia');
            $dompdf = new Dompdf($pdfOptions);

            $html = $this->renderView('bilanrecette/print.html.twig', [
                'title' => 'Bilan recette',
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

            $dompdf->stream("Liste des Recetts ", [
                'Attachment' => false
            ]);
            exit;
        }
        return $this->render('bilanrecette/index.html.twig', [
            'titles' => 'Bilan recette',
            'form' => $form
        ]);
    }
}
