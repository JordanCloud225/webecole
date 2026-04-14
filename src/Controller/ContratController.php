<?php

namespace App\Controller;

use App\Entity\Contrat;
use App\Form\ContratType;
use App\Repository\ContratRepository;
use App\Repository\EtudiantRepository;
use App\Repository\InscriptionRepository;
use App\Repository\PaiementRepository;
use App\Repository\SiteiuaRepository;
use DateTime;
use Doctrine\ORM\EntityManagerInterface;
use Exception;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\Normalizer\ObjectNormalizer;
use Symfony\Component\Serializer\Serializer;
use Symfony\Component\Serializer\Mapping\Factory\ClassMetadataFactory;
use Symfony\Component\Serializer\Mapping\Loader\AttributeLoader;
use Symfony\Component\Serializer\Normalizer\AbstractNormalizer;
use Symfony\Component\Serializer\Normalizer\AbstractObjectNormalizer;

#[Route('/contrat')]

class ContratController extends AbstractController
{
    #[Route('/', name: 'app_contrat_index')]
    public function index(ContratRepository $contratRepository): Response
    {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');
        $ids = $this->getUser()->getSiteiua();
        $contrat = $contratRepository->findBy(['deletedAt' => NULL, 'siteiua' => $ids]);
        return $this->render('contrat/index.html.twig', [
            'titles' => 'Index Contrat',
            'contrat' => $contrat
        ]);
    }
    #[Route('/lister', name: 'contrat_lister', methods: ['GET'])]
    public function getListeGroupclass(Request $request, ContratRepository $contratRepository): Response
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

        $liste = $contratRepository->getListeGroupclass($critere, 'DESC',$limit,$offset);
        $countliste = $contratRepository->getListeGroupclass($critere, 'DESC');

        $data['recordsTotal']= count($liste);
        $data['recordsFiltered'] = count($countliste);
        //Serialisation
        $classMetadataFactory = new ClassMetadataFactory(new AttributeLoader());
        $normalizer = new ObjectNormalizer($classMetadataFactory);
        $serializer = new Serializer([$normalizer]);
        $data["data"] = $serializer->normalize($liste, null, ['groups' => 'show:liste']);

        return $this->json($data,200, ["Content-Type" => "application/json"]);
    }
    #[Route('/create', name: 'app_contrat_create')]
    public function create(Request $request, EntityManagerInterface $entitymanager): Response
    {
        $contrat = new Contrat();
        $ids = $this->getUser()->getSiteiua()->getId();

        $form = $this->createForm(ContratType::class, $contrat,['ids' => $ids]);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $action = $request->request->get('action');
            if ($action == "save") {
                $contrat->setSiteiua($ids);
                $contrat->setCreatedAt(new \DateTime("now"));
                $contrat->setCreatedBy($this->getUser()->getId());
                $entitymanager->persist($contrat);
                $entitymanager->flush();
                $this->addFlash(
                    'success',
                    'Enregistrement effectuée avec succès'
                );
                return $this->redirectToRoute('app_contrat_index', [], Response::HTTP_SEE_OTHER);
            } elseif ($action == "saveAndAdd") {
                $ids = $this->getUser()->getSiteiua()->getId();
                $contrat->setSiteiua($ids);
                $contrat->setCreatedAt(new \DateTime("now"));
                $contrat->setCreatedBy($this->getUser()->getId());
                $entitymanager->persist($contrat);
                $entitymanager->flush();
                $this->addFlash(
                    'success',
                    'Enregistrement effectuée avec succès'
                );
                return $this->redirectToRoute('app_contrat_create', [], Response::HTTP_SEE_OTHER);
            }            
            
        }
        return $this->render('contrat/create.html.twig', [
            'titles' => 'Nouveau Contrat',
            'form' => $form
        ]);
    }
    #[Route('/{id}/edit', name: 'app_contrat_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Contrat $contrat, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(ContratType::class, $contrat);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            //Recuperation du site
            $siteiua = $this->getUser()->getSiteiua();
            $contrat->setSiteiua($siteiua->getId());
            $contrat->setCreatedAt(new \DateTime('now'));
            $contrat->setUpdatedAt(new \DateTime('now'));
            $entityManager->flush();
            $this->addFlash('message', 'Enregistrement avec succès.');
            return $this->redirectToRoute('app_contrat_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('etudiant/edit.html.twig', [
            'etudiant' => $contrat,
            'form' => $form,
            'titles'=>'GESTION DES ETUDIANTS',
        ]);
    }

    #[Route('/delete', name: 'app_contrat_delete', methods: ['POST'])]
    public function delete(Request $request, ContratRepository $contratRepository, EntityManagerInterface $entityManager): Response
    {
        $id = $request->request->get('id-delete');
        $liste = $contratRepository->find($id);
        $liste->setDeletedAt(new \DateTime("now"));
        $liste->setDeletedBy($this->getUser()->getId());
        $entityManager->flush();

        $this->addFlash(
            'success',
            'Suppression effectuée avec succès'
        );
        return $this->redirectToRoute('app_contrat_index', [], Response::HTTP_SEE_OTHER);
    }
    #[Route('/verify_students_contrat', name: 'verify_student_contrat', methods: ['POST','GET'])]
    public function verifyStudentEtudiants(Request $request,EtudiantRepository $etudiantRepository)
    {
        $matricule = $request->request->get('mat');
        // Supposons que vous ayez un service ou un repository pour récupérer l'étudiant
        $etudiant = $etudiantRepository->findOneBy(['matetud' => $matricule]);
        $data = ['code'=>1, 'message'=>'Bien recuperer'];
        if(empty($etudiant)){
            $data = ['code'=>3, 'message'=>"Cet étudiant n'existe pas"];
        }else if ($etudiant){
            $nom = $etudiant->getNometud();
            $prenom = $etudiant->getPrenometud();
            $dates = $etudiant->getDatenaiss();
            $cel = $etudiant->getContactetudiant();
            $data = ['code'=>2, 'message'=>'Information bien recuperer'];
            $data['nom']           = $nom;
            $data['prenom']        = $prenom;
            $data['date']        = $dates;
            $data['cel']        = $cel;
        }
        return $this->json($data,200,["Content-Type"=>"application/json"]);
    }
    #[Route('/verify_entreprise_contrat', name: 'verify_building_contrat', methods: ['POST','GET'])]
    public function verifySiteiuaEtudiants(Request $request,SiteiuaRepository $siteiuaRepository)
    {
        $designation = $request->request->get('lib');
        // Supposons que vous ayez un service ou un repository pour récupérer l'étudiant
        $site = $siteiuaRepository->findOneBy(['designation' => $designation]);
        $data = ['code'=>1, 'message'=>'Bien recuperer'];
        if(empty($site)){
            $data = ['code'=>3, 'message'=>"cette entreprise n'existe pas dans notre base de donnée"];
        }else if ($site){
            $adresse = $site->getAdresse();
            $nomresp = $site->getNomdirecteur();
            $telsite = $site->getTelsite();
            $celresp = $site->getTeldirecteur();
            $data = ['code'=>2, 'message'=>'Information bien recuperer'];
            $data['adresse']        = $adresse;
            $data['nomresp']        = $nomresp;
            $data['telsite']        = $telsite;
            $data['celresp']        = $celresp;
        }
        return $this->json($data,200,["Content-Type"=>"application/json"]);
    }
}
