<?php

namespace App\Controller;

use App\Form\EtatsoldeclasseType;
use App\Form\EtatsoldeetudiantType;
use App\Form\ListcontactniveauType;
use App\Repository\InscriptionRepository;
use App\Service\PDFService;
use Dompdf\Dompdf;
use Dompdf\Options;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/Rapport')]
class RapportController extends AbstractController
{
    private $PDFService;

    public function __construct(PDFService $PDFService)
    {
        $this->PDFService = $PDFService;
    }
    #[Route('/', name: 'app_rapport')]
    public function index(): Response
    {
        return $this->render('rapport/index.html.twig', [
            'titles' => 'Rapport',
        ]);
    }
    #[Route('/listenominatif', name: 'app_rapport_listenominatif')]
    public function listenominatif(Request $request, InscriptionRepository $inscriptionRepository): Response
    {
        
        $form = $this->createForm(EtatsoldeclasseType::class);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $objannee = $form->get('anneescolaire')->getData();
            $objclasse = $form->get('classe')->getData();
            $idannee = $objannee->getId();
            $annee = $objannee->getLibelleannee();
            $classe = $objclasse->getCodegrclass();
            $ids = $this->getUser()->getSiteiua()->getId();
            $inscription = $inscriptionRepository->findBylistenominatif($classe,$idannee,$ids);
            $siteiua = $this->getUser()->getSiteiua();
            $base_url_image = $this->PDFService->getlogo();

            $pdfOptions = new Options();
            $pdfOptions->set('defaultFont', 'Georgia');
            $dompdf = new Dompdf($pdfOptions);

            $html = $this->renderView('rapport/printlistnominatif.html.twig', [
                'titles' => 'Liste Nominative des Etudiants ',
                'annee' => $annee,
                    'classe' => $classe,
                    'inscription' => $inscription,
                    'base_url' => $base_url_image,
                    'siteiua' => $siteiua,
            ]);

            $dompdf->loadhtml($html);
            $dompdf->setPaper('A4', 'landscape');
            $dompdf->render();

            $dompdf->stream("Liste Nominative des étudiants", [
                'Attachment' => false
            ]);
            exit;
        }
        return $this->render('rapport/listenominatif.html.twig', [
            'titles' => '',
            'form' => $form
        ]);
    }
    #[Route('/recensementetud', name: 'app_rapport_recensementetud')]
    public function recensementetud(Request $request, InscriptionRepository $inscriptionRepository): Response
    {
        
        $form = $this->createForm(EtatsoldeclasseType::class);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $objannee = $form->get('anneescolaire')->getData();
            $objclasse = $form->get('classe')->getData();
            $choix = $request->request->get('action');
            $idannee = $objannee->getId();
            $annee = $objannee->getLibelleannee();
            $classe = $objclasse->getCodegrclass();
            $ids = $this->getUser()->getSiteiua()->getId();
            $inscription = $inscriptionRepository->findBylistenominatif($classe,$idannee,$ids);
            $siteiua = $this->getUser()->getSiteiua();
            $base_url_image = $this->PDFService->getlogo();
            $pdfOptions = new Options();
            $pdfOptions->set('defaultFont', 'Georgia');
            $dompdf = new Dompdf($pdfOptions);
            if ($choix == 'list')
            {
                $html = $this->renderView('rapport/printlisting.html.twig', [
                    'titles' => 'RECENSEMENTS DES ETUDIANTS',
                        'annee' => $annee,
                        'classe' => $classe,
                        'inscription' => $inscription,
                        'base_url' => $base_url_image,
                        'siteiua' => $siteiua,
                ]);
            } elseif ($choix == 'ok') {

                $html = $this->renderView('rapport/printrecensetud.html.twig', [
                    'titles' => 'Liste Nominative des Etudiants ',
                    'annee' => $annee,
                        'classe' => $classe,
                        'inscription' => $inscription,
                        'base_url' => $base_url_image,
                        'siteiua' => $siteiua,
                ]);
            }
            
            

            

            $dompdf->loadhtml($html);
            $dompdf->setPaper('A4', 'landscape');
            $dompdf->render();

            $dompdf->stream("Recensement des Etudiants", [
                'Attachment' => false
            ]);
            exit;
        }
        return $this->render('rapport/recensementetud.html.twig', [
            'titles' => '',
            'form' => $form
        ]);
    }
    #[Route('/recensementnieau', name: 'app_rapport_recensementnieau')]
    public function recensementnieau(Request $request, InscriptionRepository $inscriptionRepository): Response
    {
        $ids = $this->getUser()->getSiteiua()->getId();
        $form = $this->createForm(ListcontactniveauType::class,null,['ids' => $ids]);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $objannee = $form->get('anneescolaire')->getData();
            $objniveau = $form->get('niveau')->getData();
            $idannee = $objannee->getId();
            $idniveau = $objniveau->getId();
            $annee = $objannee->getLibelleannee();
            $niveau = $objniveau->getLibelleniveau();
            $inscription = $inscriptionRepository->findByrecensementniveau($idniveau,$idannee,$ids);
            $siteiua = $this->getUser()->getSiteiua();
            $base_url_image = $this->PDFService->getlogo();

            $pdfOptions = new Options();
            $pdfOptions->set('defaultFont', 'Georgia');
            $dompdf = new Dompdf($pdfOptions);

            $html = $this->renderView('rapport/printrecensementnieau.html.twig', [
                'titles' => 'Recensement par Niveau',
                'annee' => $annee,
                    'niveau' => $niveau,
                    'inscription' => $inscription,
                    'base_url' => $base_url_image,
                    'siteiua' => $siteiua,
            ]);

            $dompdf->loadhtml($html);
            $dompdf->setPaper('A4', 'landscape');
            $dompdf->render();

            $dompdf->stream("Recensement par niveau", [
                'Attachment' => false
            ]);
            exit;
        }
        return $this->render('rapport/recensementnieau.html.twig', [
            'titles' => '',
            'form' => $form
        ]);
    }
    #[Route('/effectiftotal', name: 'app_rapport_effectiftotal')]
    public function rapporttotal(Request $request, InscriptionRepository $inscriptionRepository): Response
    {
        $form = $this->createForm(EtatsoldeetudiantType::class);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $objannee = $form->get('anneescolaire')->getData();
            $idannee = $objannee->getId();
            $annee = $objannee->getLibelleannee();
            $ids = $this->getUser()->getSiteiua()->getId();
            $total = 0;
            $sexeM = 0;
            $sexeF = 0;
            $inscription = $inscriptionRepository->findbyeffectiftotal($idannee,$ids);
            foreach ($inscription as $inscriptions) {
                if ($inscriptions['sexe'] == 'M') {
                    $sexeM += $inscriptions['effectif'];
                } elseif ($inscriptions['sexe'] == 'F') {
                    $sexeF += $inscriptions['effectif'];
                }
                $total += $inscriptions['effectif'];
            }
            $siteiua = $this->getUser()->getSiteiua();
            $base_url_image = $this->PDFService->getlogo();
            $pdfOptions = new Options();
            $pdfOptions->set('defaultFont', 'Georgia');
            $dompdf = new Dompdf($pdfOptions);

            $html = $this->renderView('rapport/printeffectiftotal.html.twig', [
                'titles' => 'Recensement par Niveau',
                'annee' => $annee,
                'sexeM' => $sexeM,
                'sexeF' => $sexeF,
                'total' => $total,
                'base_url' => $base_url_image,
                'siteiua' => $siteiua,
            ]);

            $dompdf->loadhtml($html);
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();

            $dompdf->stream("Effectif Total", [
                'Attachment' => false
            ]);
            exit;
        }
        return $this->render('rapport/effectiftotal.html.twig', [
            'titles' => '',
            'form' => $form
        ]);
    }
    #[Route('/statiseffectif', name: 'app_rapport_statiseffectif')]
    public function statiseffectif(Request $request, InscriptionRepository $inscriptionRepository): Response
    {
        
        $form = $this->createForm(EtatsoldeetudiantType::class);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $objannee = $form->get('anneescolaire')->getData();
            $objclasse = $form->get('classe')->getData();
            $idannee = $objannee->getId();
            $annee = $objannee->getLibelleannee();
            $classe = $objclasse->getCodegrclass();
            $ids = $this->getUser()->getSiteiua()->getId();
            $inscription = $inscriptionRepository->findbyeffectiftotal($classe,$idannee,$ids);
            $siteiua = $this->getUser()->getSiteiua();
            $base_url_image = $this->PDFService->getlogo();

            $pdfOptions = new Options();
            $pdfOptions->set('defaultFont', 'Georgia');
            $dompdf = new Dompdf($pdfOptions);

            $html = $this->renderView('rapport/printstatiseffectif.html.twig', [
                'titles' => 'Liste Nominative des Etudiants ',
                'annee' => $annee,
                    'classe' => $classe,
                    'inscription' => $inscription,
                    'base_url' => $base_url_image,
                    'siteiua' => $siteiua,
            ]);

            $dompdf->loadhtml($html);
            $dompdf->setPaper('A4', 'landscape');
            $dompdf->render();

            $dompdf->stream("Liste Nominative des étudiants", [
                'Attachment' => false
            ]);
            exit;
        }
        return $this->render('rapport/statiseffectif.html.twig', [
            'titles' => '',
            'form' => $form
        ]);
    }

}
