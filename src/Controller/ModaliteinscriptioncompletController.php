<?php

namespace App\Controller;

use App\Entity\Modaliteinscriptioncomplet;
use App\Form\ModaliteinscriptioncompletType;
use App\Repository\ModaliteinscriptioncompletRepository;
use App\Traits\ClientIp;
use DateTime;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/modaliteinscriptioncomplet')]
class ModaliteinscriptioncompletController extends AbstractController {

    //use ClientIp;

    #[Route('/', name: 'app_modaliteinscriptioncomplet_index', methods: ['GET'])]
    public function index(ModaliteinscriptioncompletRepository $modaliteinscriptioncompletRepository): Response {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');
        $modaliteinscriptioncomplet = $modaliteinscriptioncompletRepository->findBy(["deletedAt" => NULL, 'siteiua' => 1]);
        return $this->render('modaliteinscriptioncomplet/index.html.twig', [
                    'modaliteinscriptioncomplets' => $modaliteinscriptioncomplet,
            'titles'=>'GESTION DES MODALITES COMPLETES',
        ]);
    }

    #[Route('/new', name: 'app_modaliteinscriptioncomplet_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response {
        $modaliteinscriptioncomplet = new Modaliteinscriptioncomplet();
        $form = $this->createForm(ModaliteinscriptioncompletType::class, $modaliteinscriptioncomplet);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $user = $this->getUser();
            $ids = $user->getSiteiua()->getId();
         
            $modaliteinscriptioncomplet->setCreatedBy($this->getUser()->getId());
            //$modaliteinscriptioncomplet->setCreatedFromIp($this->GetIp());

            $modaliteinscriptioncomplet->setSiteiua($ids);
            $modaliteinscriptioncomplet->setCreatedAt(new DateTime("now"));
            $entityManager->persist($modaliteinscriptioncomplet);
            $entityManager->flush();

            $nextAction = $form->get('saveAndAdd')->isClicked() ? 'app_modaliteinscriptioncomplet_new' : 'app_modaliteinscriptioncomplet_index';
            if ($nextAction) {
                $this->addFlash('message', 'Enregistrement avec succès.');
            }
            return $this->redirectToRoute($nextAction);
        }
        $response = new Response(null, $form->isSubmitted() ? 422 : 200);

        return $this->render('modaliteinscriptioncomplet/new.html.twig', [
        'modaliteinscriptioncomplet' => $modaliteinscriptioncomplet,
        'form' => $form,
            'titles'=>'GESTION DES MODALITES COMPLETES',
        'response' => $response,
        ], $response);
       
    }

//    #[Route('/{id}', name: 'app_modaliteinscriptioncomplet_show', methods: ['GET'])]
//    public function show(Modaliteinscriptioncomplet $modaliteinscriptioncomplet): Response {
//        return $this->render('modaliteinscriptioncomplet/show.html.twig', [
//                    'modaliteinscriptioncomplet' => $modaliteinscriptioncomplet,
//        ]);
//    }

    #[Route('/{id}/edit', name: 'app_modaliteinscriptioncomplet_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Modaliteinscriptioncomplet $modaliteinscriptioncomplet, EntityManagerInterface $entityManager): Response {
        $form = $this->createForm(ModaliteinscriptioncompletType::class, $modaliteinscriptioncomplet);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $user = $this->getUser();
            $modaliteinscriptioncomplet->setUpdatedBy($this->getUser()->getId());
           // $modaliteinscriptioncomplet->setUpdatedFromIp($this->GetIp());

            $modaliteinscriptioncomplet->setUpdatedAt(new DateTime("now"));
            $this->addFlash('message', 'Modification avec succès');
            $entityManager->flush();

            return $this->redirectToRoute('app_modaliteinscriptioncomplet_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('modaliteinscriptioncomplet/edit.html.twig', [
                    'modaliteinscriptioncomplet' => $modaliteinscriptioncomplet,
                    'form' => $form,
            'titles'=>'GESTION DES MODALITES COMPLETES',
        ]);
    }

    #[Route('/{id}', name: 'app_modaliteinscriptioncomplet_delete', methods: ['POST'])]
    public function delete(Request $request, Modaliteinscriptioncomplet $modaliteinscriptioncomplet, EntityManagerInterface $entityManager): Response {
        if ($this->isCsrfTokenValid('delete' . $modaliteinscriptioncomplet->getId(), $request->getPayload()->get('_token'))) {
            $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');
           // $modaliteinscriptioncomplet->setDeletedFromIp($this->GetIp());
            $modaliteinscriptioncomplet->setDeletedAt(new DateTime("now"));
            $user = $this->getUser();
            $modaliteinscriptioncomplet->setDeletedBy($this->getUser()->getId());
            $this->addFlash('message', 'Supression avec succès');
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_modaliteinscriptioncomplet_index', [], Response::HTTP_SEE_OTHER);
    }
}
