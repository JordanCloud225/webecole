<?php

namespace App\Controller;

use App\Form\ListeENAType;
use App\Repository\EtudiantRepository;
use App\Repository\OpdiversRepository;
use App\Service\PDFService;
use Dompdf\Dompdf;
use Dompdf\Options;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ListeENAController extends AbstractController
{
    private $PDFService;

    public function __construct(PDFService $PDFService)
    {
        $this->PDFService = $PDFService;
    }
    #[Route('/listeENA', name: 'app_liste_ENA')]
    public function index(Request $request, OpdiversRepository $opdiversRepository, EtudiantRepository $etudiantRepository): Response
    {
        $form = $this->createForm(ListeENAType::class);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $objannee = $form->get('anneescolaire')->getData();
            $annee = $objannee->getLibelleannee();
            $datdeb = $form->get('datdeb')->getData();
            $datfin = $form->get('datfin')->getData();
            $ids = $this->getUser()->getSiteiua()->getId();
            $etudinfo = [];
            $total = 0;
            $opdiver = $opdiversRepository->findByYeahAndPeriod($annee, $datdeb, $datfin,$ids);
            foreach ($opdiver as $opdivers) {
                $matetud = $opdivers->getMatetud();
                $etudiant = $etudiantRepository->findBy(['matetud' => $matetud]);
                foreach ($etudiant as $etudiants) {
                    $opdivers->contact = $etudiants->getContactetudiant();
                    $opdivers->mail = $etudiants->getMailetud();
                }
                $total += $opdivers->getMontantverse();
            } 
            $etudinfo = array_merge($etudinfo,$opdiver);
            $siteiua = $this->getUser()->getSiteiua();
            $base_url_image = $this->PDFService->getlogo();

                $pdfOptions = new Options();
                $pdfOptions->set('defaultFont', 'Georgia');
                $dompdf = new Dompdf($pdfOptions);

                $html = $this->renderView('liste_ena/print.html.twig', [
                    'titles' => 'Liste des étudiants',
                    'annee' => $annee,
                    'datdeb' => $datdeb,
                    'datfin' => $datfin,
                    'etudinfo' => $etudinfo,
                    'total' => $total,
                    'base_url' => $base_url_image,
                    'siteiua' => $siteiua,
                ]);

                $dompdf->loadhtml($html);
                $dompdf->setPaper('A4', 'portrait');
                $dompdf->render();

                $dompdf->stream("Liste des étudiants", [
                    'Attachment' => false
                ]);
                exit;
            }
        
        return $this->render('liste_ena/index.html.twig', [
            'titles' => 'Liste Concours ENA',
            'form' => $form
        ]);
    }
}
