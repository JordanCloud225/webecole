<?php

namespace App\Controller;

use App\Entity\Niveau;
use App\Form\NiveauType;
use App\Repository\NiveauRepository;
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
#[Route('/niveau')]
class NiveauController extends AbstractController
{
    #[Route('/', name: 'app_niveau_index', methods: ['GET'])]
    public function index(NiveauRepository $niveauRepository): Response
    {
        if($this->denyAccessUnlessGranted("ROLE_USER","Authentification", "Veuillez vous connecté SVP !!!")){
            return $this->redirectToRoute("app_login");
        };
        return $this->render('niveau/index.html.twig', [
            'titles' => 'Gestion Niveau',
        ]);
    }

    #[Route('/lister', name: 'niveau_lister', methods: ['GET'])]
    public function getListeNiveau(Request $request, NiveauRepository $niveauRepository): Response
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

        $liste = $niveauRepository->getListeNiveau($critere, 'DESC',$limit,$offset);
        $countliste = $niveauRepository->getListeNiveau($critere, 'DESC');

        $data['recordsTotal']= count($liste);
        $data['recordsFiltered'] = count($countliste);
        //Serialisation
        $classMetadataFactory = new ClassMetadataFactory(new AttributeLoader());
        $normalizer = new ObjectNormalizer($classMetadataFactory);
        $serializer = new Serializer([$normalizer]);
        $data["data"] = $serializer->normalize($liste, null, ['groups' => 'show:liste']);

        return $this->json($data,200, ["Content-Type" => "application/json"]);
    }
    
    #[Route('/new', name: 'app_niveau_new', methods: ['GET', 'POST'])]
    #[Route('/{id}/edit', name: 'app_niveau_edit', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager, ?Niveau $niveau): Response
    {
        $route = $request->attributes->get('_route');

        if($route == 'app_niveau_new'){
            $niveau = new Niveau();
        }

        $form = $this->createForm(NiveauType::class, $niveau);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            if($route == 'app_niveau_new'){
                $ids = $this->getUser()->getSiteiua()->getId();
                $niveau->setSiteiua($ids);
                $niveau->setCreatedAt(new \DateTime("now"));
                $niveau->setCreatedBy($this->getUser()->getId());
                $niveau->setUpdatedAt(new \DateTime("now"));
                $niveau->setUpdatedBy($this->getUser()->getId());
                $entityManager->persist($niveau);
            }else{

                $niveau->setUpdatedAt(new \DateTime("now"));
                $niveau->setUpdatedBy($this->getUser()->getId());
            }

            $entityManager->flush();

            $nextAction = $form->get('saveAndAdd')->isClicked() ? 'app_niveau_new' : 'app_niveau_index';
            if ($nextAction) {
                $this->addFlash('success', 'Enregistrement avec succès.');
            }
            return $this->redirectToRoute($nextAction);
        }
        $response = new Response(null, $form->isSubmitted() ? 422 : 200);

        return $this->render('niveau/new.html.twig', [
        'niveau' => $niveau,
        'form' => $form,
        'titles' => 'Gestion Niveau',
        'response' => $response,
        ], $response);
    }


    #[Route('/delete', name: 'app_niveau_delete', methods: ['POST'])]
    public function delete(Request $request, NiveauRepository $niveauRepository, EntityManagerInterface $em): Response
    {

        $id = $request->request->get('id-delete');
        $liste = $niveauRepository->find($id);
        $liste->setDeletedAt(new \DateTime("now"));
        $liste->setDeletedBy($this->getUser()->getId());
        $em->flush();

        $this->addFlash(
            'success',
            'Suppression effectuée avec succès'
        );
        return $this->redirectToRoute('app_niveau_index', [], Response::HTTP_SEE_OTHER);
    }
}
