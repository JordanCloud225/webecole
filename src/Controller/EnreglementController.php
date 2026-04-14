<?php

namespace App\Controller;

use App\Entity\Enreglement;
use App\Form\EnreglementType;
use App\Repository\EnreglementRepository;
use App\Traits\ClientIp;
use DateTime;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/enreglement')]
class EnreglementController extends AbstractController {

    //use ClientIp;

    #[Route('/', name: 'app_enreglement_index', methods: ['GET'])]
    public function index(EnreglementRepository $enreglementRepository): Response {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');
        return $this->render('enreglement/index.html.twig', [
                    'enreglements' =>$enreglementRepository->findBy(['deletedAt'=>NULL, 'siteiua' => 1], ['id'=>'DESC']),
                    'titles' => 'En Reglement',
        ]);
    }

    #[Route('/new', name: 'app_enreglement_new', methods: ['GET', 'POST'])]
    #[Route('/{id}/edit', name: 'app_enreglement_edit', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager, ?Enreglement $enreglement): Response {
        $route = $request->attributes->get('_route');

        if($route == 'app_enreglement_new'){
            $enreglement = new Enreglement();
        }

        $form = $this->createForm(EnreglementType::class, $enreglement);
        $ids = $this->getUser()->getSiteiua()->getId();
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            if($route == 'app_enreglement_new'){

                $enreglement->setSiteiua($ids);
                $enreglement->setCreatedAt(new \DateTime("now"));
                $enreglement->setCreatedBy($this->getUser()->getId());
                $entityManager->persist($enreglement);

            }else{

                $enreglement->setUpdatedAt(new \DateTime("now"));
                $enreglement->setUpdatedBy($this->getUser()->getId());
            }


            $entityManager->flush();

            $nextAction = $form->get('saveAndAdd')->isClicked() ? 'app_enreglement_new' : 'app_enreglement_index';
            if ($nextAction) {
                $this->addFlash('success', 'Enregistrement avec succès.');
            }
            return $this->redirectToRoute($nextAction);
        }
        $response = new Response(null, $form->isSubmitted() ? 422 : 200);

        return $this->render('enreglement/new.html.twig', [
        'enreglement' => $enreglement,
        'form' => $form,
        'titles' => 'En Reglement',
        'response' => $response,
        ], $response);
       
    }

    #[Route('/{id}', name: 'app_enreglement_delete', methods: ['POST'])]
    public function delete(Request $request, Enreglement $enreglement, EntityManagerInterface $entityManager): Response {
        if ($this->isCsrfTokenValid('delete' . $enreglement->getId(), $request->getPayload()->get('_token'))) {
            $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');
           // $enreglement->setDeletedFromIp($this->GetIp());
            $enreglement->setDeletedAt(new DateTime("now"));

            $enreglement->setDeletedBy($this->getUser()->getId());
            $this->addFlash('warning', 'Supression avec succès');
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_enreglement_index', [], Response::HTTP_SEE_OTHER);
    }
}
