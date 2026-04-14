<?php

namespace App\Controller;

use App\Entity\Modalitecptre;
use App\Form\ModalitecptreType;
use App\Repository\ModalitecptreRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\Normalizer\ObjectNormalizer;
use Symfony\Component\Serializer\Serializer;
use Symfony\Component\Serializer\Mapping\Factory\ClassMetadataFactory;
use Symfony\Component\Serializer\Mapping\Loader\AttributeLoader;

#[Route('/modalitecptre')]
class ModalitecptreController extends AbstractController
{
    #[Route('/', name: 'app_modalitecptre_index', methods: ['GET'])]
    public function index(ModalitecptreRepository $modalitecptreRepository): Response
    {
        $ids = $this->getUser()->getSiteiua()->getId();
        $modalite = $modalitecptreRepository->findBy(['deletedAt' => NULL, 'siteiua' => $ids]);

        return $this->render('modalitecptre/index.html.twig', [
            'modalitecptres' => $modalite,
            'titles' => 'Modalite CPTRE',
        ]);
    }

    #[Route('/new', name: 'app_modalitecptre_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $modalitecptre = new Modalitecptre();
        $form = $this->createForm(ModalitecptreType::class, $modalitecptre);
        $ids = $this->getUser()->getSiteiua()->getId();
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $modalitecptre->setCreatedAt(new \DateTime("now"));
            $modalitecptre->setCreatedBy($this->getUser()->getId());
            $modalitecptre->setSiteiua($ids);
            $entityManager->persist($modalitecptre);
            $entityManager->flush();
            $nextAction = $form->get('saveAndAdd')->isClicked() ? 'app_modalitecptre_new' : 'app_modalitecptre_index';
            if ($nextAction) {
                $this->addFlash('message', 'Enregistrement avec succès.');
            }
            return $this->redirectToRoute($nextAction);
        }
        $response = new Response(null, $form->isSubmitted() ? 422 : 200);

        return $this->render('modalitecptre/new.html.twig', [
            'modalitecptre' => $modalitecptre,
            'form' => $form,
            'response' => $response,
            'titles' => 'MODALITE CPTRE',
        ], $response);
    }

    #[Route('/{id}', name: 'app_modalitecptre_show', methods: ['GET'])]
    public function show(Modalitecptre $modalitecptre): Response
    {
        return $this->render('modalitecptre/show.html.twig', [
            'modalitecptre' => $modalitecptre,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_modalitecptre_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Modalitecptre $modalitecptre, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(ModalitecptreType::class, $modalitecptre);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_modalitecptre_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('modalitecptre/edit.html.twig', [
            'titles' => 'Modalite CPTRE',
            'modalitecptre' => $modalitecptre,
            'form' => $form,
        ]);
    }

    #[Route('/delete', name: 'app_modalitecptre_delete', methods: ['POST'])]
    public function delete(Request $request, ModalitecptreRepository $modalitecptreRepository, EntityManagerInterface $entityManager): Response
    {
        $id = $request->request->get('id-delete');
        $liste = $modalitecptreRepository->find($id);
        $liste->setDeletedAt(new \DateTime("now"));
        $liste->setDeletedBy($this->getUser()->getId());
        $entityManager->flush();

        $this->addFlash(
            'success',
            'Suppression effectuée avec succès'
        );
        return $this->redirectToRoute('app_modalitecptre_index', [], Response::HTTP_SEE_OTHER);
    }
    #[Route('/lister', name: 'modalitecptre_lister', methods: ['GET'])]
    public function getListemodalitecptre(Request $request, ModalitecptreRepository $modalitecptreRepository): Response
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

        $liste = $modalitecptreRepository->getListeModalitecptre($critere, 'DESC',$limit,$offset);
        $countliste = $modalitecptreRepository->getListeModalitecptre($critere, 'DESC');

        $data['recordsTotal']= count($liste);
        $data['recordsFiltered'] = count($countliste);
        //Serialisation
        $classMetadataFactory = new ClassMetadataFactory(new AttributeLoader());
        $normalizer = new ObjectNormalizer($classMetadataFactory);
        $serializer = new Serializer([$normalizer]);
        $data["data"] = $serializer->normalize($liste, null, ['groups' => 'show:liste']);

        return $this->json($data,200, ["Content-Type" => "application/json"]);
    }
}
