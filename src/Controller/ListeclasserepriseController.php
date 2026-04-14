<?php

namespace App\Controller;

use App\Form\ListeclasserepriseType;
use App\Repository\InscriptionRepository;
use App\Service\PDFService;
use Dompdf\Dompdf;
use Dompdf\Options;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/listeclasse')]
class ListeclasserepriseController extends AbstractController
{
    private $PDFService;

    public function __construct(PDFService $PDFService)
    {
        $this->PDFService = $PDFService;
    }
    #[Route('/', name: 'app_listeclasse')]
    public function index(): Response
    {
        return $this->render('listeclassereprise/index.html.twig', [
            'titles' => '',
        ]);
    }
    #[Route('/listeclassereprise', name: 'app_listeclassereprise')]
    public function listeclassereprise(Request $request, InscriptionRepository $inscriptionRepository): Response
    {
        $ids = $this->getUser()->getSiteiua()->getId();
        $form = $this->createForm(ListeclasserepriseType::class,null,['ids' => $ids]);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $choix = $request->request->all()['listeclassereprise']['choix'];
            $classe = '';
            $niveau = '';
            switch ($choix) {
                case 'classe':
                    $objannee = $form->get('anneescolaire')->getData();
                    $objclasse = $form->get('classe')->getData();
                    $idannee = $objannee->getId();
                    $annee = $objannee->getLibelleannee();
                    $classe = $objclasse->getCodegrclass();
                    $inscriptions = $inscriptionRepository->findbyclassereprise($idannee, $classe, $ids);
                    break;
                case 'niveau':
                    $objannee = $form->get('anneescolaire')->getData();
                    $objniveau = $form->get('niveau')->getData();
                    $idannee = $objannee->getId();
                    $idniveau = $objniveau->getId();
                    $annee = $objannee->getLibelleannee();
                    $niveau = $objniveau->getLibelleniveau();
                    $inscriptions = $inscriptionRepository->findbyniveaureprise($idannee, $idniveau, $ids);
                    break; 
                    case 'annee':
                        $objannee = $form->get('anneescolaire')->getData();
                        $idannee = $objannee->getId();
                        $annee = $objannee->getLibelleannee();
                        $inscriptions = $inscriptionRepository->findbyanneereprise($idannee, $ids);
                        break;                
                default:
                    # code...
                    break;
            }
            $siteiua = $this->getUser()->getSiteiua();
            $base_url_image = $this->PDFService->getlogo();
            $pdfOptions = new Options();
            $pdfOptions->set('defaultFont', 'Arial');
            $dompdf = new Dompdf($pdfOptions);

            // Préparer le HTML pour le PDF
            $html = $this->renderView('listeclassereprise/printclassereprise.html.twig', [
                'titles' => 'LISTE DE CLASSE REPRISE',
                'choix' => $choix,
                'annee' => $annee,
                'classe' => $classe,
                'niveau' => $niveau,
                'inscription'=> $inscriptions,
                'base_url' => $base_url_image,
                'siteiua' => $siteiua,
            ]);

            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();

            $dompdf->stream("Liste de classe reprise.pdf", [
                "Attachment" => false
            ]);
            exit;
        }
        
        return $this->render('listeclassereprise/listeclassereprise.html.twig', [
            'titles' => '',
            'form' => $form->createView(),
        ]);
    }
    
}
