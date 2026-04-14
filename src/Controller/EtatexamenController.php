<?php

namespace App\Controller;

use App\Form\EtatexamenType;
use App\Repository\OpdiversRepository;
use App\Service\PDFService;
use Dompdf\Dompdf;
use Dompdf\Options;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class EtatexamenController extends AbstractController
{
    private $PDFService;

    public function __construct(PDFService $PDFService)
    {
        $this->PDFService = $PDFService;
    }
    #[Route('/etatexamen', name: 'app_etatexamen')]
    public function index(Request $request, OpdiversRepository $opdiversRepository): Response
    {
        $form = $this->createForm(EtatexamenType::class);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $datdeb = $form->get('datdeb')->getData();
            $datfin = $form->get('datfin')->getData();
            $ids = $this->getUser()->getSiteiua()->getId();
            $opdivers = $opdiversRepository->findByPeriod($datdeb, $datfin,$ids);
            $siteiua = $this->getUser()->getSiteiua();
            $base_url_image = $this->PDFService->getlogo();

            $pdfOptions = new Options();
            $pdfOptions->set('defaultFont', 'Georgia');
            $dompdf = new Dompdf($pdfOptions);

            $html = $this->renderView('etatexamen/print.html.twig', [
                'titles' => 'Liste d\'attestation',
                'opdivers' => $opdivers,
                'datdeb' => $datdeb,
                'datfin' => $datfin,
                'base_url' => $base_url_image,
                'siteiua' => $siteiua,
            ]);

            $dompdf->loadhtml($html);
            $dompdf->setPaper('A4', 'landscape');
            $dompdf->render();
            $dompdf->stream("Liste des Attestations", [
                'Attachment' => false
            ]);
            exit;
        }
        return $this->render('etatexamen/create.html.twig', [
            'titles' => 'Etat examen',
            'form' => $form,
        ]);
    }
}
