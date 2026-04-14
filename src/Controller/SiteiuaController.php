<?php

namespace App\Controller;

use App\Entity\Siteiua;
use App\Form\SiteiuaType;
use App\Repository\SiteiuaRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\Normalizer\ObjectNormalizer;
use Symfony\Component\Serializer\Serializer;
use Symfony\Component\Serializer\Mapping\Factory\ClassMetadataFactory;
use Symfony\Component\Serializer\Mapping\Loader\AttributeLoader;

final class SiteiuaController extends AbstractController
{
    #[Route('/siteiua', name: 'app_siteiua_index')]
    public function index(SiteiuaRepository $siteiuaRepository): Response
    {
        // if($this->denyAccessUnlessGranted("ROLE_ADMIN","Authentification", "Veuillez vous connecté SVP !!!")){
        //     return $this->redirectToRoute("app_login");
        // };
        $siteiua = $siteiuaRepository->findAll();
        return $this->render('siteiua/index.html.twig', [
            'titles' => 'Entreprise',
            'siteiua' => $siteiua
        ]);
    }
    #[Route('/lister', name: 'siteiua_lister', methods: ['GET'])]
    public function getListeGroupclass(Request $request, SiteiuaRepository $siteiuaRepository): Response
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

        $liste = $siteiuaRepository->getListeGroupclass($critere, 'DESC',$limit,$offset);
        $countliste = $siteiuaRepository->getListeGroupclass($critere, 'DESC');

        $data['recordsTotal']= count($liste);
        $data['recordsFiltered'] = count($countliste);
        //Serialisation
        $classMetadataFactory = new ClassMetadataFactory(new AttributeLoader());
        $normalizer = new ObjectNormalizer($classMetadataFactory);
        $serializer = new Serializer([$normalizer]);
        $data["data"] = $serializer->normalize($liste, null, ['groups' => 'show:liste']);

        return $this->json($data,200, ["Content-Type" => "application/json"]);
    }
    #[Route('/new', name: 'app_siteiua_new')]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $siteiua = new Siteiua();
        $form = $this->createForm(SiteiuaType::class,$siteiua);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $action = $request->request->get('action');
            if ($action == "save") {
                $siteiua->setCreatedAt(new \DateTime("now"));
                $siteiua->setCreatedBy($this->getUser()->getId());
                $entityManager->persist($siteiua);
                $entityManager->flush();
                $this->addFlash(
                    'success',
                    'Enregistrement effectuée avec succès'
                );
                return $this->redirectToRoute('app_siteiua_index', [], Response::HTTP_SEE_OTHER);
            } elseif ($action == "saveAndAdd") {
                $siteiua->setCreatedAt(new \DateTime("now"));
                $siteiua->setCreatedBy($this->getUser()->getId());
                $entityManager->persist($siteiua);
                $entityManager->flush();
                $this->addFlash(
                    'success',
                    'Enregistrement effectuée avec succès'
                );
                return $this->redirectToRoute('app_siteiua_new', [], Response::HTTP_SEE_OTHER);
            }
        }  
        return $this->render('siteiua/new.html.twig', [
            'siteiua' => $siteiua,
            'form' => $form,
            'titles'=>'',
            ]);
    }
    #[Route('/{id}/edit', name: 'app_siteiua_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Siteiua $siteiua, EntityManagerInterface $entityManager): Response
    {
      
        $form = $this->createForm(SiteiuaType::class, $siteiua);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $siteiua->setUpdatedAt(new \DateTime("now"));
            $siteiua->setUpdatedBy($this->getUser()->getId());
            $entityManager->flush();
            $this->addFlash(
                'success',
                'Modification effectuée avec succès'
            );
            return $this->redirectToRoute('app_siteiua_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('siteiua/edit.html.twig', [
            'typecontrat' => $siteiua,
            'form' => $form,
            'titles'=>'ENTREPRISE',
        ]);
    }

    #[Route('/delete', name: 'app_siteiua_delete', methods: ['POST'])]
    public function delete(Request $request, SiteiuaRepository $siteiuaRepository, EntityManagerInterface $em): Response
    {

        $id = $request->request->get('id-delete');
        $liste = $siteiuaRepository->find($id);
        $liste->setDeletedAt(new \DateTime("now"));
        $liste->setDeletedBy($this->getUser()->getId());
        $em->flush();

        $this->addFlash(
            'success',
            'Suppression effectuée avec succès'
        );
        return $this->redirectToRoute('app_siteiua_index', [], Response::HTTP_SEE_OTHER);
    }
}
