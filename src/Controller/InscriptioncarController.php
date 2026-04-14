<?php

namespace App\Controller;

use App\Entity\Inscriptioncar;
use App\Form\InscriptioncarType;
use App\Repository\EtudiantRepository;
use App\Repository\InscriptioncarRepository;
use App\Repository\InscriptionRepository;
use App\Repository\PaiementRepository;
use DateTime;
use Doctrine\ORM\EntityManagerInterface;
use Exception;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\Mapping\Factory\ClassMetadataFactory;
use Symfony\Component\Serializer\Mapping\Loader\AttributeLoader;
use Symfony\Component\Serializer\Normalizer\AbstractNormalizer;
use Symfony\Component\Serializer\Normalizer\AbstractObjectNormalizer;
use Symfony\Component\Serializer\Normalizer\ObjectNormalizer;
use Symfony\Component\Serializer\Serializer;

#[Route('/inscriptioncar')]
class InscriptioncarController extends AbstractController
{
    #[Route('/', name: 'app_inscriptioncar')]
    public function index(InscriptioncarRepository $inscriptioncarRepository): Response
    {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');
        $ids = $this->getUser()->getSiteiua()->getId();
        $inscriptioncar = $inscriptioncarRepository->findBy(["deletedAt" => NULL, 'siteiua' => $ids]);
        return $this->render('inscriptioncar/index.html.twig', [
            'titles' => 'Inscription car liste',
            'inscriptioncar' => $inscriptioncar
        ]);
    }
    #[Route('/create', name: 'app_inscriptioncar_create')]
    public function create(Request $request, EntityManagerInterface $entityManager): Response
    {
        $inscriptioncar = new Inscriptioncar();
        $form = $this->createForm(InscriptioncarType::class, $inscriptioncar);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $objannee = $form->get('anneescolaire')->getData();
            $annee = $objannee->getLibelleannee();
            $nom = $form->get('nometud')->getData();
            $prenom = $form->get('prenometud')->getData();
            $objetudiant = $form->get('matetud')->getData();
            $matetud = $objetudiant->getMatetud();
            $objmodalite = $form->get('commune')->getData();
            $modalite = $objmodalite->getCodemodalitesotra();
            $objtrajet = $form->get('ligne')->getData();
            $ligne = $objtrajet->getLibelle();
            $dates = $form->get('dateinscription')->getData();
            $mois = $dates->format('m');
            $ids = $this->getUser()->getSiteiua()->getId();
            $inscriptioncar->setSiteiua($ids);
            $inscriptioncar->setMois($mois);
            $inscriptioncar->setAnneescolaire($annee);
            $inscriptioncar->setMatetud($matetud);
            $inscriptioncar->setModalitesotra($modalite);
            $inscriptioncar->setLignecar($ligne);
            $inscriptioncar->setNometud($nom);
            $inscriptioncar->setPrenometud($prenom);
            $entityManager->persist($inscriptioncar);
            $entityManager->flush();

            return $this->redirectToRoute('app_inscriptioncar', [], Response::HTTP_SEE_OTHER);

        }
        return $this->render('inscriptioncar/create.html.twig', [
            'titles' => 'Nouvel inscription car',
            'form' => $form
        ]);
    }
    #[Route('/{id}/edit', name: 'app_inscriptioncar_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Inscriptioncar $inscriptioncar, EntityManagerInterface $entityManager): Response {
        $form = $this->createForm(InscriptioncarType::class, $inscriptioncar);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $user = $this->getUser();
            $inscriptioncar->setUpdatedBy($this->getUser()->getId());

            $inscriptioncar->setUpdatedAt(new DateTime("now"));
            $this->addFlash('message', 'Modification avec succès');
            $entityManager->flush();

            return $this->redirectToRoute('app_mois_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('inscriptioncar/create.html.twig', [
                    'inscriptioncar' => $inscriptioncar,
                    'form' => $form,
            'titles'=>'GESTION MOIS',
        ]);
    }

    #[Route('/{id}', name: 'app_inscriptioncar_delete', methods: ['POST'])]
    public function delete(Request $request, Inscriptioncar $inscriptioncar, EntityManagerInterface $entityManager): Response {
        if ($this->isCsrfTokenValid('delete' . $inscriptioncar->getId(), $request->getPayload()->get('_token'))) {
            $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');
           // $mois->setDeletedFromIp($this->GetIp());
            $inscriptioncar->setDeletedAt(new DateTime("now"));
            $inscriptioncar->setDeletedBy($this->getUser()->getId());
            $this->addFlash('message', 'Supression avec succès');
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_mois_index', [], Response::HTTP_SEE_OTHER);
    }
    #[Route('/verification_etudiant', name: 'verification__etudiant', methods: ['GET'])]
    public function verifyStudent(Request $request, EtudiantRepository $etudiantRepository, PaiementRepository $paiementRepository, InscriptionRepository $inscriptionRepository)
    {
        $mat = $request->request->get('mat');
        $data = ['code' => 1, 'message' => 'Bien recuperer'];
        $data['data'] = '';
        try {
            $resultat =  $etudiantRepository->findBy(['matetud' => $mat]);
            // dd($mat);
            $listepaiementmat = $paiementRepository->findBy(['matetud' => $mat, 'deletedAt' => NULL]);
            $listeinscription = $inscriptionRepository->findBy(['matetud' => $mat, 'deletedAt' => NULL]);
            $cumulverspaye   = 0;
            $cumulversscol   = 0;
            $montanterieur   = 0;
            $nom = '';
            $prenom = '';
            foreach ($listepaiementmat as $liste) {
                $cumulverspaye += $liste->getMontantverse();
            }
            foreach ($listeinscription as $listes) {
                $cumulversscol += $listes->getMontant();
            }

            $montanterieur = $cumulversscol - $cumulverspaye;

            if (!$resultat) {
                $data = ['code' => 3, 'message' => "Cet étudiant n'existe pas"];
            }
            foreach ($resultat as $resultats) {
                $nom = $resultats->getNometud();
                $prenom = $resultats->getPrenometud();
            }


            $data['montanterieur'] = $montanterieur;
            $data['nom']           = $nom;
            $data['prenom']        = $prenom;

            $classMetadataFactory = new ClassMetadataFactory(new AttributeLoader());
            $normalizer = new ObjectNormalizer($classMetadataFactory);
            $serializer = new Serializer([$normalizer]);
            $data["data"] = $serializer->normalize(
                $resultat,
                null,
                [
                    AbstractObjectNormalizer::ENABLE_MAX_DEPTH => true,
                    AbstractNormalizer::GROUPS => "show:liste",
                    AbstractNormalizer::CIRCULAR_REFERENCE_LIMIT => 2,
                    AbstractObjectNormalizer::PRESERVE_EMPTY_OBJECTS,
                    AbstractObjectNormalizer::SKIP_NULL_VALUES,

                ]
            );
        } catch (Exception $ex) {
            $data = ['code' => 3, 'message' => $ex->getMessage()];
        }
        return $this->json($data, 200, ["Content-Type" => "application/json"]);
    }
    #[Route('/lister', name: 'inscriptioncar_lister', methods: ['GET'])]
    public function getListe(Request $request, InscriptioncarRepository $inscriptioncarRepository): Response
    {


        $limit       = $request->query->get("length");
        $offset      = $request->query->get("start");
        $draw        = $request->query->get("draw");
        $searchValue = $request->query->all("search");
        $search      = $searchValue['value'];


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
        $liste = $inscriptioncarRepository->getListeInscription($critere, 'DESC',$limit,$offset);
        $countliste = $inscriptioncarRepository->getListeInscription($critere, 'DESC');

        $data['recordsTotal']= count($liste);
        $data['recordsFiltered'] = count($countliste);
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
                    'dateinscription' => $dateCallback

                ],
            ]);

        return $this->json($data,200, ["Content-Type" => "application/json"]);
    }
}
