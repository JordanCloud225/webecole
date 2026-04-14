<?php

namespace App\Controller;

use App\Form\ComptetierType;
use App\Repository\InscriptionRepository;
use App\Repository\PaiementRepository;
use App\Service\PDFService;
use Dompdf\Dompdf;
use Dompdf\Options;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class OperationpostcomptController extends AbstractController
{
    private $PDFService;

    public function __construct(PDFService $PDFService)
    {
        $this->PDFService = $PDFService;
    }
    #[Route('/operationpostcompt', name: 'app_operationpostcompt')]
    public function index(Request $request, PaiementRepository $paiementRepository, InscriptionRepository $inscriptionRepository): Response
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
            $paiement = $paiementRepository->findByOperatPostCompt($datdeb,$datfin,$ids);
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

            $html = $this->renderView('operationpostcompt/print.html.twig', [
                'title' => 'OPERATIONS POSTES COMPTABLES',
                    'datdeb' => $datdeb,
                    'datfin' => $datfin,
                    'paiement' => $paiement,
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

            $dompdf->stream("Liste des étudiants", [
                'Attachment' => false
            ]);
            exit;

        }
        return $this->render('operationpostcompt/index.html.twig', [
            'titles' => 'Operation poste comptable',
            'form' => $form,
        ]);
    }
}
