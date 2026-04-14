<?php

namespace App\Controller;

use App\Entity\Tarifcar;
use App\Form\TarifcarType;
use App\Repository\TarifcarRepository;
use App\Traits\ClientIp;
use DateTime;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/tarifcar')]
class TarifcarController extends AbstractController {

    //use ClientIp;

    #[Route('/', name: 'app_tarifcar_index', methods: ['GET'])]
    public function index(TarifcarRepository $tarifcarRepository): Response {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');
        $tarifcar = $tarifcarRepository->findBy(["deletedAt" => NULL, 'siteiua' => 1]);
        return $this->render('tarifcar/index.html.twig', [
                    'tarifcars' => $tarifcar,
            'titles'=>'GESTION DES CARS',
        ]);
    }

    #[Route('/new', name: 'app_tarifcar_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response {
        $tarifcar = new Tarifcar();
        $form = $this->createForm(TarifcarType::class, $tarifcar);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $user = $this->getUser();
            $ids = $user->getSiteiua()->getId();
         
            $tarifcar->setCreatedBy($this->getUser()->getId());
            //$tarifcar->setCreatedFromIp($this->GetIp());

            $tarifcar->setSiteiua($ids);
            $tarifcar->setCreatedAt(new DateTime("now"));
            $entityManager->persist($tarifcar);
            $entityManager->flush();

            $nextAction = $form->get('saveAndAdd')->isClicked() ? 'app_tarifcar_new' : 'app_tarifcar_index';
            if ($nextAction) {
                $this->addFlash('message', 'Enregistrement avec succès.');
            }
            return $this->redirectToRoute($nextAction);
        }
        $response = new Response(null, $form->isSubmitted() ? 422 : 200);

        return $this->render('tarifcar/new.html.twig', [
        'tarifcar' => $tarifcar,
        'form' => $form,
            'titles'=>'GESTION DES CARS',
        'response' => $response,
        ], $response);
       
    }

//    #[Route('/{id}', name: 'app_tarifcar_show', methods: ['GET'])]
//    public function show(Tarifcar $tarifcar): Response {
//        return $this->render('tarifcar/show.html.twig', [
//                    'tarifcar' => $tarifcar,
//        ]);
//    }

    #[Route('/{id}/edit', name: 'app_tarifcar_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Tarifcar $tarifcar, EntityManagerInterface $entityManager): Response {
        $form = $this->createForm(TarifcarType::class, $tarifcar);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $user = $this->getUser();
            $tarifcar->setUpdatedBy($this->getUser()->getId());
           // $tarifcar->setUpdatedFromIp($this->GetIp());

            $tarifcar->setUpdatedAt(new DateTime("now"));
            $this->addFlash('message', 'Modification avec succès');
            $entityManager->flush();

            return $this->redirectToRoute('app_tarifcar_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('tarifcar/edit.html.twig', [
                    'tarifcar' => $tarifcar,
                    'form' => $form,
            'titles'=>'GESTION DES CARS',
        ]);
    }

    #[Route('/{id}', name: 'app_tarifcar_delete', methods: ['POST'])]
    public function delete(Request $request, Tarifcar $tarifcar, EntityManagerInterface $entityManager): Response {
        if ($this->isCsrfTokenValid('delete' . $tarifcar->getId(), $request->getPayload()->get('_token'))) {
            $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');
           // $tarifcar->setDeletedFromIp($this->GetIp());
            $tarifcar->setDeletedAt(new DateTime("now"));
            $user = $this->getUser();
            $tarifcar->setDeletedBy($this->getUser()->getId());
            $this->addFlash('message', 'Supression avec succès');
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_tarifcar_index', [], Response::HTTP_SEE_OTHER);
    }
}
