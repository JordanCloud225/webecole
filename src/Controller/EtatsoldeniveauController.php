<?php

namespace App\Controller;

use App\Form\EtatsoldeniveauType;
use App\Repository\InscriptionRepository;
use App\Repository\PaiementRepository;
use App\Service\PDFService;
use Dompdf\Dompdf;
use Dompdf\Options;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class EtatsoldeniveauController extends AbstractController
{
    private $PDFService;

    public function __construct(PDFService $PDFService)
    {
        $this->PDFService = $PDFService;
    }
    #[Route('/etatsoldeniveau', name: 'app_etatsoldeniveau')]
    public function index(Request $request, InscriptionRepository $inscriptionRepository,PaiementRepository $paiementRepository): Response
    {
        
        $form = $this->createForm(EtatsoldeniveauType::class);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $objannee = $form->get('anneescolaire')->getData();
            $objniveau = $form->get('niveau')->getData();
            $idannee = $objannee->getId();
            $idniveau = $objniveau->getId();
            $annee = $objannee->getLibelleannee();
            $niveau = $objniveau->getLibelleniveau();
            $datdeb = $form->get('datdeb')->getData();
            $datfin = $form->get('datfin')->getData();
            $ids = $this->getUser()->getSiteiua()->getId();
            $Tmontant = 0;
            $Ttotalpaye = 0;
            $Tsolde = 0;
            $etudinfo = [];

            $inscription = $inscriptionRepository->findByEtatSoldeNiveau($idannee,$idniveau,$datdeb,$datfin,$ids);

            foreach($inscription as $inscriptions)
            {
                $matetud = $inscriptions[0]->getMatetud();
                $Tmontant += $inscriptions[0]->getMontant();
                $Ttotalpaye += $inscriptions['totalpaye'];
                $Tsolde += $inscriptions[0]->getSolde();
            }

            $etudinfo = array_merge($etudinfo,$inscription);
            $base_url = $_SERVER['SYMFONY_DEFAULT_ROUTE_URL'];
            //Recuperation du site
            $siteiua = $this->getUser()->getSiteiua();
            $base_url_image = $this->PDFService->getlogo();

            $pdfOptions = new Options();
            $pdfOptions->set('defaultFont', 'Georgia');
            $dompdf = new Dompdf($pdfOptions);

            $html = $this->renderView('etatsoldeniveau/print.html.twig', [
                'titles' => 'Etat Solde des niveaus',
                'etudinfo' => $etudinfo,
                'annee' => $annee,
                'niveau' => $niveau,
                'Tmontant' => $Tmontant,
                'Ttotalpaye' => $Ttotalpaye,
                'Tsolde' => $Tsolde,
                'datdeb' => $datdeb,
                'datfin' => $datfin,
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
        return $this->render('etatsoldeniveau/index.html.twig', [
            'titles' => 'Etat Soldes des Niveaus',
            'form' => $form,
        ]);
    }
}
