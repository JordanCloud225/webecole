<?php

namespace App\Controller;

use App\Entity\Conducteur;
use App\Form\ConducteurType;
use App\Repository\ConducteurRepository;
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
#[Route('/conducteur')]
class ConducteurController extends AbstractController
{
    #[Route('/', name: 'app_conducteur_index', methods: ['GET'])]
    public function index(ConducteurRepository $conducteurRepository): Response
    {
        if($this->denyAccessUnlessGranted("ROLE_USER","Authentification", "Veuillez vous connecté SVP !!!")){
            return $this->redirectToRoute("app_login");
        };
        return $this->render('conducteur/index.html.twig', [
            'conducteurx' => $conducteurRepository->findAll(),
            'titles'=>'GESTION CONDUCTEUR',
        ]);
    }

    #[Route('/lister', name: 'conducteur_lister', methods: ['GET'])]
    public function getListeConducteur(Request $request, ConducteurRepository $conducteurRepository): Response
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

        $liste = $conducteurRepository->getListeConducteur($critere, 'DESC',$limit,$offset);
        $countliste = $conducteurRepository->getListeConducteur($critere, 'DESC');

        $data['recordsTotal']= count($liste);
        $data['recordsFiltered'] = count($countliste);
        
        //Serialisation
        $classMetadataFactory = new ClassMetadataFactory(new AttributeLoader());
        $normalizer = new ObjectNormalizer($classMetadataFactory);
        $serializer = new Serializer([$normalizer]);
        $data["data"] = $serializer->normalize($liste, null, ['groups' => 'show:liste']);

        return $this->json($data,200, ["Content-Type" => "application/json"]);
    }
    
    #[Route('/new', name: 'app_conducteur_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $conducteur = new Conducteur();
        $form = $this->createForm(ConducteurType::class, $conducteur);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $ids = $this->getUser()->getSiteiua()->getId();
            $conducteur->setCreatedAt(new \DateTime("now"));
            $conducteur->setCreatedBy($this->getUser()->getId());
            $conducteur->setSiteiua($ids);
            $entityManager->persist($conducteur);
            $entityManager->flush();
            $nextAction = $form->get('saveAndAdd')->isClicked() ? 'app_conducteur_new' : 'app_conducteur_index';
            if ($nextAction) {
                $this->addFlash('message', 'Enregistrement avec succès.');
            }
            return $this->redirectToRoute($nextAction);
        }
        $response = new Response(null, $form->isSubmitted() ? 422 : 200);

        return $this->render('conducteur/new.html.twig', [
        'conducteur' => $conducteur,
        'form' => $form,
        'titles'=>'GESTION CONDUCTEUR',
        'response' => $response,
        ], $response);
    }

    #[Route('show/{id}', name: 'app_conducteur_show', methods: ['GET'])]
    public function show(Conducteur $conducteur): Response
    {
        return $this->render('conducteur/show.html.twig', [
            'conducteur' => $conducteur,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_conducteur_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Conducteur $conducteur, EntityManagerInterface $entityManager): Response
    {
        if($this->denyAccessUnlessGranted("ROLE_USER","Authentification", "Veuillez vous connecté SVP !!!")){
            return $this->redirectToRoute("app_login");
        };
        $form = $this->createForm(ConducteurType::class, $conducteur);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
                
            $conducteur->setUpdatedAt(new \DateTime("now"));
            $conducteur->setUpdatedBy($this->getUser()->getId());
            $entityManager->flush();
            $this->addFlash(
                'success',
                'Modification effectuée avec succès'
            );
            return $this->redirectToRoute('app_conducteur_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('conducteur/edit.html.twig', [
            'conducteur' => $conducteur,
            'form' => $form,
            'titles'=>'GESTION CONDUCTEUR',
        ]);
    }

    #[Route('/delete', name: 'app_conducteur_delete', methods: ['POST'])]
    public function delete(Request $request, ConducteurRepository $conducteurRepository, EntityManagerInterface $em): Response
    {

        $id = $request->request->get('id-delete');
        $liste = $conducteurRepository->find($id);
        $liste->setDeletedAt(new \DateTime("now"));
        $liste->setDeletedBy($this->getUser()->getId());
        $em->flush();

        $this->addFlash(
            'success',
            'Suppression effectuée avec succès'
        );
        return $this->redirectToRoute('app_conducteur_index', [], Response::HTTP_SEE_OTHER);
    }
}
