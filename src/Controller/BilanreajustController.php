<?php

namespace App\Controller;

use App\Form\BilanreajustType;
use App\Repository\InscriptionRepository;
use App\Repository\PaiementRepository;
use App\Service\PDFService;
use Dompdf\Dompdf;
use Dompdf\Options;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class BilanreajustController extends AbstractController
{
    private $PDFService;

    public function __construct(PDFService $PDFService)
    {
        $this->PDFService = $PDFService;
    }
    #[Route('/bilanreajust', name: 'app_bilanreajust')]
    public function index(Request $request, InscriptionRepository $inscriptionRepository, PaiementRepository $paiementRepository): Response
    {
        $form = $this->createForm(BilanreajustType::class);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $objannee = $form->get('anneescolaire')->getData();
            $annee = $objannee->getLibelleannee();
            $datdeb = $form->get('datdeb')->getData();
            $datfin = $form->get('datfin')->getData();
            $ids = $this->getUser()->getSiteiua()->getId();
            $paiement = $paiementRepository->findForBilanReajust($datdeb, $datfin, $ids);
            $etudinfo = [];
            $Tmontantverse = 0;
            $Tmontantespece = 0;
            $Tmontantcheque = 0;
            $Tmontantvirement = 0;
            $Tautremontant = 0;
            foreach ($paiement as $paiements) {
                $matetud = $paiements->getMatetud();
                $Tmontantverse += $paiements->getMontantverse();
                $Tmontantespece += $paiements->getMtespecech();
                $Tmontantcheque += $paiements->getMtchequech();
                $Tmontantvirement += $paiements->getMtvirementch();
                $Tautremontant += $paiements->getMtautresch();
                $inscription = $inscriptionRepository->findBy(['matetud' => $matetud, 'enattente' => 1]);
                foreach ($inscription as $inscriptions) {
                    $paiements->nometud = $inscriptions->getNometud();
                    $paiements->prenometud = $inscriptions->getPrenometud();
                }
            }

            $etudinfo = array_merge($etudinfo, $paiement);
            //Recuperation du site
            $siteiua = $this->getUser()->getSiteiua();
            $base_url_image = $this->PDFService->getlogo();

            $pdfOptions = new Options();
            $pdfOptions->set('defaultFont', 'Georgia');
            $dompdf = new Dompdf($pdfOptions);

            $html = $this->renderView('bilanreajust/print.html.twig', [
                'titles' => 'Bilan impots',
                'datdeb' => $datdeb,
                'datfin' => $datfin,
                'etudinfo' => $etudinfo,
                'Tmontantverse' => $Tmontantverse,
                'Tmontantespece' => $Tmontantespece,
                'Tmontantcheque' => $Tmontantcheque,
                'Tmontantvirement' => $Tmontantvirement,
                'Tautremontant' => $Tautremontant,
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
        return $this->render('bilanreajust/index.html.twig', [
            'titles' => 'Bilan réajustements',
            'form' => $form
        ]);
    }
}
