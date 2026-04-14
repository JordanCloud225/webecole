<?php

namespace App\Controller;

use App\Entity\Filiere;
use App\Form\FiliereType;
use App\Repository\FiliereRepository;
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
#[Route('/filiere')]
class FiliereController extends AbstractController
{
    #[Route('/', name: 'app_filiere_index', methods: ['GET'])]
    public function index(FiliereRepository $filiereRepository): Response
    {
        if($this->denyAccessUnlessGranted("ROLE_USER","Authentification", "Veuillez vous connecté SVP !!!")){
            return $this->redirectToRoute("app_login");
        };
        return $this->render('filiere/index.html.twig', [
            'titles' => 'GESTION DES FILIERES',
        ]);
    }

    #[Route('/lister', name: 'filiere_lister', methods: ['GET'])]
    public function getListeFiliere(Request $request, FiliereRepository $filiereRepository): Response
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

        $liste = $filiereRepository->getListeFiliere($critere, 'DESC',$limit,$offset);
        $countliste = $filiereRepository->getListeFiliere($critere, 'DESC');

        $data['recordsTotal']= count($liste);
        $data['recordsFiltered'] = count($countliste);
        //Serialisation
        $classMetadataFactory = new ClassMetadataFactory(new AttributeLoader());
        $normalizer = new ObjectNormalizer($classMetadataFactory);
        $serializer = new Serializer([$normalizer]);
        $data["data"] = $serializer->normalize($liste, null, ['groups' => 'show:liste']);

        return $this->json($data,200, ["Content-Type" => "application/json"]);
    }
    
    #[Route('/new', name: 'app_filiere_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $filiere = new Filiere();
        $form = $this->createForm(FiliereType::class, $filiere);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $user = $this->getUser();
            $ids = $user->getSiteiua()->getId();

            $filiere->setCreatedAt(new \DateTime("now"));
            $filiere->setCreatedBy($this->getUser()->getId());
            $filiere->setSiteiua($ids);
            $entityManager->persist($filiere);
            $entityManager->flush();
            $nextAction = $form->get('saveAndAdd')->isClicked() ? 'app_filiere_new' : 'app_filiere_index';
            if ($nextAction) {
                $this->addFlash('message', 'Enregistrement avec succès.');
            }
            return $this->redirectToRoute($nextAction);
        }
        $response = new Response(null, $form->isSubmitted() ? 422 : 200);

        return $this->render('filiere/new.html.twig', [
        'filiere' => $filiere,
        'form' => $form,
        'response' => $response,
            'titles' => 'GESTION DES FILIERES',
        ], $response);
    }

    #[Route('/{id}', name: 'app_filiere_show', methods: ['GET'])]
    public function show(Filiere $filiere): Response
    {
        return $this->render('filiere/show.html.twig', [
            'filiere' => $filiere,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_filiere_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Filiere $filiere, EntityManagerInterface $entityManager): Response
    {
        if($this->denyAccessUnlessGranted("ROLE_USER","Authentification", "Veuillez vous connecté SVP !!!")){
            return $this->redirectToRoute("app_login");
        };
        $form = $this->createForm(FiliereType::class, $filiere);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $filiere->setUpdatedAt(new \DateTime("now"));
            $filiere->setUpdatedBy($this->getUser()->getId());
            $entityManager->flush();
            $this->addFlash(
                'success',
                'Modification effectuée avec succès'
            );
            return $this->redirectToRoute('app_filiere_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('filiere/edit.html.twig', [
            'filiere' => $filiere,
            'form' => $form,
            'titles' => 'GESTION DES FILIERES',
        ]);
    }

    #[Route('/delete', name: 'app_filiere_delete', methods: ['POST'])]
    public function delete(Request $request, FiliereRepository $filiereRepository, EntityManagerInterface $em): Response
    {

        $id = $request->request->get('id-delete');
        $liste = $filiereRepository->find($id);
        $liste->setDeletedAt(new \DateTime("now"));
        $liste->setDeletedBy($this->getUser()->getId());
        $em->flush();

        $this->addFlash(
            'success',
            'Suppression effectuée avec succès'
        );
        return $this->redirectToRoute('app_filiere_index', [], Response::HTTP_SEE_OTHER);
    }
}
