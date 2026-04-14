<?php

namespace App\Controller;

use App\Entity\Tarifformation;
use App\Form\TarifformationType;
use App\Repository\TarifformationRepository;
use App\Traits\ClientIp;
use DateTime;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/tarifformation')]
class TarifformationController extends AbstractController {

    //use ClientIp;

    #[Route('/', name: 'app_tarifformation_index', methods: ['GET'])]
    public function index(TarifformationRepository $tarifformationRepository): Response {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');
        $tarifformation = $tarifformationRepository->findBy(["deletedAt" => NULL, 'siteiua' => 1]);
        return $this->render('tarifformation/index.html.twig', [
                    'tarifformations' => $tarifformation,
            'titles'=>'GESTION TARIF FORMATION',
        ]);
    }

    #[Route('/new', name: 'app_tarifformation_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response {
        $tarifformation = new Tarifformation();
        $form = $this->createForm(TarifformationType::class, $tarifformation);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $user = $this->getUser();
            $ids = $user->getSiteiua()->getId();
         
            $tarifformation->setCreatedBy($this->getUser()->getId());
            //$tarifformation->setCreatedFromIp($this->GetIp());

            $tarifformation->setSiteiua($ids);
            $tarifformation->setCreatedAt(new DateTime("now"));
            $entityManager->persist($tarifformation);
            $entityManager->flush();

            $nextAction = $form->get('saveAndAdd')->isClicked() ? 'app_tarifformation_new' : 'app_tarifformation_index';
            if ($nextAction) {
                $this->addFlash('message', 'Enregistrement avec succès.');
            }
            return $this->redirectToRoute($nextAction);
        }
        $response = new Response(null, $form->isSubmitted() ? 422 : 200);

        return $this->render('tarifformation/new.html.twig', [
        'tarifformation' => $tarifformation,
        'form' => $form,
        'titles'=>'GESTION TARIF FORMATION',
        'response' => $response,
        ], $response);
       
    }

//    #[Route('/{id}', name: 'app_tarifformation_show', methods: ['GET'])]
//    public function show(Tarifformation $tarifformation): Response {
//        return $this->render('tarifformation/show.html.twig', [
//                    'tarifformation' => $tarifformation,
//        ]);
//    }

    #[Route('/{id}/edit', name: 'app_tarifformation_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Tarifformation $tarifformation, EntityManagerInterface $entityManager): Response {
        $form = $this->createForm(TarifformationType::class, $tarifformation);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $user = $this->getUser();
            $tarifformation->setUpdatedBy($this->getUser()->getId());
           // $tarifformation->setUpdatedFromIp($this->GetIp());

            $tarifformation->setUpdatedAt(new DateTime("now"));
            $this->addFlash('message', 'Modification avec succès');
            $entityManager->flush();

            return $this->redirectToRoute('app_tarifformation_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('tarifformation/edit.html.twig', [
                    'tarifformation' => $tarifformation,
                    'form' => $form,
            'titles'=>'GESTION TARIF FORMATION',
        ]);
    }

    #[Route('/{id}', name: 'app_tarifformation_delete', methods: ['POST'])]
    public function delete(Request $request, Tarifformation $tarifformation, EntityManagerInterface $entityManager): Response {
        if ($this->isCsrfTokenValid('delete' . $tarifformation->getId(), $request->getPayload()->get('_token'))) {
            $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');
           // $tarifformation->setDeletedFromIp($this->GetIp());
            $tarifformation->setDeletedAt(new DateTime("now"));
            $user = $this->getUser();
            $tarifformation->setDeletedBy($this->getUser()->getId());
            $this->addFlash('message', 'Supression avec succès');
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_tarifformation_index', [], Response::HTTP_SEE_OTHER);
    }
}
