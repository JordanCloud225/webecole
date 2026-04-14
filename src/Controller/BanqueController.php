<?php

namespace App\Controller;

use App\Entity\Banque;
use App\Form\BanqueType;
use App\Repository\BanqueRepository;
use App\Traits\ClientIp;
use DateTime;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/banque')]
class BanqueController extends AbstractController {

    //use ClientIp;

    #[Route('/', name: 'app_banque_index', methods: ['GET'])]
    public function index(BanqueRepository $banqueRepository): Response {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');
        $banque = $banqueRepository->findBy(["deletedAt" => NULL, 'siteiua' => 1]);
        return $this->render('banque/index.html.twig', [
            'banques' => $banque,
            'titles'=>'GESTION BANQUE',
        ]);
    }

    #[Route('/new', name: 'app_banque_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response {
        $banque = new Banque();
        $form = $this->createForm(BanqueType::class, $banque);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $user = $this->getUser();
            $ids = $user->getSiteiua()->getId();
         
            $banque->setCreatedBy($this->getUser()->getId());
            //$banque->setCreatedFromIp($this->GetIp());

            $banque->setSiteiua($ids);
            $banque->setCreatedAt(new DateTime("now"));
            $entityManager->persist($banque);
            $entityManager->flush();

            $nextAction = $form->get('saveAndAdd')->isClicked() ? 'app_banque_new' : 'app_banque_index';
            if ($nextAction) {
                $this->addFlash('success', 'Enregistrement avec succès.');
            }
            return $this->redirectToRoute($nextAction);
        }
        $response = new Response(null, $form->isSubmitted() ? 422 : 200);

        return $this->render('banque/new.html.twig', [
        'banque' => $banque,
        'form' => $form,
        'titles'=>'GESTION BANQUE',
        'response' => $response,
        ], $response);
       
    }

//    #[Route('/{id}', name: 'app_banque_show', methods: ['GET'])]
//    public function show(Banque $banque): Response {
//        return $this->render('banque/show.html.twig', [
//                    'banque' => $banque,
//        ]);
//    }

    #[Route('/{id}/edit', name: 'app_banque_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Banque $banque, EntityManagerInterface $entityManager): Response {
        $form = $this->createForm(BanqueType::class, $banque);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $user = $this->getUser();
            $banque->setUpdatedBy($this->getUser()->getId());
           // $banque->setUpdatedFromIp($this->GetIp());

            $banque->setUpdatedAt(new DateTime("now"));
            $this->addFlash('success', 'Modification avec succès');
            $entityManager->flush();

            return $this->redirectToRoute('app_banque_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('banque/edit.html.twig', [
                    'banque' => $banque,
                    'form' => $form,
                    'titles'=>'GESTION BANQUE',
        ]);
    }

    #[Route('/{id}', name: 'app_banque_delete', methods: ['POST'])]
    public function delete(Request $request, Banque $banque, EntityManagerInterface $entityManager): Response {
        if ($this->isCsrfTokenValid('delete' . $banque->getId(), $request->getPayload()->get('_token'))) {
            $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');
           // $banque->setDeletedFromIp($this->GetIp());
            $banque->setDeletedAt(new DateTime("now"));
            $user = $this->getUser();
            $banque->setDeletedBy($this->getUser()->getId());
            $this->addFlash('success', 'Supression avec succès');
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_banque_index', [], Response::HTTP_SEE_OTHER);
    }
}
