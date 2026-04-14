<?php

namespace App\Controller;

use App\Entity\Opdivers;
use App\Form\OpdiversType;
use App\Repository\OpdiversRepository;
use DateTime;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;    
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/opdivers')]
class OpdiversController extends AbstractController
{
    #[Route('/opdivers', name: 'app_opdivers')]
    public function index(OpdiversRepository $opdiversRepository): Response
    {
        $ids = $this->getUser()->getSiteiua()->getId();
        $opdivers = $opdiversRepository->findBy(['deletedAt' => NULL, 'siteiua' => $ids]);
        return $this->render('opdivers/index.html.twig', [
            'titles' => 'Opdivers',
            'opdivers' => $opdivers,
        ]);
    }
    #[Route('/create', name: 'app_opdivers_create')]
    public function create(Request $request, EntityManagerInterface $entityManager): Response
    {
        $opdivers = new Opdivers();
        $form = $this->createForm(OpdiversType::class, $opdivers);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $ids = $this->getUser()->getSiteiua()->getId();
            $libelle = strtoupper($form('libelleop')->getData());
            $opdivers->setSiteiua($ids);
            $opdivers->setLibelleop($libelle);
            $opdivers->setCreatedAt(new DateTime("now"));
            $entityManager->persist($opdivers);
            $entityManager->flush();
        }
        return $this->render('opdivers/create.html.twig', [
            'opdivers' => $opdivers,
            'titles' => 'Nouvelle fiche de paiements',
            'form' =>  $form,

        ]);
    }
    
    
}
