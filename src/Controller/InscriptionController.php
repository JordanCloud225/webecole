<?php

namespace App\Controller;

use App\Entity\Inscription;
use App\Form\InscriptionType;
use App\Repository\AnneescolaireRepository;
use App\Repository\EtudiantRepository;
use App\Repository\FiliereRepository;
use App\Repository\GroupclassRepository;
use App\Repository\InscriptionRepository;
use App\Repository\ModaliteRepository;
use App\Repository\NiveauRepository;
use App\Repository\PaiementRepository;
use App\Repository\ScolariteRepository;
use App\Service\NumberToString;
use Doctrine\ORM\EntityManagerInterface;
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
use Symfony\Component\Serializer\Context\Normalizer\ObjectNormalizerContextBuilder;

#[Route('/inscription')]
class InscriptionController extends AbstractController
{
    protected $entityManager;
    protected $inscriptionRepository;
    protected $modaliteRepository;
    protected $anneescolaireRepository;
    protected $etudiantRepository;
    protected $groupclassRepository;
    protected $filiereRepository;
    protected $niveauRepository;
    public function __construct(EntityManagerInterface $entityManager,
                                InscriptionRepository $inscriptionRepository,
                                ModaliteRepository $modaliteRepository,
                                AnneescolaireRepository $anneescolaireRepository,
                                EtudiantRepository $etudiantRepository,
                                GroupclassRepository $groupclassRepository,
                                FiliereRepository $filiereRepository, NiveauRepository $niveauRepository) {
        $this->em             = $entityManager;
        $this->inscription    = $inscriptionRepository;
        $this->modalite       = $modaliteRepository;
        $this->anneescolaire  = $anneescolaireRepository;
        $this->etudiant       = $etudiantRepository;
        $this->groupeclass    = $groupclassRepository;
        $this->filiere        = $filiereRepository;
        $this->niveau         = $niveauRepository;
    }

    #[Route('/', name: 'app_inscription_index', methods: ['GET'])]
    public function index(): Response
    {
        return $this->render('inscription/index.html.twig', [
            'titles' => 'GESTION DES INSCRIPTIONS',
        ]);
    }
    #[Route('/lister', name: 'inscription_lister', methods: ['GET'])]
    public function getListe(Request $request): Response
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

        $liste = $this->inscription->getListeInscription($critere, 'DESC',$limit,$offset);
        $countliste = $this->inscription->getListeInscription($critere, 'DESC');

        $data['recordsTotal']= count($liste);
        $data['recordsFiltered'] = count($countliste);
        //Serialisation
        $dateCallback = function ($innerObject, $outerObject, string $attributeName, ?string $format = null, array $context = []) {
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

    #[Route('/new', name: 'app_inscription_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $inscription = new Inscription();
        $inscription->setDateinscription(new \DateTime('now'));
        $datedujour = new \DateTime('now');
        $codemodalite = '';
        $ids = $this->getUser()->getSiteiua()->getId();
       // recuperer la modalite
        $listemodalite =  $this->modalite->findModalite($datedujour);
        foreach ($listemodalite as $modalite){
            $codemodalite = $modalite->getCodemodalite();
        }

        $form = $this->createForm(InscriptionType::class, $inscription,['codemodalite'=>$codemodalite, 'ids' => $ids]);

        if ($request->isMethod('POST')) {
            $form->handleRequest($request);
            if ($form->isSubmitted() && $form->isValid()) {

                 //Recuperation du site
                $siteiua = $this->getUser()->getSiteiua();

                $codedepart = $form->get('codedepart')->getData();
                $montclient = $form->get('montant')->getData();
                $myclass = new NumberToString();
                $codemtlettre = $myclass->getString($montclient);;

                //recuperation de classe annee
                $matricule = $form->get('etudiants')->getData();
                //recuperation filiere
                $codefiliere =  $form->get('filieres')->getData();
                //  foreach ($filieres as $items){
                $departement = $codefiliere->getLibdepartement();
                $faculte = $codefiliere->getFaculte();
                //    }
                //  $filieres =  $this->filiere->findBy(['codefiliere'=>$codefiliere]);
                $departement = '';
                $faculte = '';
                $codegroupe   = $form->get('codegroupclass')->getData();
                $codemodalite = $form->get('modalites')->getData();
                $codecompte = '411'.$codedepart;
                $inscription->setSiteiua($ids);
                $inscription->setCodecpteinscription('706110');
                $inscription->setMatetud($matricule->getMatetud());
                $inscription->setModalites($codemodalite->getCodemodalite());
                $inscription->setFiliere($codefiliere->getCodefiliere());
                $inscription->setMtlettre($codemtlettre);
                $inscription->setCodegroupclass($codegroupe->getCodegrclass());
                $inscription->setDepartement($departement);
                $inscription->setFaculte($faculte);
                $inscription->setCodecptescolaire('706120');
                $inscription->setCompteclient(trim($codecompte));
                $inscription->setMtclient($montclient);
                $inscription->setCreatedAt(new \DateTime('now'));
                $inscription->setUpdatedAt(new \DateTime('now'));
                $inscription->setCreatedBy($this->getUser()->getid());
                $inscription->setUpdatedBy($this->getUser()->getid());
                $em->persist($inscription);
                $em->flush();

                $this->addFlash('success', 'Enregistrement avec succès.');
                return $this->redirectToRoute('app_inscription_index', [], Response::HTTP_SEE_OTHER);
            }
        }


        return $this->render('inscription/new.html.twig', [
            'inscription' => $inscription,
            'form' => $form,
            'titles' => 'GESTION DES INSCRIPTIONS',
        ]);
    }
    #[Route('/{id}/edit', name: 'app_inscription_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Inscription $inscription): Response
    {
        $modalitetext = $inscription->getModalites();
        $codegroupe   = $inscription->getCodegroupclass();
        $modalitees   = $this->modalite->findOneByCodemodalite($modalitetext);
        $groupe       = $this->groupeclass->findOneByCodegrclass($codegroupe);
        $datedujour = new \DateTime('now');
        $codemodalite = '';

        // recuperer la modalite
        $listemodalite =  $this->modalite->findModalite($datedujour);
        foreach ($listemodalite as $modalite){
            $codemodalite = $modalite->getCodemodalite();

        }
        $form = $this->createForm(InscriptionType::class, $inscription,['codemodalite'=>$codemodalite]);

        if ($request->isMethod('POST')) {
            $form->handleRequest($request);
            if ($form->isSubmitted() && $form->isValid()) {
                //Recuperation du site
                $siteiua = $this->getUser()->getSiteiua();

                $codedepart = $form->get('codedepart')->getData();
                $montclient = $form->get('montant')->getData();
                $myclass = new NumberToString();
                $codemtlettre = $myclass->getString($montclient);;

                //recuperation de classe annee
                $matricule = $form->get('etudiants')->getData();
                //recuperation filiere
                $codefiliere =  $form->get('filieres')->getData();
                //  foreach ($filieres as $items){
                $departement = $codefiliere->getLibdepartement();
                $faculte = $codefiliere->getFaculte();
                //    }
//                $filieres =  $this->filiere->findBy(['codefiliere'=>$codefiliere]);
                $departement = '';
                $faculte = '';
                $codegroupe   = $form->get('codegroupclass')->getData();
                $codemodalite = $form->get('modalites')->getData();

                $codecompte = '411'.$codedepart;
                $inscription->setSiteiua($siteiua->getId());
                $inscription->setCodecpteinscription('706110');
                $inscription->setMatetud($matricule->getMatetud());
                $inscription->setModalites($codemodalite->getCodemodalite());
                $inscription->setFiliere($codefiliere->getCodefiliere());
                $inscription->setMtlettre($codemtlettre);
                $inscription->setCodegroupclass($codegroupe->getCodegrclass());
                $inscription->setDepartement($departement);
                $inscription->setFaculte($faculte);
                $inscription->setCodecptescolaire('706120');
                $inscription->setCompteclient(trim($codecompte));
                $inscription->setMtclient($montclient);
                $inscription->setUpdatedAt(new \DateTime('now'));
                $inscription->setUpdatedBy($this->getUser()->getid());
                $this->em->flush();

                $this->addFlash('success', 'Enregistrement avec succès.');
                return $this->redirectToRoute('app_inscription_index', [], Response::HTTP_SEE_OTHER);
            }
        }else{
            $form->get('codegroupclass')->setData($groupe);
            $form->get('modalites')->setData($modalitees);
     //       $form->get('modalitetext')->setData($modalitetext);

        }

        return $this->render('inscription/edit.html.twig', [
            'inscription' => $inscription,
            'form' => $form,
            'titles' => 'GESTION DES INSCRIPTIONS',
        ]);
    }

    #[Route('/delete', name: 'app_inscription_delete', methods: ['POST'])]
    public function delete(Request $request,InscriptionRepository $inscriptionRepository, EntityManagerInterface $entityManager): Response
    {
        $id = $request->request->get('id-delete');
        $liste = $inscriptionRepository->find($id);
        $liste->setDeletedAt(new \DateTime("now"));
        $liste->setDeletedBy($this->getUser()->getId());
        $entityManager->flush();

        $this->addFlash(
            'success',
            'Suppression effectuée avec succès'
        );
        return $this->redirectToRoute('app_inscription_index', [], Response::HTTP_SEE_OTHER);
    }
    #[Route('/verify_student', name: 'verify_student_etudiant', methods: ['POST'])]
    public function verifyStudent(Request $request, EtudiantRepository $etudiantRepository, PaiementRepository $paiementRepository, InscriptionRepository $inscriptionRepository){
        $mat = $request->request->get('mat');
        $data = ['code'=>1, 'message'=>'Bien recuperer'];
        $data['data'] = '';
        try {
           $resultat         =  $etudiantRepository->findOneByMatetud($mat);
           $listepaiementmat = $paiementRepository->findBy(['matetud'=>$mat,'deletedAt'=>NULL]);
           $listeinscription = $inscriptionRepository->findBy(['matetud'=>$mat,'deletedAt'=>NULL]);
            $cumulverspaye   = 0;
            $cumulversscol   = 0;
            $montanterieur   = 0;
            $nom = '';
            $prenom = '';
           foreach ($listepaiementmat as $liste){
               $cumulverspaye += $liste->getMontantverse();
           }
            foreach ($listeinscription as $listes){
                $cumulversscol += $listes->getMontant();
            }

            $montanterieur = $cumulversscol - $cumulverspaye;

           if(!$resultat){
               $data = ['code'=>3, 'message'=>"Cet étudiant n'existe pas"];
           }else{
               if($resultat->isInscrire() == false){
                   if($montanterieur > 0){
                       $data = ['code'=>3, 'message'=>"Veuillez consulter la comptabilité, Nous regrettons de ne pouvoir vous inscrire"];
                   }

               }
           }

               $nom = $resultat->getNometud();
               $prenom = $resultat->getPrenometud();

            $data['montanterieur'] = $montanterieur;
            $data['nom']           = $nom;
            $data['prenom']        = $prenom;

            $classMetadataFactory = new ClassMetadataFactory(new AttributeLoader());
            $normalizer = new ObjectNormalizer($classMetadataFactory);
            $serializer = new Serializer([$normalizer]);
            $data["data"] = $serializer->normalize($resultat, null,
                [
                    AbstractObjectNormalizer::ENABLE_MAX_DEPTH => true,
                    AbstractNormalizer::GROUPS=>"show:liste",
                    AbstractNormalizer::CIRCULAR_REFERENCE_LIMIT=>2,
                    AbstractObjectNormalizer::PRESERVE_EMPTY_OBJECTS,
                    AbstractObjectNormalizer::SKIP_NULL_VALUES,

                ]);
        }catch(Exception $ex){
            $data = ['code'=>3, 'message'=>$ex->getMessage()];
        }
        return $this->json($data,200,["Content-Type"=>"application/json"]);
    }
    #[Route('/groupfiliere', name: 'get_group_filiere', methods: ['POST'])]
    public function getFiliereCode(Request $request, ScolariteRepository $scolariteRepository, AnneescolaireRepository $anneescolaireRepository,NiveauRepository $niveauRepository)
    {
        $data         = $request->toArray();
        $niveau       = $data['niveau'];
        $annee        = $data['annee'];

        $objannee   = $anneescolaireRepository->find($annee);
        $listeannee   = $objannee->getId();

        $objniveau  = $niveauRepository->findOneByLibelleniveau($niveau);
        $listeniveau  = $objniveau->getId();

        $liste       = $scolariteRepository->findBy(['anneescolaire'=>$listeannee, 'codeniveau'=>$listeniveau]);
        $context = (new ObjectNormalizerContextBuilder())
            ->withGroups('show:liste')
            ->toArray();

     //   $data['rows'] = $liste;

        return $this->json( $liste,200,["Content-Type"=>"application/json"], $context);

    }
    #[Route('/groupclass', name: 'get_group_class', methods: ['POST'])]
    public function getGroupCode(Request $request,ScolariteRepository $scolariteRepository, AnneescolaireRepository $anneescolaireRepository, NiveauRepository $niveauRepository, FiliereRepository $filiereRepository, GroupclassRepository $groupclassRepository)
    {
        $data           = $request->toArray();
        $filiere        = $data['filiere'];
        $niveau         = $data['niveau'];
        $annee          = $data['annee'];
        $objannee     = $anneescolaireRepository->find($annee);
        $listeannee     = $objannee->getId();
        $objniveau    = $niveauRepository->findOneBy($niveau);
        $listeniveau    = $objniveau->getId();;
        $objfiliere   = $filiereRepository->findOneBy($filiere);
        $listefiliere   = $objfiliere->getId();

        $codecompte     = $objfiliere->getCodecompte();
        $listegroupe    = $groupclassRepository->findBy(['codecompte'=>$codecompte]);

        $datedujour = new \DateTime('now');
        $codemodalite = '';
        $idmodalite = 0;
        $data = [];
        //recuperer la modalite
        $listemodalite = $this->modalite->findModalite($datedujour);
        foreach ($listemodalite as $modalite){
            $codemodalite = $modalite->getCodemodalite();
            $idmodalite = $modalite->getId();
        }
        $data['modalite']   = $codemodalite;
        $data['idmodalite'] = $idmodalite;
        $data['codecompte'] = $codecompte;
        $liste       = $scolariteRepository->findBy(['anneescolaire'=>$listeannee, 'codeniveau'=>$listeniveau]);
        $listescolarite = $scolariteRepository->findBy(['anneescolaire'=>$listeannee, 'codeniveau'=>$listeniveau, 'filiere'=>$listefiliere]);

        foreach ($listescolarite as $item){
            $data['mont1']  =  $item->getScolarite1();
            $data['mont2']  =  $item->getScolarite2();
            $data['mont3']  =  $item->getScolarite3();
            $data['mont4']  =  $item->getScolarite4();
            $data['mont5']  =  $item->getScolarite5();
            $data['mont6']  =  $item->getScolarite6();
            $data['mont7']  =  $item->getScolarite7();
            $data['mont8']  =  $item->getScolarite8();
            $data['frais1'] =  $item->getFraisinscription1();
            $data['frais2'] =  $item->getFraisinscription2();
            $data['fraisdivers'] =  $item->getFraisdivers();


        }
//        $context = (new ObjectNormalizerContextBuilder())
//            ->withGroups('show:liste')
//            ->toArray();

        $classMetadataFactory = new ClassMetadataFactory(new AttributeLoader());
        $normalizer = new ObjectNormalizer($classMetadataFactory);
        $serializer = new Serializer([$normalizer]);
        $data["rows"] = $serializer->normalize($listegroupe, null,
            [
                AbstractObjectNormalizer::ENABLE_MAX_DEPTH => true,
                AbstractNormalizer::GROUPS=>"show:liste",
                AbstractNormalizer::CIRCULAR_REFERENCE_LIMIT=>2,
                AbstractObjectNormalizer::PRESERVE_EMPTY_OBJECTS,
                AbstractObjectNormalizer::SKIP_NULL_VALUES,

            ]);
        return $this->json( $data,200,["Content-Type"=>"application/json"]);

    }
}
