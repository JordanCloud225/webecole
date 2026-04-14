<?php

namespace App\Controller;

use App\Entity\Mois;
use App\Form\MoisType;
use App\Repository\MoisRepository;
use App\Traits\ClientIp;
use DateTime;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/mois')]
class MoisController extends AbstractController {

    //use ClientIp;

    #[Route('/', name: 'app_mois_index', methods: ['GET'])]
    public function index(MoisRepository $moisRepository): Response {
    
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');
        $mois = $moisRepository->findBy(["deletedAt" => NULL]);
        return $this->render('mois/index.html.twig', [
                    'mois' => $mois,
            'titles'=>'GESTION MOIS',
        ]);
    }

    #[Route('/new', name: 'app_mois_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response {
        $mois = new Mois();
        $form = $this->createForm(MoisType::class, $mois);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $user = $this->getUser();
         
            $mois->setCreatedBy($this->getUser()->getId());
            //$mois->setCreatedFromIp($this->GetIp());

            $mois->setCreatedAt(new DateTime("now"));
            $entityManager->persist($mois);
            $entityManager->flush();

            $nextAction = $form->get('saveAndAdd')->isClicked() ? 'app_mois_new' : 'app_mois_index';
            if ($nextAction) {
                $this->addFlash('message', 'Enregistrement avec succès.');
            }
            return $this->redirectToRoute($nextAction);
        }
        $response = new Response(null, $form->isSubmitted() ? 422 : 200);

        return $this->render('mois/new.html.twig', [
        'mois' => $mois,
        'form' => $form,
            'titles'=>'GESTION MOIS',
        'response' => $response,
        ], $response);
    }

//    #[Route('/{id}', name: 'app_mois_show', methods: ['GET'])]
//    public function show(Mois $mois): Response {
//        return $this->render('mois/show.html.twig', [
//                    'mois' => $mois,
//        ]);
//    }

    #[Route('/{id}/edit', name: 'app_mois_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Mois $mois, EntityManagerInterface $entityManager): Response {
        $form = $this->createForm(MoisType::class, $mois);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $user = $this->getUser();
            $mois->setUpdatedBy($this->getUser()->getId());
           // $mois->setUpdatedFromIp($this->GetIp());

            $mois->setUpdatedAt(new DateTime("now"));
            $this->addFlash('message', 'Modification avec succès');
            $entityManager->flush();

            return $this->redirectToRoute('app_mois_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('mois/edit.html.twig', [
                    'mois' => $mois,
                    'form' => $form,
            'titles'=>'GESTION MOIS',
        ]);
    }

    #[Route('/{id}', name: 'app_mois_delete', methods: ['POST'])]
    public function delete(Request $request, Mois $mois, EntityManagerInterface $entityManager): Response {
        if ($this->isCsrfTokenValid('delete' . $mois->getId(), $request->getPayload()->get('_token'))) {
            $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');
           // $mois->setDeletedFromIp($this->GetIp());
            $mois->setDeletedAt(new DateTime("now"));
            $user = $this->getUser();
            $mois->setDeletedBy($this->getUser()->getId());
            $this->addFlash('message', 'Supression avec succès');
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_mois_index', [], Response::HTTP_SEE_OTHER);
    }
}
