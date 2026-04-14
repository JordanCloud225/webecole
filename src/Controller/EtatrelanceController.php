<?php

namespace App\Controller;

use App\Form\EtatrelanceType;
use App\Repository\InscriptionRepository;
use App\Repository\PaiementRepository;
use App\Service\PDFService;
use Dompdf\Dompdf;
use Dompdf\Options;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class EtatrelanceController extends AbstractController
{
    private $PDFService;

    public function __construct(PDFService $PDFService)
    {
        $this->PDFService = $PDFService;
    }
    #[Route('/etatrelance', name: 'app_etatrelance')]
    public function index(Request $request, InscriptionRepository $inscriptionRepository,PaiementRepository $paiementRepository): Response
    {
        $form = $this->createForm(EtatrelanceType::class);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) 
        {
            $objannee = $form->get('anneescolaire')->getData();
            $idannee = $objannee->getId();
            $annee = $objannee->getLibelleannee();
            $objclasse = $form->get('classe')->getData();
            $classe = $objclasse->getCodegrclass();
            $datedelai = $form->get('datedelai')->getData();
            $ids = $this->getUser()->getSiteiua()->getId();
            $totalpaye = 0;
            $montant = 0;

            $inscription = $inscriptionRepository->findByrelance($idannee,$classe,$ids);
            foreach ($inscription as $inscriptions) {
                $matetud = $inscriptions->getMatetud();
                $paiement = $paiementRepository->findBy(['matetud' => $matetud]);
                foreach ($paiement as $paiements) {
                    $totalpaye += $paiements->getMontantverse();
                }
                $inscriptions->totalpaye = $totalpaye;
                $montant = $inscriptions->getMontant();
                $inscriptions->reste = $montant - $totalpaye;
            }
            $siteiua = $this->getUser()->getSiteiua();
            $base_url_image = $this->PDFService->getlogo();


            $pdfOptions = new Options();
            $pdfOptions->set('defaultFont', 'Calibri');
            $dompdf = new Dompdf($pdfOptions);

            $html = $this->renderView('etatrelance/print.html.twig', [
                'titles' => 'LETTRE DE RELANCE',
                'annee' => $annee,
                'datedelai' => $datedelai,
                'inscription' => $inscription,
                'base_url' => $base_url_image,
                'siteiua' => $siteiua,
            ]);

            $dompdf->loadhtml($html);
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();
            $dompdf->stream("Solde de niveau", [
                'Attachment' => false
            ]);
            exit;
        }
        return $this->render('etatrelance/index.html.twig', [
            'titles' => 'Etat relance',
            'form' => $form,
        ]);
    }
}
