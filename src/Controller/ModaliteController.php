<?php

namespace App\Controller;

use App\Entity\Modalite;
use App\Form\ModaliteType;
use App\Repository\ModaliteRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Normalizer\NormalizerInterface;
use Symfony\Component\Serializer\Normalizer\AbstractNormalizer;
use Symfony\Component\Serializer\Normalizer\AbstractObjectNormalizer;
use Symfony\Component\Serializer\Normalizer\ObjectNormalizer;
use Symfony\Component\Serializer\Serializer;
use Symfony\Component\Serializer\Mapping\Factory\ClassMetadataFactory;
use Symfony\Component\Serializer\Mapping\Loader\AttributeLoader;
#[Route('/modalite')]
class ModaliteController extends AbstractController
{
    #[Route('/', name: 'app_modalite_index', methods: ['GET'])]
    public function index(ModaliteRepository $modaliteRepository): Response
    {
        if($this->denyAccessUnlessGranted("ROLE_USER","Authentification", "Veuillez vous connecté SVP !!!")){
            return $this->redirectToRoute("app_login");
        };
        return $this->render('modalite/index.html.twig', [
            'titles' => 'GESTION DES MODALITES',
        ]);
    }

    #[Route('/lister', name: 'modalite_lister', methods: ['GET'])]
    public function getListeModalite(Request $request, ModaliteRepository $modaliteRepository): Response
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

        $liste = $modaliteRepository->getListeModalite($critere, 'DESC',$limit,$offset);
        $countliste = $modaliteRepository->getListeModalite($critere, 'DESC');

        $data['recordsTotal']= count($liste);
        $data['recordsFiltered'] = count($countliste);
        //Serialisation
        //Serialisation
        $dateCallback = function ($innerObject, $outerObject, string $attributeName, string $format = null, array $context = []) {
            return $innerObject instanceof \DateTime ? $innerObject->format('d-m-Y') : '';
        };
        $classMetadataFactory = new ClassMetadataFactory(new AttributeLoader());
        $normalizer = new ObjectNormalizer($classMetadataFactory);
        $serializer = new Serializer([$normalizer]);
        $data["data"] = $serializer->normalize($liste, null,
            [
                AbstractObjectNormalizer::ENABLE_MAX_DEPTH => true,
                AbstractNormalizer::GROUPS=>"show:liste",
                AbstractNormalizer::CIRCULAR_REFERENCE_LIMIT=>2,
                AbstractObjectNormalizer::PRESERVE_EMPTY_OBJECTS,
                AbstractObjectNormalizer::SKIP_NULL_VALUES,
                AbstractNormalizer::CALLBACKS => [
                    'periodedebut' => $dateCallback,
                    'periodefin' => $dateCallback

                ],
            ]);



        return $this->json($data,200, ["Content-Type" => "application/json"]);
    }
    
    #[Route('/new', name: 'app_modalite_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $modalite = new Modalite();
        $ids = $this->getUser()->getSiteiua()->getId();
        $form = $this->createForm(ModaliteType::class, $modalite);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $modalite->setCreatedAt(new \DateTime("now"));
            $modalite->setCreatedBy($this->getUser()->getId());
            $modalite->setSiteiua($ids);
            $entityManager->persist($modalite);
            $entityManager->flush();
            $nextAction = $form->get('saveAndAdd')->isClicked() ? 'app_modalite_new' : 'app_modalite_index';

            $this->addFlash('success', 'Enregistrement avec succès.');

            return $this->redirectToRoute($nextAction);
        }
        $response = new Response(null, $form->isSubmitted() ? 422 : 200);

        return $this->render('modalite/new.html.twig', [
        'modalite' => $modalite,
        'form' => $form,
        'response' => $response,
            'titles' => 'GESTION DES MODALITES',
        ], $response);
    }

    #[Route('/{id}', name: 'app_modalite_show', methods: ['GET'])]
    public function show(Modalite $modalite): Response
    {
        return $this->render('modalite/show.html.twig', [
            'modalite' => $modalite,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_modalite_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Modalite $modalite, EntityManagerInterface $entityManager): Response
    {
        if($this->denyAccessUnlessGranted("ROLE_USER","Authentification", "Veuillez vous connecté SVP !!!")){
            return $this->redirectToRoute("app_login");
        };
        $form = $this->createForm(ModaliteType::class, $modalite);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $modalite->setUpdatedAt(new \DateTime("now"));
            $modalite->setUpdatedBy($this->getUser()->getId());
            $entityManager->flush();
            $this->addFlash(
                'success',
                'Modification effectuée avec succès'
            );
            return $this->redirectToRoute('app_modalite_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('modalite/edit.html.twig', [
            'modalite' => $modalite,
            'titles' => 'GESTION DES MODALITES',
            'form' => $form,
        ]);
    }

    #[Route('/delete', name: 'app_modalite_delete', methods: ['POST'])]
    public function delete(Request $request, ModaliteRepository $modaliteRepository, EntityManagerInterface $em): Response
    {

        $id = $request->request->get('id-delete');
        $liste = $modaliteRepository->find($id);
        $liste->setDeletedAt(new \DateTime("now"));
        $liste->setDeletedBy($this->getUser()->getId());
        $em->flush();

        $this->addFlash(
            'success',
            'Suppression effectuée avec succès'
        );
        return $this->redirectToRoute('app_modalite_index', [], Response::HTTP_SEE_OTHER);
    }
}
