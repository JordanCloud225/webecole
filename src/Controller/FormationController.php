<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use App\Form\RecettesdiversType;

class FormationController extends AbstractController
{
    #[Route('/formation', name: 'app_formation')]
    public function index(): Response
    {
        return $this->render('formation/index.html.twig', [
            'titles' => 'formation',
        ]);
    }

    // #[Route('/recettes-divers', name: 'app_recettes_divers')]
    // public function recettesDivers(Request $request): Response
    // {
    //     // Création du formulaire `Recettesdivers`
    //     $form = $this->createForm(RecettesdiversType::class);

    //     // Gestion de la soumission du formulaire
    //     $form->handleRequest($request);

    //     if ($form->isSubmitted() && $form->isValid()) {
    //         // Récupérer les dates de début et de fin
    //         $dateDebut = $form->get('datedebut')->getData();
    //         $dateFin = $form->get('datefin')->getData();

    //         // Redirection vers la route d'impression avec les dates en paramètres
    //         return $this->redirectToRoute('app_recettes_divers_print', [
    //             'dateDebut' => $dateDebut ? $dateDebut->format('Y-m-d') : null,
    //             'dateFin' => $dateFin ? $dateFin->format('Y-m-d') : null,
    //         ]);
    //     }

    //     // Affichage du formulaire
    //     return $this->render('recettes_divers/select_periode.html.twig', [
    //         'form' => $form->createView(),
    //     ]);
    // }

    // #[Route('/recettes-divers/print/{dateDebut}/{dateFin}', name: 'app_recettes_divers_print')]
    // public function printRecettesDivers(?string $dateDebut, ?string $dateFin): Response
    // {
    //     // Ici, tu devras récupérer les données filtrées selon la période sélectionnée.
    //     // Par exemple, en fonction de `dateDebut` et `dateFin`, tu peux interroger ta base de données.
        
    //     // Exemple de données statiques pour l'exemple
    //     $recettes = [];

    //     // Calcul du total
    //     $total = array_reduce($recettes, function ($carry, $item) {
    //         return $carry + $item['montant_verse'];
    //     }, 0);

    //     // Affichage du PDF ou page print avec les données
    //     return $this->render('recettes_divers/print.html.twig', [
    //         'dateDebut' => $dateDebut,
    //         'dateFin' => $dateFin,
    //         'recettes' => $recettes,
    //         'total' => $total,
    //     ]);
    // }
}
