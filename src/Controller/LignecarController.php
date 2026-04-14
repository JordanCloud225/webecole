<?php

namespace App\Controller;

use App\Entity\Lignecar;
use App\Form\LignecarType;
use App\Repository\LignecarRepository;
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
#[Route('/lignecar')]
class LignecarController extends AbstractController
{
    #[Route('/', name: 'app_lignecar_index', methods: ['GET'])]
    public function index(LignecarRepository $lignecarRepository): Response
    {
//        if($this->denyAccessUnlessGranted("ROLE_USER","Authentification", "Veuillez vous connecté SVP !!!")){
//            return $this->redirectToRoute("app_login");
//        };
        return $this->render('lignecar/index.html.twig', [
            'lignecarx' => $lignecarRepository->findAll(),
            'titles'=>'GESTION DES LIGNES',
        ]);
    }

    #[Route('/lister', name: 'lignecar_lister', methods: ['GET'])]
    public function getListeLignecar(Request $request, LignecarRepository $lignecarRepository): Response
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

        $liste = $lignecarRepository->getListeLignecar($critere, 'DESC',$limit,$offset);
        $countliste = $lignecarRepository->getListeLignecar($critere, 'DESC');

        $data['recordsTotal']= count($liste);
        $data['recordsFiltered'] = count($countliste);
        //Serialisation
        $classMetadataFactory = new ClassMetadataFactory(new AttributeLoader());
        $normalizer = new ObjectNormalizer($classMetadataFactory);
        $serializer = new Serializer([$normalizer]);
        $data["data"] = $serializer->normalize($liste, null, ['groups' => 'show:liste']);

        return $this->json($data,200, ["Content-Type" => "application/json"]);
    }
    
    #[Route('/new', name: 'app_lignecar_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $lignecar = new Lignecar();
        $form = $this->createForm(LignecarType::class, $lignecar);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $ids = $this->getUser()->getSiteiua()->getId();
            $lignecar->setCreatedAt(new \DateTime("now"));
            $lignecar->setCreatedBy($this->getUser()->getId());
            $lignecar->setSiteiua($ids);
            $entityManager->persist($lignecar);
            $entityManager->flush();
            $nextAction = $form->get('saveAndAdd')->isClicked() ? 'app_lignecar_new' : 'app_lignecar_index';
            if ($nextAction) {
                $this->addFlash('message', 'Enregistrement avec succès.');
            }
            return $this->redirectToRoute($nextAction);
        }
        $response = new Response(null, $form->isSubmitted() ? 422 : 200);

        return $this->render('lignecar/new.html.twig', [
        'lignecar' => $lignecar,
        'form' => $form,
            'titles'=>'GESTION DES LIGNES',
        'response' => $response,
        ], $response);
    }

//    #[Route('/{id}', name: 'app_lignecar_show', methods: ['GET'])]
//    public function show(Lignecar $lignecar): Response
//    {
//        return $this->render('lignecar/show.html.twig', [
//            'lignecar' => $lignecar,
//        ]);
//    }

    #[Route('/{id}/edit', name: 'app_lignecar_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Lignecar $lignecar, EntityManagerInterface $entityManager): Response
    {
        if($this->denyAccessUnlessGranted("ROLE_USER","Authentification", "Veuillez vous connecté SVP !!!")){
            return $this->redirectToRoute("app_login");
        };
        $form = $this->createForm(LignecarType::class, $lignecar);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $lignecar->setUpdatedAt(new \DateTime("now"));
            $lignecar->setUpdatedBy($this->getUser()->getId());
            $entityManager->flush();
            $this->addFlash(
                'success',
                'Modification effectuée avec succès'
            );
            return $this->redirectToRoute('app_lignecar_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('lignecar/edit.html.twig', [
            'lignecar' => $lignecar,
            'form' => $form,
            'titles'=>'GESTION DES LIGNES',
        ]);
    }

    #[Route('/delete', name: 'app_lignecar_delete', methods: ['POST'])]
    public function delete(Request $request, LignecarRepository $lignecarRepository, EntityManagerInterface $em): Response
    {

        $id = $request->request->get('id-delete');
        $liste = $lignecarRepository->find($id);
        $liste->setDeletedAt(new \DateTime("now"));
        $liste->setDeletedBy($this->getUser()->getId());
        $em->flush();

        $this->addFlash(
            'success',
            'Suppression effectuée avec succès'
        );
        return $this->redirectToRoute('app_lignecar_index', [], Response::HTTP_SEE_OTHER);
    }
}
