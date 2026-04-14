<?php

namespace App\Controller;

use App\Entity\Libelleformation;
use App\Form\LibelleformationType;
use App\Repository\LibelleformationRepository;
use App\Traits\ClientIp;
use DateTime;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/libelleformation')]
class LibelleformationController extends AbstractController {

    //use ClientIp;

    #[Route('/', name: 'app_libelleformation_index', methods: ['GET'])]
    public function index(LibelleformationRepository $libelleformationRepository): Response {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');
        $libelleformation = $libelleformationRepository->findBy(["deletedAt" => NULL, 'siteiua' => 1]);
        return $this->render('libelleformation/index.html.twig', [
                    'libelleformations' => $libelleformation,
            'titles'=>'GESTION DES FORMATIONS',
        ]);
    }

    #[Route('/new', name: 'app_libelleformation_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response {
        $libelleformation = new Libelleformation();
        $form = $this->createForm(LibelleformationType::class, $libelleformation);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $user = $this->getUser();
            $ids = $user->getSiteiua()->getId();
         
            $libelleformation->setCreatedBy($this->getUser()->getId());
            //$libelleformation->setCreatedFromIp($this->GetIp());

            $libelleformation->setSiteiua($ids);
            $libelleformation->setCreatedAt(new DateTime("now"));
            $entityManager->persist($libelleformation);
            $entityManager->flush();

            $nextAction = $form->get('saveAndAdd')->isClicked() ? 'app_libelleformation_new' : 'app_libelleformation_index';
            if ($nextAction) {
                $this->addFlash('message', 'Enregistrement avec succès.');
            }
            return $this->redirectToRoute($nextAction);
        }
        $response = new Response(null, $form->isSubmitted() ? 422 : 200);

        return $this->render('libelleformation/new.html.twig', [
        'libelleformation' => $libelleformation,
        'form' => $form,
            'titles'=>'GESTION DES FORMATIONS',
        'response' => $response,
        ], $response);
       
    }

//    #[Route('/{id}', name: 'app_libelleformation_show', methods: ['GET'])]
//    public function show(Libelleformation $libelleformation): Response {
//        return $this->render('libelleformation/show.html.twig', [
//                    'libelleformation' => $libelleformation,
//        ]);
//    }

    #[Route('/{id}/edit', name: 'app_libelleformation_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Libelleformation $libelleformation, EntityManagerInterface $entityManager): Response {
        $form = $this->createForm(LibelleformationType::class, $libelleformation);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $user = $this->getUser();
            $libelleformation->setUpdatedBy($this->getUser()->getId());
           // $libelleformation->setUpdatedFromIp($this->GetIp());

            $libelleformation->setUpdatedAt(new DateTime("now"));
            $this->addFlash('message', 'Modification avec succès');
            $entityManager->flush();

            return $this->redirectToRoute('app_libelleformation_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('libelleformation/edit.html.twig', [
                    'libelleformation' => $libelleformation,
                    'form' => $form,
            'titles'=>'GESTION DES FORMATIONS',
        ]);
    }

    #[Route('/{id}', name: 'app_libelleformation_delete', methods: ['POST'])]
    public function delete(Request $request, Libelleformation $libelleformation, EntityManagerInterface $entityManager): Response {
        if ($this->isCsrfTokenValid('delete' . $libelleformation->getId(), $request->getPayload()->get('_token'))) {
            $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');
           // $libelleformation->setDeletedFromIp($this->GetIp());
            $libelleformation->setDeletedAt(new DateTime("now"));
            $user = $this->getUser();
            $libelleformation->setDeletedBy($this->getUser()->getId());
            $this->addFlash('message', 'Supression avec succès');
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_libelleformation_index', [], Response::HTTP_SEE_OTHER);
    }
}
