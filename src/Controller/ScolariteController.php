<?php

namespace App\Controller;

use App\Entity\Scolarite;
use App\Form\ScolariteType;
use App\Repository\ScolariteRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Normalizer\NormalizerInterface;
use Symfony\Component\Serializer\Normalizer\ObjectNormalizer;
use Symfony\Component\Serializer\Mapping\Factory\ClassMetadataFactory;
use Symfony\Component\Serializer\Mapping\Loader\AttributeLoader;
use Symfony\Component\Serializer\Serializer;

#[Route('/scolarite')]
class ScolariteController extends AbstractController
{
    #[Route('/', name: 'app_scolarite_index', methods: ['GET'])]
    public function index(ScolariteRepository $scolariteRepository): Response
    {
        return $this->render('scolarite/index.html.twig', [
            'titles' => 'GESTION DE LA SCOLARITE',
        ]);
    }


    #[Route('/lister', name: 'scolarite_lister', methods: ['GET'])]
    public function getListeScolarite(Request $request, ScolariteRepository $scolariteRepository): Response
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

       
        $liste = $scolariteRepository->getListeScolarite($critere, 'DESC',$limit,$offset);
        $countliste = $scolariteRepository->getListeScolarite($critere, 'DESC');

        $data['recordsTotal']= count($liste);
        $data['recordsFiltered'] = count($countliste);
        //Serialisation 
        $classMetadataFactory = new ClassMetadataFactory(new AttributeLoader());
        $normalizer = new ObjectNormalizer($classMetadataFactory);
        $serializer = new Serializer([$normalizer]);
        $data["data"] = $serializer->normalize($liste, null, ['groups' => 'show:liste']);

        return $this->json($data,200, ["Content-Type" => "application/json"]);
    }

    #[Route('/new', name: 'app_scolarite_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $scolarite = new Scolarite();
        
        $ids = $this->getUser()->getSiteiua()->getId();
        $form = $this->createForm(ScolariteType::class, $scolarite, ['ids' => $ids]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $scolarite->setCreatedAt(new \DateTime("now"));
            $scolarite->setCreatedBy($this->getUser()->getId());
            $scolarite->setSiteiua($ids);
            $entityManager->persist($scolarite);
            $entityManager->flush();
            return $this->redirectToRoute('app_scolarite_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('scolarite/new.html.twig', [
            'scolarite' => $scolarite,
            'form' => $form,
            'titles' => 'GESTION DE LA SCOLARITE',
        ]);
    }

    #[Route('/{id}', name: 'app_scolarite_show', methods: ['GET'])]
    public function show(Scolarite $scolarite): Response
    {
        return $this->render('scolarite/show.html.twig', [
            'scolarite' => $scolarite,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_scolarite_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Scolarite $scolarite, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(ScolariteType::class, $scolarite);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_scolarite_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('scolarite/edit.html.twig', [
            'scolarite' => $scolarite,
            'form' => $form,
            'titles' => 'GESTION DE LA SCOLARITE',
        ]);
    }

    #[Route('/delete', name: 'app_scolarite_delete', methods: ['POST'])]
    public function delete(Request $request, ScolariteRepository $scolariteRepository, EntityManagerInterface $entityManager): Response
    {
        $id = $request->request->get('id-delete');
        $liste = $scolariteRepository->find($id);
        $liste->setDeletedAt(new \DateTime("now"));
        $liste->setDeletedBy($this->getUser()->getId());
        $entityManager->flush();

        $this->addFlash(
            'success',
            'Suppression effectuée avec succès'
        );

        return $this->redirectToRoute('app_scolarite_index', [], Response::HTTP_SEE_OTHER);
    }
}
