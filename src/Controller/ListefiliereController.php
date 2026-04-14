<?php

namespace App\Controller;

use App\Form\EtudiantparclasseType;
use App\Repository\InscriptionRepository;
use App\Service\PDFService;
use Dompdf\Dompdf;
use Dompdf\Options;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ListefiliereController extends AbstractController
{
    private $PDFService;

    public function __construct(PDFService $PDFService)
    {
        $this->PDFService = $PDFService;
    }
    #[Route('/listefiliere', name: 'app_listefiliere')]
    public function index(Request $request, InscriptionRepository $inscriptionRepository): Response
    {
        $form = $this->createForm(EtudiantparclasseType::class);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $objannee = $form->get('anneescolaire')->getData();
            $idannee = $objannee->getId();
            $annee = $objannee->getLibelleannee();
            $ids = $this->getUser()->getSiteiua()->getId();
            $inscription = $inscriptionRepository->findByfiliereannee($idannee, $ids);

            $siteiua = $this->getUser()->getSiteiua();
            $base_url_image = $this->PDFService->getlogo();
            $pdfOptions = new Options();
            $pdfOptions->set('defaultFont', 'Arial');
            $dompdf = new Dompdf($pdfOptions);

            // Préparer le HTML pour le PDF
            $html = $this->renderView('listefiliere/print.html.twig', [
                'annee' => $annee,
                'inscription'=> $inscription,
                'base_url' => $base_url_image,
                'siteiua' => $siteiua,
            ]);

            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();

            $dompdf->stream("Liste Niveau/Filiere.pdf", [
                "Attachment" => false
            ]);
            exit;
        }
        return $this->render('listefiliere/index.html.twig', [
            'titles' => '',
            'form' => $form->createView(),
        ]);
    }
}
