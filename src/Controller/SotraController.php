<?php

namespace App\Controller;

use App\Form\DatdebDatfinType;
use App\Repository\InscriptionRepository;
use App\Repository\PaiementsotraRepository;
use App\Service\PDFService;
use Dompdf\Dompdf;
use Dompdf\Options;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/sotra')]
class SotraController extends AbstractController
{
    private $PDFService;

    public function __construct(PDFService $PDFService)
    {
        $this->PDFService = $PDFService;
    }
    #[Route('/', name: 'app_sotra')]
    public function index(): Response
    {
        return $this->render('sotra/index.html.twig', [
            'titles' => 'Sotra Index',
        ]);
    }
    #[Route('/paiement', name: 'app_sotra_paiement')]
    public function paiement(): Response
    {
        return $this->render('sotra/paiement.html.twig', [
            'titles' => 'Table paiement sotra',
        ]);
    }
    #[Route('/recette', name: 'app_sotra_recette')]
    public function recette(Request $request, InscriptionRepository $inscriptionRepository, PaiementsotraRepository $paiementsotraRepository): Response
    {
        $form = $this->createForm(DatdebDatfinType::class);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $datdeb = $form->get('datdeb')->getData();
            $datfin = $form->get('datfin')->getData();
            $ids = $this->getUser()->getSiteiua()->getId();
            $Tmontantverse = 0;
            $Tmontantespece = 0;
            $Tmontantcheque = 0;
            $Tmontantvirement = 0;
            $Tautremontant = 0;

            $paiementsotra = $paiementsotraRepository->findbyrecettesotra($datdeb,$datfin,$ids);
            foreach ($paiementsotra as $paiementsotras) {
                 $Tmontantverse += $paiementsotras->getMontantverse();
                $Tmontantespece += $paiementsotras->getMtespecech();
                $Tmontantcheque += $paiementsotras->getMtchequech();
                $Tmontantvirement += $paiementsotras->getMtvirementch();
                $Tautremontant += $paiementsotras->getMtautrech();
            }
                    $siteiua = $this->getUser()->getSiteiua();
                    $base_url_image = $this->PDFService->getlogo();

                    $pdfOptions = new Options();
                    $pdfOptions->set('defaultFont', 'Georgia');
                    $dompdf = new Dompdf($pdfOptions);

                    $html = $this->renderView('sotra/printrecette.html.twig', [
                        'title' => 'ETAT DES RECETTES TRANSPORT ET LOGEMENT',
                        'datdeb' => $datdeb,
                        'datfin' => $datfin,
                        'Tautremontant' => $Tautremontant,
                        'Tmontantvirement' => $Tmontantvirement,
                        'Tmontantcheque' => $Tmontantcheque,
                        'Tmontantespece' => $Tmontantespece,
                        'Tmontantverse' => $Tmontantverse,
                        'paiementsotra' => $paiementsotra,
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
        return $this->render('sotra/recette.html.twig', [
            'titles' => 'Recette Sotra',
            'form' => $form,
        ]);
    }
    
}
