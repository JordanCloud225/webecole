<?php

namespace App\Controller;

use App\Form\ListebadgeType;
use App\Repository\InscriptionRepository;
use Dompdf\Dompdf;
use Dompdf\Options;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ListebadgeController extends AbstractController
{
    #[Route('/listebadge', name: 'app_listebadge')]
    public function index(Request $request, InscriptionRepository $inscriptionRepository): Response
    {
        $ids = $this->getUser()->getSiteiua()->getId();
        $form = $this->createForm(ListebadgeType::class, null,['ids' => $ids]);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $objannee = $form->get('anneescolaire')->getData();
            $objfiliere = $form->get('filiere')->getData();
            $datdeb = $form->get('datdeb')->getData();
            $datfin = $form->get('datfin')->getData();
            $idannee = $objannee->getId();
            $idfiliere = $objfiliere->getId();
            $annee = $objannee->getLibelleannee();
            $filiere = $objfiliere->getLibellefiliere();
            $inscription = $inscriptionRepository->findbylistbadge($idfiliere,$idannee,$datdeb,$datfin,$ids);
                $pdfOptions = new Options();
                $pdfOptions->set('defaultFont', 'Georgia');
                $dompdf = new Dompdf($pdfOptions);

                $html = $this->renderView('listebadge/print.html.twig', [
                    'titles' => 'LISTE DES ETUDIANTS',
                    'annee' => $annee,
                    'filiere' => $filiere,
                    'datdeb' => $datdeb,
                    'datfin' => $datfin,
                    'inscription' => $inscription,
                ]);
                $dompdf->loadhtml($html);
                $dompdf->setPaper('A4', 'landscape');
                $dompdf->render();

                $dompdf->stream("Liste des Badge", [
                    'Attachment' => false
                ]);
                exit; 
        }
        return $this->render('listebadge/index.html.twig', [
            'titles' => '',
            'form' => $form->createView(),
        ]);
    }
}
