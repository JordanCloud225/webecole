<?php

namespace App\Controller;

use App\Form\BilanarriereType;
use App\Repository\EtudiantRepository;
use App\Repository\InscriptionRepository;
use Dompdf\Dompdf;
use Dompdf\Options;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ImportController extends AbstractController
{
    #[Route('/import', name: 'app_import')]
    public function index(Request $request, InscriptionRepository $inscriptionRepository): Response
    {
        $form = $this->createForm(BilanarriereType::class);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $objannee = $form->get('anneescolaire')->getData();
            $datdeb = $form->get('datdeb')->getData();
            $datfin = $form->get('datfin')->getData();
            $annee = $objannee->getLibelleannee();
            $idannee = $objannee->getId();
            $ids = $this->getUser()->getSiteiua()->getId();

            $inscription = $inscriptionRepository->findByImport($idannee, $datdeb, $datfin, $ids);

            $base_url = $_SERVER['SYMFONY_DEFAULT_ROUTE_URL'];
            //Recuperation du site
            $siteiua = $this->getUser()->getSiteiua();
            $base_url_image = $base_url . "images/logo.png";

            $pdfOptions = new Options();
            $pdfOptions->set('defaultFont', 'Georgia');
            $dompdf = new Dompdf($pdfOptions);

            $html = $this->renderView('import/print.html.twig', [
                'titles' => 'Import',
                'annee' => $annee,
                'inscription' => $inscription,
                'datdeb' => $datdeb,
                'datfin' => $datfin,
                'base_url' => $base_url_image,
                'siteiua' => $siteiua,
            ]);

            $dompdf->loadhtml($html);
            $dompdf->setPaper('A4', 'landscape');
            $dompdf->render();

            $dompdf->stream("Import", [
                'Attachment' => false
            ]);
            exit;
        }
        return $this->render('import/index.html.twig', [
            'titles' => 'Import',
            'form' => $form
        ]);
    }
}
