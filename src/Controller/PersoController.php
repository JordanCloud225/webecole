<?php

namespace App\Controller;

use App\Entity\Perso;
use App\Form\PersoType;
use App\Repository\PersoRepository;
use DateTime;
use Doctrine\ORM\EntityManagerInterface;
use Dompdf\Dompdf;
use Dompdf\Options;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class PersoController extends AbstractController
{
    #[Route('/perso', name: 'app_perso')]
    public function index(PersoRepository $persoRepository): Response
    {
        $persos = $persoRepository->findAll();

        return $this->render('perso/index.html.twig', [
            'titles' => 'Client',
            'persos' => $persos,
        ]);
    }

    #[Route('/perso/create', name: 'app_perso_create', methods: ['GET', 'POST'])]
    public function create(Request $request, EntityManagerInterface $entityManager): Response
    {
        $perso = new Perso();
        $form = $this->createForm(PersoType::class, $perso);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $ids = $this->getUser()->getSiteiua()->getId();
            $perso->setCreatedBy($this->getUser()->getId());
            $perso->setCreatedAt(new DateTime("now"));
             $perso->setsiteiua($ids);
            $entityManager->persist($perso);
            $entityManager->flush();

            $this->addFlash('success', 'Personne créée avec succès.');

            return $this->redirectToRoute('app_perso');
        }

        return $this->render('perso/create.html.twig', [
            'titles' => 'New perso',
            'form' => $form->createView(),
        ]);
    }

    #[Route('/perso/{id}/edit', name: 'app_perso_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Perso $perso, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(PersoType::class, $perso);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $perso->setUpdatedAt(new \DateTime("now"));
            $perso->setUpdatedBy($this->getUser()->getId());
            $entityManager->flush();

            $this->addFlash('success', 'Personne mise à jour avec succès.');

            return $this->redirectToRoute('app_perso');
        }

        return $this->render('perso/edit.html.twig', [
            'form' => $form->createView(),
            'perso' => $perso,
        ]);
    }

    #[Route('/perso/{id}/delete', name: 'app_perso_delete', methods: ['POST'])]
    public function delete(Request $request, PersoRepository $perso, EntityManagerInterface $entityManager): Response
    {
        $id = $request->get('id-delete');
        $persosup = $perso->find($id);
        $persosup->setDeletedAt(new \DateTime("now"));
        $perso->setDeletedBy($this->getUser()->getId());
        $entityManager->flush();

        $this->addFlash(
            'success',
            'Suppression effectuée avec succès'
        );
        return $this->redirectToRoute('app_perso');
    }

    #[Route('/perso/print_all', name: 'app_perso_print_all', methods: ['GET'])]
    public function printAll(PersoRepository $persoRepository): Response
    {
        // Récupérer toutes les personnes
        $persos = $persoRepository->findAll();
    
        // Configurer les options Dompdf
        $pdfOptions = new Options();
        $pdfOptions->set('defaultFont', 'Arial');
        $pdfOptions->set('isHtml5ParserEnabled', true);
        $pdfOptions->set('isRemoteEnabled', true);
    
        // Créer une instance de Dompdf avec les options
        $dompdf = new Dompdf($pdfOptions);
    
        // Générer le HTML à partir de la vue Twig
        $html = $this->renderView('perso/print_all.html.twig', [
            'persos' => $persos,
            'title' => 'Liste des Personnes',
        ]);
    
        // Charger le HTML dans Dompdf
        $dompdf->loadHtml($html);
    
        // Configurer le format de la page PDF
        $dompdf->setPaper('A4', 'landscape');
    
        // Rendre le PDF
        $dompdf->render();
    
        // Afficher le PDF dans le navigateur
        $dompdf->stream("personnes_liste.pdf", [
            "Attachment" => false // false pour afficher le PDF dans le navigateur
        ]);
    
        // Arrêter le script après l'affichage du PDF
        exit;
    }
    
}
