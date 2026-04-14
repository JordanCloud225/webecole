<?php

namespace App\Controller;

use App\Entity\Groupclass;
use App\Form\GroupclassType;
use App\Repository\GroupclassRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\Normalizer\ObjectNormalizer;
use Symfony\Component\Serializer\Serializer;
use Symfony\Component\Serializer\Mapping\Factory\ClassMetadataFactory;
use Symfony\Component\Serializer\Mapping\Loader\AttributeLoader;
#[Route('/groupclass')]
class GroupclassController extends AbstractController
{
    #[Route('/', name: 'app_groupclass_index', methods: ['GET'])]
    public function index(GroupclassRepository $groupclassRepository): Response
    {
//        if($this->denyAccessUnlessGranted("ROLE_USER","Authentification", "Veuillez vous connecté SVP !!!")){
//            return $this->redirectToRoute("app_login");
//        };
        $ids = $this->getUser()->getSiteiua()->getId();
        $groupeclasse = $groupclassRepository->findBy(['deletedAt' => NULL, 'siteiua' => $ids]);
        return $this->render('groupclass/index.html.twig', [
            'groupclassx' => $groupeclasse,
            'titles'=>'GESTION DES GROUPES',
        ]);
    }

    #[Route('/lister', name: 'groupclass_lister', methods: ['GET'])]
    public function getListeGroupclass(Request $request, GroupclassRepository $groupclassRepository): Response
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

        $liste = $groupclassRepository->getListeGroupclass($critere, 'DESC',$limit,$offset);
        $countliste = $groupclassRepository->getListeGroupclass($critere, 'DESC');

        $data['recordsTotal']= count($liste);
        $data['recordsFiltered'] = count($countliste);
        //Serialisation
        $classMetadataFactory = new ClassMetadataFactory(new AttributeLoader());
        $normalizer = new ObjectNormalizer($classMetadataFactory);
        $serializer = new Serializer([$normalizer]);
        $data["data"] = $serializer->normalize($liste, null, ['groups' => 'show:liste']);

        return $this->json($data,200, ["Content-Type" => "application/json"]);
    }
    
    #[Route('/new', name: 'app_groupclass_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $groupclass = new Groupclass();
        $form = $this->createForm(GroupclassType::class, $groupclass);
        $ids = $this->getUser()->getSiteiua()->getId();
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $groupclass->setCreatedAt(new \DateTime("now"));
            $groupclass->setCreatedBy($this->getUser()->getId());
            $groupclass->setSiteiua($ids);
            $entityManager->persist($groupclass);
            $entityManager->flush();
            $nextAction = $form->get('saveAndAdd')->isClicked() ? 'app_groupclass_new' : 'app_groupclass_index';
            if ($nextAction) {
                $this->addFlash('success', 'Enregistrement avec succès.');
            }
            return $this->redirectToRoute($nextAction);
        }
        $response = new Response(null, $form->isSubmitted() ? 422 : 200);

        return $this->render('groupclass/new.html.twig', [
        'groupclass' => $groupclass,
        'form' => $form,
        'response' => $response,
            'titles'=>'GESTION DES GROUPES',
        ], $response);
    }

    #[Route('/{id}', name: 'app_groupclass_show', methods: ['GET'])]
    public function show(Groupclass $groupclass): Response
    {
        return $this->render('groupclass/show.html.twig', [
            'groupclass' => $groupclass,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_groupclass_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Groupclass $groupclass, EntityManagerInterface $entityManager): Response
    {
        if($this->denyAccessUnlessGranted("ROLE_USER","Authentification", "Veuillez vous connecté SVP !!!")){
            return $this->redirectToRoute("app_login");
        };
        $form = $this->createForm(GroupclassType::class, $groupclass);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $groupclass->setUpdatedAt(new \DateTime("now"));
            $groupclass->setUpdatedBy($this->getUser()->getId());
            $entityManager->flush();
            $this->addFlash(
                'success',
                'Modification effectuée avec succès'
            );
            return $this->redirectToRoute('app_groupclass_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('groupclass/edit.html.twig', [
            'groupclass' => $groupclass,
            'form' => $form,
            'titles'=>'GESTION DES GROUPES',
        ]);
    }

    #[Route('/delete', name: 'app_groupclass_delete', methods: ['POST'])]
    public function delete(Request $request, GroupclassRepository $groupclassRepository, EntityManagerInterface $em): Response
    {

        $id = $request->request->get('id-delete');
        $liste = $groupclassRepository->find($id);
        $liste->setDeletedAt(new \DateTime("now"));
        $liste->setDeletedBy($this->getUser()->getId());
        $em->flush();

        $this->addFlash(
            'success',
            'Suppression effectuée avec succès'
        );
        return $this->redirectToRoute('app_groupclass_index', [], Response::HTTP_SEE_OTHER);
    }
}
