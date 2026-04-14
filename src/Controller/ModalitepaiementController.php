<?php

namespace App\Controller;

use App\Entity\Modalitepaiement;
use App\Form\ModalitepaiementType;
use App\Repository\ModalitepaiementRepository;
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
#[Route('/modalitepaiement')]
class ModalitepaiementController extends AbstractController
{
    #[Route('/', name: 'app_modalitepaiement_index', methods: ['GET'])]
    public function index(ModalitepaiementRepository $modalitepaiementRepository): Response
    {
//        if($this->denyAccessUnlessGranted("ROLE_USER","Authentification", "Veuillez vous connecté SVP !!!")){
//            return $this->redirectToRoute("app_login");
//        };
        return $this->render('modalitepaiement/index.html.twig', [
            'modalitepaiementx' => $modalitepaiementRepository->findAll(),
            'titles'=>'GESTION MODALITE PAIEMENT',
        ]);
    }

    #[Route('/lister', name: 'modalitepaiement_lister', methods: ['GET'])]
    public function getListeModalitepaiement(Request $request, ModalitepaiementRepository $modalitepaiementRepository): Response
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

        $liste = $modalitepaiementRepository->getListeModalitepaiement($critere, 'DESC',$limit,$offset);
        $countliste = $modalitepaiementRepository->getListeModalitepaiement($critere, 'DESC');

        $data['recordsTotal']= count($liste);
        $data['recordsFiltered'] = count($countliste);
        //Serialisation
        $classMetadataFactory = new ClassMetadataFactory(new AttributeLoader());
        $normalizer = new ObjectNormalizer($classMetadataFactory);
        $serializer = new Serializer([$normalizer]);
        $data["data"] = $serializer->normalize($liste, null, ['groups' => 'show:liste']);

        return $this->json($data,200, ["Content-Type" => "application/json"]);
    }
    
    #[Route('/new', name: 'app_modalitepaiement_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $modalitepaiement = new Modalitepaiement();
        $form = $this->createForm(ModalitepaiementType::class, $modalitepaiement);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $modalitepaiement->setCreatedAt(new \DateTime("now"));
            $modalitepaiement->setCreatedBy($this->getUser()->getId());
            $entityManager->persist($modalitepaiement);
            $entityManager->flush();
            $nextAction = $form->get('saveAndAdd')->isClicked() ? 'app_modalitepaiement_new' : 'app_modalitepaiement_index';
            if ($nextAction) {
                $this->addFlash('message', 'Enregistrement avec succès.');
            }
            return $this->redirectToRoute($nextAction);
        }
        $response = new Response(null, $form->isSubmitted() ? 422 : 200);

        return $this->render('modalitepaiement/new.html.twig', [
        'modalitepaiement' => $modalitepaiement,
        'form' => $form,
        'titles'=>'GESTION MODALITE PAIEMENT',
        'response' => $response,
        ], $response);
    }

    #[Route('/{id}', name: 'app_modalitepaiement_show', methods: ['GET'])]
    public function show(Modalitepaiement $modalitepaiement): Response
    {
        return $this->render('modalitepaiement/show.html.twig', [
            'modalitepaiement' => $modalitepaiement,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_modalitepaiement_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Modalitepaiement $modalitepaiement, EntityManagerInterface $entityManager): Response
    {
        if($this->denyAccessUnlessGranted("ROLE_USER","Authentification", "Veuillez vous connecté SVP !!!")){
            return $this->redirectToRoute("app_login");
        };
        $form = $this->createForm(ModalitepaiementType::class, $modalitepaiement);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $modalitepaiement->setUpdatedAt(new \DateTime("now"));
            $modalitepaiement->setUpdatedBy($this->getUser()->getId());
            $entityManager->flush();
            $this->addFlash(
                'success',
                'Modification effectuée avec succès'
            );
            return $this->redirectToRoute('app_modalitepaiement_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('modalitepaiement/edit.html.twig', [
            'modalitepaiement' => $modalitepaiement,
            'form' => $form,
            'titles'=>'GESTION MODALITE PAIEMENT',
        ]);
    }

    #[Route('/delete', name: 'app_modalitepaiement_delete', methods: ['POST'])]
    public function delete(Request $request, ModalitepaiementRepository $modalitepaiementRepository, EntityManagerInterface $em): Response
    {

        $id = $request->request->get('id-delete');
        $liste = $modalitepaiementRepository->find($id);
        $liste->setDeletedAt(new \DateTime("now"));
        $liste->setDeletedBy($this->getUser()->getId());
        $em->flush();

        $this->addFlash(
            'success',
            'Suppression effectuée avec succès'
        );
        return $this->redirectToRoute('app_modalitepaiement_index', [], Response::HTTP_SEE_OTHER);
    }
}
