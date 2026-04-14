<?php

namespace App\Controller;

use App\Form\BilanarriereType;
use App\Form\EtudiantinscritType;
use App\Form\EditionbadgeType;
use Dompdf\Dompdf;
use Dompdf\Options;
use App\Service\PDFService;
use App\Repository\InscriptionRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class BadgeController extends AbstractController
{
        private $PDFService;

    public function __construct(PDFService $PDFService)
    {
        $this->PDFService = $PDFService;
    }
    #[Route('/editionbadge', name: 'app_badge_edition')]
    public function editionbadge(Request $request): Response
    {
        $form = $this->createForm(EditionbadgeType::class);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $data = $form->getData();
            dd($data);
            // Process the data as needed
            // For example, save it to the database or perform some action
        }
        return $this->render('badge/edition.html.twig', [
            'titles' => 'Edition des badges',
            'form' => $form->createView(),
        ]);
    }
    // #[Route('/fichecmpte', name: 'app_badge_fichecmpte')]
    // public function fichecmpte(Request $request): Response
    // {
    //     $form = $this->createForm(EditionbadgeType::class);
    //     $form->handleRequest($request);
    //     if ($form->isSubmitted() && $form->isValid()) {
    //         $data = $form->getData();
    //         dd($data);
    //         // Process the data as needed
    //         // For example, save it to the database or perform some action
    //     }
    //     return $this->render('badge/fichecmpte.html.twig', [
    //         'titles' => 'Edition des badges',
    //         'form' => $form->createView(),
    //     ]);
    // }
    #[Route('/badgeedite', name: 'app_badge_badgeedite')]
    public function badgeedite(Request $request): Response
    {
        $form = $this->createForm(BilanarriereType::class);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $data = $form->getData();
            dd($data);
            // Process the data as needed
            // For example, save it to the database or perform some action
        }
        return $this->render('badge/badgeedite.html.twig', [
            'titles' => 'ETAT Compteur badge',
            'form' => $form->createView(),
        ]);
    }
    #[Route('/fichecompte', name: 'app_badge_fichecompte')]
    public function fichecompte(Request $request): Response
    {
        $form = $this->createForm(EtudiantinscritType::class);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $data = $form->getData();

            $siteiua = $this->getUser()->getSiteiua();
                $base_url_image = $this->PDFService->getlogo();

                $pdfOptions = new Options();
                $pdfOptions->set('defaultFont', 'Georgia');
                $dompdf = new Dompdf($pdfOptions);

                $html = $this->renderView('badge/printfichecompte.html.twig', [
                    'titles' => 'Bilan impots',
                    'base_url' => $base_url_image,
                    'siteiua' => $siteiua,
                ]);
                $dompdf->loadhtml($html);
                $dompdf->setPaper('A4', 'portrait');
                $dompdf->render();

                $dompdf->stream("Liste des Recetts arriéré", [
                    'Attachment' => false
                ]);
                exit;
            // Process the data as needed
            // For example, save it to the database or perform some action
        }
        return $this->render('badge/fichecompte.html.twig', [
            'titles' => 'ETAT Compteur badge',
            'form' => $form->createView(),
        ]);
    }

}
