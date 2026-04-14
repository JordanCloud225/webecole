<?php

namespace App\Controller;

use App\Entity\Anneescolaire;
use App\Form\AnneescolaireType;
use App\Repository\AnneescolaireRepository;
use App\Repository\InscriptionRepository;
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
#[Route('/anneescolaire')]
class AnneescolaireController extends AbstractController
{
    #[Route('/', name: 'app_anneescolaire_index', methods: ['GET'])]
    public function index(AnneescolaireRepository $anneescolaireRepository): Response
    {
        if($this->denyAccessUnlessGranted("ROLE_USER","Authentification", "Veuillez vous connecté SVP !!!")){
            return $this->redirectToRoute("app_login");
        };
        return $this->render('anneescolaire/index.html.twig', [
            'titles' => 'Gestion Année scolaire',
        ]);
    }

    #[Route('/lister', name: 'anneescolaire_lister', methods: ['GET'])]
    public function getListeAnneescolaire(Request $request, AnneescolaireRepository $anneescolaireRepository): Response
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

        $liste = $anneescolaireRepository->getListeAnneescolaire($critere, 'DESC',$limit,$offset);
        $countliste = $anneescolaireRepository->getListeAnneescolaire($critere, 'DESC');

        $data['recordsTotal']= count($liste);
        $data['recordsFiltered'] = count($countliste);
        //Serialisation
        $classMetadataFactory = new ClassMetadataFactory(new AttributeLoader());
        $normalizer = new ObjectNormalizer($classMetadataFactory);
        $serializer = new Serializer([$normalizer]);
        $data["data"] = $serializer->normalize($liste, null, ['groups' => 'show:liste']);

        return $this->json($data,200, ["Content-Type" => "application/json"]);
    }
    
    #[Route('/new', name: 'app_anneescolaire_new', methods: ['GET', 'POST'])]
    #[Route('/{id}/edit', name: 'app_anneescolaire_edit', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager,?Anneescolaire $anneescolaire): Response
    {
        $route = $request->attributes->get('_route');

        if($route == 'app_anneescolaire_edit'){
            $form = $this->createForm(AnneescolaireType::class, $anneescolaire);
        }else{
            $anneescolaire = new Anneescolaire();
            $form = $this->createForm(AnneescolaireType::class, $anneescolaire);
        }

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            if($route == 'app_anneescolaire_new'){

                $anneescolaire->setCreatedAt(new \DateTime("now"));
                $anneescolaire->setCreatedBy($this->getUser()->getId());
                $anneescolaire->setUpdatedAt(new \DateTime("now"));
                $anneescolaire->setUpdatedBy($this->getUser()->getId());
                $entityManager->persist($anneescolaire);

            }else{

                $anneescolaire->setUpdatedAt(new \DateTime("now"));
                $anneescolaire->setUpdatedBy($this->getUser()->getId());
            }

            $entityManager->flush();

            $nextAction = $form->get('saveAndAdd')->isClicked() ? 'app_anneescolaire_new' : 'app_anneescolaire_index';
            if ($nextAction) {
                $this->addFlash('success', 'Enregistrement avec succès.');
            }
            return $this->redirectToRoute($nextAction);
        }
        $response = new Response(null, $form->isSubmitted() ? 422 : 200);

        return $this->render('anneescolaire/new.html.twig', [
        'anneescolaire' => $anneescolaire,
        'form' => $form,
         'titles' => 'Gestion Année scolaire',
        'response' => $response,
        ], $response);
    }
    #[Route('/delete', name: 'app_anneescolaire_delete', methods: ['POST'])]
    public function delete(Request $request, AnneescolaireRepository $anneescolaireRepository, EntityManagerInterface $em): Response
    {

        $id = $request->request->get('id-delete');
        $liste = $anneescolaireRepository->find($id);
        $liste->setDeletedAt(new \DateTime("now"));
        $liste->setDeletedBy($this->getUser()->getId());
        $em->flush();

        $this->addFlash(
            'success',
            'Suppression effectuée avec succès'
        );
        return $this->redirectToRoute('app_anneescolaire_index', [], Response::HTTP_SEE_OTHER);
    }
    #[Route('/select_matetud', name:'app_filtre_annee_matetud', methods:['POST','GET'])]
    public function FiltreClasseParAnnee(Request $request, InscriptionRepository $inscriptionRepository)
    {
        $idannee = $request->request->get('ans');
        $ids = $this->getUser()->getSiteiua()->getId();
        $inscription = $inscriptionRepository->findBy(['anneescolaires' => $idannee, 'siteiua' => $ids]);
        if (!$inscription) {
            $data = ['code' => 1, 'message' => 'matricule non récupérée'];
        } else {
            foreach ($inscription as $inscriptions) {
                $matetud[] = $inscriptions->getMatetud();
                $matetud = array_unique($matetud);
            }
            $data = [
                'code' => 2,
                'message' => 'Informations bien prises',
                'matetud' => $matetud,
            ];
        }

        return $this->json($data);
    }
}
