<?php

namespace App\Controller;

use App\Entity\Modalitescolarite;
use App\Form\ModalitescolariteType;
use App\Repository\ModalitescolariteRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Normalizer\NormalizerInterface;
use Symfony\Component\Serializer\Normalizer\ObjectNormalizer;
use Symfony\Component\Serializer\Serializer;
use Symfony\Component\Serializer\Mapping\Factory\ClassMetadataFactory;
use Symfony\Component\Serializer\Mapping\Loader\AttributeLoader;
#[Route('/modalitescolarite')]
class ModalitescolariteController extends AbstractController
{
    #[Route('/', name: 'app_modalitescolarite_index', methods: ['GET'])]
    public function index(ModalitescolariteRepository $modalitescolariteRepository): Response
    {
        if($this->denyAccessUnlessGranted("ROLE_USER","Authentification", "Veuillez vous connecté SVP !!!")){
            return $this->redirectToRoute("app_login");
        };
        return $this->render('modalitescolarite/index.html.twig', [
            'modalitescolaritex' => $modalitescolariteRepository->findAll(),
            'titles'=>'GESTION MODALITE SCOLARITE',
        ]);
    }

    #[Route('/lister', name: 'modalitescolarite_lister', methods: ['GET'])]
    public function getListeModalitescolarite(Request $request, ModalitescolariteRepository $modalitescolariteRepository): Response
    {


        $limit   = $request->query->get("length");
        $offset  = $request->query->get("start");
        $draw    = $request->query->get("draw");
        $searchValue    = $request->query->all("search");
        $search = $searchValue["value"];

        // Récupération des variables GET
   

        $data['recordsTotal']=0;
        $data['recordsFiltered']=0;
        $data['data']=[];
        $data['draw']=$draw + 1;
       $critere = [];
        if($search){
            $critere['search'] = $search;

        }else{
            $critere = [];
        }

        $liste = $modalitescolariteRepository->getListeModalitescolarite($critere, 'DESC',$limit,$offset);
        $countliste = $modalitescolariteRepository->getListeModalitescolarite($critere, 'DESC');

        $data['recordsTotal']= count($liste);
        $data['recordsFiltered'] = count($countliste);
        
        //Serialisation
        $classMetadataFactory = new ClassMetadataFactory(new AttributeLoader());
        $normalizer = new ObjectNormalizer($classMetadataFactory);
        $serializer = new Serializer([$normalizer]);
        $data["data"] = $serializer->normalize($liste, null, ['groups' => 'show:liste']);

        return $this->json($data,200, ["Content-Type" => "application/json"]);
    }
    
    #[Route('/new', name: 'app_modalitescolarite_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $modalitescolarite = new Modalitescolarite();
        $form = $this->createForm(ModalitescolariteType::class, $modalitescolarite);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $ids = $this->getUser()->getSiteiua()->getId();

            $modalitescolarite->setCreatedAt(new \DateTime("now"));
            $modalitescolarite->setCreatedBy($this->getUser()->getId());
            $modalitescolarite->setSiteiua($ids);
            $entityManager->persist($modalitescolarite);
            $entityManager->flush();
            $nextAction = $form->get('saveAndAdd')->isClicked() ? 'app_modalitescolarite_new' : 'app_modalitescolarite_index';
            if ($nextAction) {
                $this->addFlash('message', 'Enregistrement avec succès.');
            }
            return $this->redirectToRoute($nextAction);
        }
        $response = new Response(null, $form->isSubmitted() ? 422 : 200);

        return $this->render('modalitescolarite/new.html.twig', [
        'modalitescolarite' => $modalitescolarite,
        'form' => $form,
            'titles'=>'GESTION MODALITE SCOLARITE',
        'response' => $response,
        ], $response);
    }

//    #[Route('show/{id}', name: 'app_modalitescolarite_show', methods: ['GET'])]
//    public function show(Modalitescolarite $modalitescolarite): Response
//    {
//        return $this->render('modalitescolarite/show.html.twig', [
//            'modalitescolarite' => $modalitescolarite,
//        ]);
//    }

    #[Route('/{id}/edit', name: 'app_modalitescolarite_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Modalitescolarite $modalitescolarite, EntityManagerInterface $entityManager): Response
    {
        if($this->denyAccessUnlessGranted("ROLE_USER","Authentification", "Veuillez vous connecté SVP !!!")){
            return $this->redirectToRoute("app_login");
        };
        $form = $this->createForm(ModalitescolariteType::class, $modalitescolarite);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
                
            $modalitescolarite->setUpdatedAt(new \DateTime("now"));
            $modalitescolarite->setUpdatedBy($this->getUser()->getId());
            $entityManager->flush();
            $this->addFlash(
                'success',
                'Modification effectuée avec succès'
            );
            return $this->redirectToRoute('app_modalitescolarite_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('modalitescolarite/edit.html.twig', [
            'modalitescolarite' => $modalitescolarite,
            'form' => $form,
            'titles'=>'GESTION MODALITE SCOLARITE',
        ]);
    }

    #[Route('/delete', name: 'app_modalitescolarite_delete', methods: ['POST'])]
    public function delete(Request $request, ModalitescolariteRepository $modalitescolariteRepository, EntityManagerInterface $em): Response
    {

        $id = $request->request->get('id-delete');
        $liste = $modalitescolariteRepository->find($id);
        $liste->setDeletedAt(new \DateTime("now"));
        $liste->setDeletedBy($this->getUser()->getId());
        $em->flush();

        $this->addFlash(
            'success',
            'Suppression effectuée avec succès'
        );
        return $this->redirectToRoute('app_modalitescolarite_index', [], Response::HTTP_SEE_OTHER);
    }
}
