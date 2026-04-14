<?php

namespace App\Controller;

use App\Entity\Libelletransport;
use App\Form\LibelletransportType;
use App\Repository\LibelletransportRepository;
use App\Traits\ClientIp;
use DateTime;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/libelletransport')]
class LibelletransportController extends AbstractController {

    //use ClientIp;

    #[Route('/', name: 'app_libelletransport_index', methods: ['GET'])]
    public function index(LibelletransportRepository $libelletransportRepository): Response {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');
        $libelletransport = $libelletransportRepository->findBy(["deletedAt" => NULL, 'siteiua' => 1]);
        return $this->render('libelletransport/index.html.twig', [
                    'libelletransports' => $libelletransport,
            'titles'=>'GESTION DES TRANSPORTS',
        ]);
    }

    #[Route('/new', name: 'app_libelletransport_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response {
        $libelletransport = new Libelletransport();
        $form = $this->createForm(LibelletransportType::class, $libelletransport);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $user = $this->getUser();
            $ids = $user->getSiteiua()->getId();
         
            $libelletransport->setCreatedBy($this->getUser()->getId());
            //$libelletransport->setCreatedFromIp($this->GetIp());

            $libelletransport->setSiteiua($ids);
            $libelletransport->setCreatedAt(new DateTime("now"));
            $entityManager->persist($libelletransport);
            $entityManager->flush();

            $nextAction = $form->get('saveAndAdd')->isClicked() ? 'app_libelletransport_new' : 'app_libelletransport_index';
            if ($nextAction) {
                $this->addFlash('message', 'Enregistrement avec succès.');
            }
            return $this->redirectToRoute($nextAction);
        }
        $response = new Response(null, $form->isSubmitted() ? 422 : 200);

        return $this->render('libelletransport/new.html.twig', [
        'libelletransport' => $libelletransport,
        'form' => $form,
            'titles'=>'GESTION DES TRANSPORTS',
        'response' => $response,
        ], $response);
       
    }

//    #[Route('/{id}', name: 'app_libelletransport_show', methods: ['GET'])]
//    public function show(Libelletransport $libelletransport): Response {
//        return $this->render('libelletransport/show.html.twig', [
//                    'libelletransport' => $libelletransport,
//        ]);
//    }

    #[Route('/{id}/edit', name: 'app_libelletransport_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Libelletransport $libelletransport, EntityManagerInterface $entityManager): Response {
        $form = $this->createForm(LibelletransportType::class, $libelletransport);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $user = $this->getUser();
            $libelletransport->setUpdatedBy($this->getUser()->getId());
           // $libelletransport->setUpdatedFromIp($this->GetIp());

            $libelletransport->setUpdatedAt(new DateTime("now"));
            $this->addFlash('message', 'Modification avec succès');
            $entityManager->flush();

            return $this->redirectToRoute('app_libelletransport_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('libelletransport/edit.html.twig', [
                    'libelletransport' => $libelletransport,
                    'form' => $form,
            'titles'=>'GESTION DES TRANSPORTS',
        ]);
    }

    #[Route('/{id}', name: 'app_libelletransport_delete', methods: ['POST'])]
    public function delete(Request $request, Libelletransport $libelletransport, EntityManagerInterface $entityManager): Response {
        if ($this->isCsrfTokenValid('delete' . $libelletransport->getId(), $request->getPayload()->get('_token'))) {
            $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');
           // $libelletransport->setDeletedFromIp($this->GetIp());
            $libelletransport->setDeletedAt(new DateTime("now"));
            $user = $this->getUser();
            $libelletransport->setDeletedBy($this->getUser()->getId());
            $this->addFlash('message', 'Supression avec succès');
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_libelletransport_index', [], Response::HTTP_SEE_OTHER);
    }
}
