<?php

namespace App\Controller;

use App\Form\EtatreductionsType;
use App\Repository\EtudiantRepository;
use App\Repository\PaiementRepository;
use App\Service\PDFService;
use Dompdf\Dompdf;
use Dompdf\Options;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class EtatreportController extends AbstractController
{
    private $PDFService;

    public function __construct(PDFService $PDFService)
    {
        $this->PDFService = $PDFService;
    }
    #[Route('/etatreport', name: 'app_etatreport')]
    public function index(Request $request, PaiementRepository $paiementRepository, EtudiantRepository $etudiantRepository): Response
    {
        $form = $this->createForm(EtatreductionsType::class);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
        $objannee = $form->get('anneescolaire')->getData();
        $annee = $objannee->getLibelleannee();
        $idannee =$objannee->getId();
        $ids = $this->getUser()->getSiteiua()->getId();
        $total =0;
        $paiement = $paiementRepository->findbyetatreport($annee,$ids);
        foreach ($paiement as $paiements) {
            $matetud = $paiements->getMatetud();
            $etudiant = $etudiantRepository->findBy(['matetud' => $matetud]);
            foreach ($etudiant as $etudiants) {
                $paiements->nom = $etudiants->getNometud();
                $paiements->prenom = $etudiants->getPrenometud();
            }
            $total += $paiements->getMontantverse();
        }
            $siteiua = $this->getUser()->getSiteiua();
            $base_url_image = $this->PDFService->getlogo();

                $pdfOptions = new Options();
                $pdfOptions->set('defaultFont', 'Georgia');
                $dompdf = new Dompdf($pdfOptions);

                $html = $this->renderView('etatreport/print.html.twig', [
                    'titles' => 'Etat des Reports',
                    'paiement' => $paiement,
                    'total' => $total,
                    'annee' => $annee,
                    'base_url' => $base_url_image,
                    'siteiua' => $siteiua,
                ]);
            $dompdf->loadhtml($html);
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();

            $dompdf->stream("Etat des reports", [
                'Attachment' => false
            ]);
            exit;
        }
        return $this->render('etatreport/index.html.twig', [
            'titles' => '',
            'form' => $form,
        ]);
    }
}
