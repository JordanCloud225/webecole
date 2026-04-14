<?php

namespace App\Controller;

use App\Form\CompteurattestationType;
use App\Repository\CompteurattestationRepository;
use App\Service\PDFService;
use Dompdf\Dompdf;
use Dompdf\Options;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class CompteurattestationController extends AbstractController
{
    private $PDFService;

    public function __construct(PDFService $PDFService)
    {
        $this->PDFService = $PDFService;
    }
    #[Route('/compteurattestation', name: 'app_compteurattestation')]
    public function create(Request $request, CompteurattestationRepository $compteurattestationRepository): Response
    {
        $form = $this->createForm(CompteurattestationType::class);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $choix = $request->request->get('action');
            $datdeb = $form->get('datdeb')->getData();
            $datfin = $form->get('datfin')->getData();
            $objannee = $form->get('anneescolaire')->getData();
            $annee = $objannee->getLibelleannee();
            $yeardeb = $datdeb->format('Y');
            $yearfin = $datfin->format('Y');
            $ids = $this->getUser()->getSiteiua()->getId();
            

            if ($datdeb > $datfin) {
                $this->addFlash('error', 'La date de début doit être antérieure à la date de fin.');

                return $this->redirectToRoute('app_compteurattestation', [], Response::HTTP_SEE_OTHER);
            } else {
                if ($choix == 'frequentation') {
                    $compteur = $compteurattestationRepository->findByPeriodfrequent($datdeb, $datfin, $annee, $ids);
                } elseif ($choix == 'inscription') {
                    $compteur = $compteurattestationRepository->findByPeriodinscript($datdeb, $datfin, $annee, $ids);
                }
                $siteiua = $this->getUser()->getSiteiua();
                $base_url_image = $this->PDFService->getlogo();

                $pdfOptions = new Options();
                $pdfOptions->set('defaultFont', 'Georgia');
                $dompdf = new Dompdf($pdfOptions);

                $html = $this->renderView('compteurattestation/print.html.twig', [
                    'titles' => 'Liste d\'attestation',
                    'compteur' => $compteur,
                    'datdeb' => $datdeb,
                    'datfin' => $datfin,
                    'annee' => $annee,
                    'base_url' => $base_url_image,
                    'siteiua' => $siteiua,


                ]);
            }
            $dompdf->loadhtml($html);
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();

            $dompdf->stream("Liste des Attestations", [
                'Attachment' => false
            ]);
            exit;
        }
        return $this->render('compteurattestation/index.html.twig', [
            'titles' => 'Compteur d\'attestation',
            'form' => $form,
        ]);
    }
}
