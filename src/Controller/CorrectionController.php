<?php

namespace App\Controller;

use App\Form\CorrectionType;
use App\Repository\InscriptionRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class CorrectionController extends AbstractController
{
    #[Route('/correction', name: 'app_correction')]
    public function index(Request $request, InscriptionRepository $inscriptionRepository): Response
    {
        $form = $this->createForm(CorrectionType::class);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $choix = $form->getData()['filtre'];
            $data = $form->getData();
            dd($data);

            switch ($choix) {
                case 'classe':
                    $objannee = $data['anneescolaireIncor'];
                    $idannee = $objannee->getId();
                    $objclassecor = $data['classeCor'];
                    $classepast = $objclassecor->getCodegrclass();
                    $objclasseincor = $data['classeIncor'];
                    $classenext = $objclasseincor->getCodegrclass();

                    $inscription = $inscriptionRepository->findBy(['anneescolaires' => $idannee, 'codclass' => $classeast]);
                    break;
                case 'classeind':
                    # code...
                    break;
                case 'matricule':
                    # code...
                    break;
                case 'annee':
                    # code...
                    break;
                default:
                    # code...
                    break;
            }
            $objannee = $data['anneescolaire'];
            $niveau = $data['matricule'];
            $classe = $data['classe'];

            // Process the data as needed
        }
        return $this->render('correction/index.html.twig', [
            'titles' => 'Correction des classes',
            'form' => $form->createView(),
        ]);
    }
}
