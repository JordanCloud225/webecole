<?php

namespace App\Controller;

use App\Entity\Opdivercar;
use App\Form\OpdivercarType;
use App\Repository\OpdivercarRepository;
use DateTime;
use Doctrine\ORM\EntityManagerInterface;
use Dompdf\Dompdf;
use Dompdf\Options;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/opdivercar')]
class OpdivercarController extends AbstractController
{
    #[Route('/', name: 'app_opdivercar')]
    public function index(OpdivercarRepository $opdivercarRepository): Response
    {
        return $this->render('opdivercar/index.html.twig', [
            'titles' => 'Opdivercar ',
            'opdiverscar' => $opdivercarRepository->findAll(),

        ]);
    }
    #[Route('/create', name: 'app_opdivercar_create')]
    public function create(Request $request, EntityManagerInterface $entityManager): Response
    {
        $opdivercar = new Opdivercar();
        $opdivercar->setCreatedAt(new DateTime("now"));
        //$user = $this->getUser();
        //$nomuser = $user->getNom();
        $form = $this->createForm(OpdivercarType::class, $opdivercar);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $choix = $request->request->get('action');
            if ($choix == 'retour') {
                return $this->redirectToRoute('app_opdivercar', [], Response::HTTP_SEE_OTHER);
            }

            $anneescolaire = $form->get('codannscol')->getData();
            $etudiant = $form->get('matetud')->getData();
            $modalitesotra = $form->get('itineraire')->getData();
            $dates = $form->get('dates')->getData();
            $annee = $anneescolaire->getLibelleannee();
            $ids = $this->getUser()->getSiteiua()->getId();
            //concernant l'heure soit on prends l'heure actuel, soit on definit le champ date en tant que class datetimetype

            $opdivercar->setSiteiua($ids);
            $opdivercar->setMatetud($etudiant->getMatetud());
            $opdivercar->setCodannscol($anneescolaire->getLibelleannee());
            $opdivercar->setPrenoms($etudiant->getPrenometud());
            $opdivercar->setNom($etudiant->getNometud());
            $opdivercar->setNom($etudiant->getNometud());
            // $opdivercar->setLibelleop($modalitesotra->getCodemodalitesotra());
            $opdivercar->setOrdmois($dates->format('m'));
            $entityManager->persist($opdivercar);
            $entityManager->flush();
        }
        return $this->render('opdivercar/create.html.twig', [
            'titles' => 'Inscription car',
            'form' => $form
        ]);
    }
}
