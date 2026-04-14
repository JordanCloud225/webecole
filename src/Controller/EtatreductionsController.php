<?php

namespace App\Controller;

use App\Form\EtatreductionsType;
use App\Repository\InscriptionRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Dompdf\Dompdf;
use Dompdf\Options;

class EtatreductionsController extends AbstractController
{
    #[Route('/etatreductions', name: 'app_etatreductions')]
    public function index(Request $request, InscriptionRepository $inscriptionRepository): Response
    {
        $form = $this->createForm(EtatreductionsType::class);
        $form->handleRequest($request);        
        $anneescolaire = null;        
        $reductions = [];
        $totalReductions = 0;
        
        if ($form->isSubmitted() && $form->isValid()) {  
            $anneescolaire = $form->get('anneescolaire')->getData();  
            $idanneescolaire = $anneescolaire->getId();  
            $ids = $this->getUser()->getSiteiua()->getId();
            // Récupère les réductions  
            $reductions = $inscriptionRepository->findEleveAvecReducParAnneescolaire($idanneescolaire,$ids);  
            // Calcule le total des réductions  
            foreach ($reductions as $reduction) {  
                $totalReductions += $reduction->getMtreduction(); 
            }
            return $this->generatePdf($anneescolaire, $reductions, $totalReductions);
        }
           
        return $this->render('etatreductions/index.html.twig', [
            'titles' => 'Etat reductions',
            'form' => $form->createView(),
            'reductions' => $reductions,
            'totalReductions' => $totalReductions,
            'anneescolaire' => $anneescolaire,  
        ]);
    }
       
   
    private function generatePdf($anneescolaire, $reductions, $totalReductions): Response
    {
        
        $pdfOptions = new Options();
        $pdfOptions->set('defaultFont', 'Arial');

       
        $dompdf = new Dompdf($pdfOptions);

        // Génère le contenu du PDF à partir d'un template Twig
        $html = $this->renderView('etatreductions/print.html.twig', [
            'anneescolaire' => $anneescolaire,  
            'reductions' => $reductions,
            'totalReductions' => $totalReductions,
        ]);

        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
       
        $dompdf->stream("etat_reduction_{$anneescolaire->getLibelleannee()}.pdf", [
            "Attachment" => false
        ]);
        exit;

        return new Response($dompdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="etat_reductions.pdf"',
        ]);
    }
}
