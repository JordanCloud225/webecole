<?php

namespace App\Controller;

use App\Entity\Typecontrat;
use App\Form\TypecontratType;
use App\Repository\TypecontratRepository;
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
#[Route('/typecontrat')]
class TypecontratController extends AbstractController
{
    #[Route('/', name: 'app_typecontrat_index', methods: ['GET'])]
    public function index(TypecontratRepository $typecontratRepository): Response
    {
//        if($this->denyAccessUnlessGranted("ROLE_USER","Authentification", "Veuillez vous connecté SVP !!!")){
//            return $this->redirectToRoute("app_login");
//        };
        return $this->render('typecontrat/index.html.twig', [
            'typecontratx' => $typecontratRepository->findAll(),
            'titles'=>'GESTION TYPE CONTRAT',
        ]);
    }

    #[Route('/lister', name: 'typecontrat_lister', methods: ['GET'])]
    public function getListeTypecontrat(Request $request, TypecontratRepository $typecontratRepository): Response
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

        $liste = $typecontratRepository->getListeTypecontrat($critere, 'DESC',$limit,$offset);
        $countliste = $typecontratRepository->getListeTypecontrat($critere, 'DESC');

        $data['recordsTotal']= count($liste);
        $data['recordsFiltered'] = count($countliste);
        //Serialisation
        $classMetadataFactory = new ClassMetadataFactory(new AttributeLoader());
        $normalizer = new ObjectNormalizer($classMetadataFactory);
        $serializer = new Serializer([$normalizer]);
        $data["data"] = $serializer->normalize($liste, null, ['groups' => 'show:liste']);

        return $this->json($data,200, ["Content-Type" => "application/json"]);
    }
    
    #[Route('/new', name: 'app_typecontrat_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $typecontrat = new Typecontrat();
        $form = $this->createForm(TypecontratType::class, $typecontrat);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $ids = $this->getUser()->getSiteiua()->getId();
            $typecontrat->setSiteiua($ids); 
            $typecontrat->setCreatedAt(new \DateTime("now"));
            $typecontrat->setCreatedBy($this->getUser()->getId());
            $entityManager->persist($typecontrat);
            $entityManager->flush();
            $nextAction = $form->get('saveAndAdd')->isClicked() ? 'app_typecontrat_new' : 'app_typecontrat_index';
            if ($nextAction) {
                $this->addFlash('message', 'Enregistrement avec succès.');
            }
            return $this->redirectToRoute($nextAction);
        }
        $response = new Response(null, $form->isSubmitted() ? 422 : 200);

        return $this->render('typecontrat/new.html.twig', [
        'typecontrat' => $typecontrat,
        'form' => $form,
        'titles'=>'GESTION TYPE CONTRAT',
        'response' => $response,
        ], $response);
    }

    #[Route('/{id}', name: 'app_typecontrat_show', methods: ['GET'])]
    public function show(Typecontrat $typecontrat): Response
    {
        return $this->render('typecontrat/show.html.twig', [
            'typecontrat' => $typecontrat,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_typecontrat_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Typecontrat $typecontrat, EntityManagerInterface $entityManager): Response
    {
        if($this->denyAccessUnlessGranted("ROLE_USER","Authentification", "Veuillez vous connecté SVP !!!")){
            return $this->redirectToRoute("app_login");
        };
        $form = $this->createForm(TypecontratType::class, $typecontrat);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $typecontrat->setUpdatedAt(new \DateTime("now"));
            $typecontrat->setUpdatedBy($this->getUser()->getId());
            $entityManager->flush();
            $this->addFlash(
                'success',
                'Modification effectuée avec succès'
            );
            return $this->redirectToRoute('app_typecontrat_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('typecontrat/edit.html.twig', [
            'typecontrat' => $typecontrat,
            'form' => $form,
            'titles'=>'GESTION TYPE CONTRAT',
        ]);
    }

    #[Route('/delete', name: 'app_typecontrat_delete', methods: ['POST'])]
    public function delete(Request $request, TypecontratRepository $typecontratRepository, EntityManagerInterface $em): Response
    {

        $id = $request->request->get('id-delete');
        $liste = $typecontratRepository->find($id);
        $liste->setDeletedAt(new \DateTime("now"));
        $liste->setDeletedBy($this->getUser()->getId());
        $em->flush();

        $this->addFlash(
            'success',
            'Suppression effectuée avec succès'
        );
        return $this->redirectToRoute('app_typecontrat_index', [], Response::HTTP_SEE_OTHER);
    }
}
