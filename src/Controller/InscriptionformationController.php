<?php

namespace App\Controller;

use App\Entity\Etudiant;
use App\Entity\Inscriptionformation;
use App\Form\InscriptionformationType;
use App\Form\InscriptionType;
use App\Form\ListescolariteType;
use App\Form\RelanceType;
use App\Repository\EtudiantRepository;
use App\Repository\InscriptionformationRepository;
use App\Repository\InscriptionRepository;
use App\Repository\OpdiversRepository;
use App\Repository\PaiementRepository;
use App\Service\PDFService;
use DateTime;
use Doctrine\ORM\EntityManagerInterface;
use Dompdf\Dompdf;
use Dompdf\Options;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\Mapping\Factory\ClassMetadataFactory;
use Symfony\Component\Serializer\Mapping\Loader\AttributeLoader;
use Symfony\Component\Serializer\Normalizer\ObjectNormalizer;
use Symfony\Component\Serializer\Serializer;
use Symfony\Component\Serializer\Normalizer\AbstractNormalizer;
use Symfony\Component\Serializer\Normalizer\AbstractObjectNormalizer;

#[Route('/inscriptionformation')]
class InscriptionformationController extends AbstractController
{
    private $PDFService;

    public function __construct(PDFService $PDFService)
    {
        $this->PDFService = $PDFService;
    }
    #[Route('/', name: 'app_inscriptionformation')]
    public function index(InscriptionformationRepository $inscriptionformationRepository): Response
    {
        $inscriptionformation = $inscriptionformationRepository->findBy(['deletedAt' => NULL]);

        return $this->render('inscriptionformation/index.html.twig', [
            'titles' => 'Liste des inscrits au formation',
            'inscriptionformation' => $inscriptionformation,
        ]);
    }
    #[Route('/create', name: 'app_inscriptionformation_create')]
    public function create(Request $request, EntityManagerInterface $entityManager): Response
    {
        $inscriptionformation = new Inscriptionformation();
        $form = $this->createForm(InscriptionformationType::class, $inscriptionformation);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            //recuperation de certaines donné
            $objannee = $form->get('anneescolaire')->getData();
            $objetud = $form->get('matetud')->getData();
            $annee = $objannee->getLibelleannee();
            $matetud = $objetud->getmatetud();
            $nometud = $objetud->getNometud();
            $prenometud = $objetud->getPrenometud();

            $siteiua = $this->getUser()->getSiteiua()->getId();
            $user = $this->getUser()->getId();
            $inscriptionformation->setSiteiua($siteiua);
            $type = strtoupper($form->get('type')->getData());
            $inscriptionformation->setAnneescolaire($annee);
            $inscriptionformation->setMatetud($matetud);
            $inscriptionformation->setPrenometud($prenometud);
            $inscriptionformation->setNometud($nometud);
            $inscriptionformation->setType($type);
            $inscriptionformation->setSiteiua($siteiua);
            $inscriptionformation->setCreatedAt(new DateTime("now"));
            $inscriptionformation->setCreatedBy($user);
            $entityManager->persist($inscriptionformation);
            $entityManager->flush();
            return $this->redirectToRoute('app_inscriptionformation', [], Response::HTTP_SEE_OTHER);

        }
        return $this->render('inscriptionformation/create.html.twig', [
            'inscriptionformation' => $inscriptionformation,
            'titles' => 'Nouvel inscription de formation',
            'form' =>  $form,

        ]);
    }
    #[Route('/{id}/edit', name: 'app_inscriptionformation_edit', methods: ['GET'])]
    public function edit(Request $request, Inscriptionformation $inscriptionformation, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createform(InscriptionformationType::class, $inscriptionformation);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $user = $this->getUser()->getId();
            $inscriptionformation->setUpdatedAt(new DateTime("now"));
            $inscriptionformation->setUpdatedBy($user);
            $entityManager->flush();
            return $this->redirectToRoute('app_inscriptionformation', [], Response::HTTP_SEE_OTHER);
        }
        return $this->render('inscriptionformation/edit.html.twig', [
            'inscriptionformation' => $inscriptionformation,
            'form' => $form,
            'titles' => 'Modifier une inscription de formation'
        ]);
    }
    #[Route('/lister', name: 'inscriptionformation_lister', methods: ['GET'])]
    public function getlisteInscriptionformation(Request $request, InscriptionformationRepository $inscriptionformationRepository): Response
    {

        $limit       = $request->query->get("length");
        $offset      = $request->query->get("start");
        $draw        = $request->query->get("draw");
        $searchValue = $request->query->all("search");
        $search      = $searchValue['value'];

        $data['recordsTotal'] = 0;
        $data['recordsFiltered'] = 0;
        $data['data'] = [];
        $data['draw'] = $draw + 1;

        $critere = [];

        if ($search) {
            $critere['search'] = $search;
        } else {
            $critere = [];
        }

        $liste = $inscriptionformationRepository->getlisteformation($critere, 'DESC', $limit, $offset);
        $countliste = $inscriptionformationRepository->getlisteformation($critere, 'DESC');


        $data['recordsTotal'] = count($liste);
        $data['recordsFiltered'] = count($countliste);
        //Serialisation
        $dateCallback = function ($innerObject, $outerObject, string $attributeName, string $format = null, array $context = []) {
            return $innerObject instanceof \DateTime ? $innerObject->format('d-m-Y') : '';
        };
        $classMetadataFactory = new ClassMetadataFactory(new AttributeLoader());
        $normalizer = new ObjectNormalizer($classMetadataFactory);
        $serializer = new Serializer([$normalizer]);
        $data["data"] = $serializer->normalize($liste, null, ['groups' => 'show:liste']);
        $data["rows"] = $serializer->normalize(
            $liste,
            null,
            [
                AbstractObjectNormalizer::ENABLE_MAX_DEPTH => true,
                AbstractNormalizer::GROUPS => "show:liste",
                AbstractNormalizer::CIRCULAR_REFERENCE_LIMIT => 2,
                AbstractObjectNormalizer::PRESERVE_EMPTY_OBJECTS,
                AbstractObjectNormalizer::SKIP_NULL_VALUES,
                AbstractNormalizer::CALLBACKS => [
                    'dateinscription' => $dateCallback

                ],
            ]
        );
        return $this->json($data, 200, ["Content-Type" => "application/json"]);
    }
    #[Route('/relance', name: 'app_inscriptionformation_relance')]
    public function relance(Request $request, EtudiantRepository $etudiantRepository, OpdiversRepository $opdiversRepository, InscriptionformationRepository $inscriptionformationRepository): Response
    {
        $form = $this->createForm(RelanceType::class);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $action = $request->request->get('action');
            $ids = $this->getUser()->getSiteiua()->getId();
            if($action == 'liste' || $action == 'relance')
            {
            $objannee = $form->get('anneescolaire')->getData();
            $anneescolaire = $objannee->getLibelleannee();
            $inscritformation = $inscriptionformationRepository->findBy(['anneescolaire' => $anneescolaire, 'type' => 'FORMATION', 'siteiua' => $ids]);
            $montant = null;
            $montantverse = null;
            $total = 0;
            $totalpaye = 0;
            $etudinfo = [];
            foreach ($inscritformation as $inscritformations) {
                $matetud = $inscritformations->getMatetud();
               $montant = $inscritformations->getMontant();
               $total += $inscritformations->getMontant();
               $etudiant = $etudiantRepository->findBy(['matetud' => $matetud]);
               $opdiver = $opdiversRepository->findBy(['matetud' => $matetud]);
               foreach ($etudiant as $etudiants) {
                $inscritformations->contact = $etudiants->getContactetudiant();
                }
                foreach ($opdiver as $opdivers) {
                    $inscritformations->montantverser = $opdivers->getMontantverse();
                    $totalpaye +=  $opdivers->getMontantverse();
                    $inscritformations->coderecu = $opdivers->getNumrecu();
                    $inscritformations->dates = $opdivers->getDates();
                    $montantverse = $opdivers->getMontantverse();
                }
                $inscritformations->reste = $montant - $montantverse;
            }
                       
            $etudinfo = array_merge($etudinfo,$inscritformation);
        } else if($action == 'Solde')
        {
            $objannee = $form->get('anneescolaire')->getData();
            $anneescolaire = $objannee->getLibelleannee();
            $inscritformation = $inscriptionformationRepository->findBy(['anneescolaire' => $anneescolaire, 'type' => 'FORMATION', 'siteiua' => $ids]);
            $montant = null;
            $montantverse = null;
            $total = 0;
            $totalpaye = 0;
            $etudinfo = [];
            foreach ($inscritformation as $inscritformations) {
                $matetud = $inscritformations->getMatetud();
               $montant = $inscritformations->getMontant();
               $total += $inscritformations->getMontant();
               $etudiant = $etudiantRepository->findBy(['matetud' => $matetud]);
               $opdiver = $opdiversRepository->findBy(['matetud' => $matetud]);
               foreach ($opdiver as $opdivers) {
                $montantverse = $opdivers->getMontantverse();
                $totalpaye += $opdivers->getMontantverse();
                $inscritformations->montantverser = $montantverse;}
               foreach ($etudiant as $etudiants) {
                $inscritformations->contact = $etudiants->getContactetudiant();
                }
                $inscritformations->reste = $montant - $montantverse;
            }
        }
        $siteiua = $this->getUser()->getSiteiua();
        $base_url_image = $this->PDFService->getlogo();

            $reste = $montant - $montantverse;

            $pdfOptions = new Options();
            $pdfOptions->set('defaultFont', 'Arial');
            $dompdf = new Dompdf($pdfOptions);
            // Préparer le HTML pour le PDF
            $html = $this->renderView('inscriptionformation/printsolde.html.twig', [
                'titles' => 'SUIVI DES VERSEMENTS DE FORMATION',
                'etudinfo' => $inscritformation,
                'total' => $total,
                'totalpaye' => $totalpaye,
                'anneescolaire' => $anneescolaire,
                'base_url' => $base_url_image,
                'siteiua' => $siteiua,

            ]);
            // Charger le HTML dans Dompdf
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();

            $dompdf->stream("Liste de formation.pdf", [
                'Attachment' => false
            ]);
            exit;
        }
        return $this->render('inscriptionformation/relance.html.twig', [
            'titles' => 'Relance',
            'form' => $form,
        ]);
    }
    #[Route('/listescolarite', name: 'app_inscriptionformation_listescolarite')]
    public function listescolarite(Request $request, OpdiversRepository $opdiversRepository, InscriptionformationRepository $inscriptionformationRepository, InscriptionRepository $inscriptionRepository): Response
    {
        $ids = $this->getUser()->getSiteiua()->getId();
        $form = $this->createForm(ListescolariteType::class, null, ['ids'=>$ids]);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $objannee = $form->get('anneescolaire')->getData();
            $annee = $objannee->getLibelleannee();
            $objmodalite = $form->get('formation')->getData();
            $modalite = $objmodalite->getCodemodalite();
            $ids = $this->getUser()->getSiteiua()->getId();
            $tmontant = 0;
            $ttotalpaye = 0;
            $tsolde = 0;
            $opdiver = $opdiversRepository->findbyabonnecar($annee,$modalite,$ids);
            foreach ($opdiver as $opdivers) {
                $tsolde += $opdivers['solde'];
                $tmontant += $opdivers['montant'];
                $ttotalpaye += $opdivers['totalpaye'];
            }
            $siteiua = $this->getUser()->getSiteiua();
            $base_url_image = $this->PDFService->getlogo();

            $pdfOptions = new Options();
            $pdfOptions->set('defaultFont', 'Georgia');
            $dompdf = new Dompdf($pdfOptions);

            $html = $this->renderView('inscriptionformation/printlistescolarite.html.twig', [
                'titles' => 'Liste des inscrits',
                'annee' => $annee,
                'modalite' => $modalite,
                'ttotalpaye' => $ttotalpaye,
                'tmontant' => $tmontant,
                'tsolde' => $tsolde,
                'opdiver' => $opdiver,
                'base_url' => $base_url_image,
                'siteiua' => $siteiua,
            ]);

            $dompdf->loadhtml($html);
            $dompdf->setPaper('A4', 'landscape');
            $dompdf->render();

            $dompdf->stream("Liste des étudiants", [
                'Attachment' => false
            ]);
        
        exit;
        }
        return $this->render('inscriptionformation/listescolarite.html.twig', [
            'titles' => 'Liste',
            'form' => $form,
        ]);
    }
    #[Route('/verify_students', name: 'verify_student_etudiants', methods: ['POST','GET'])]
    public function verifyStudentEtudiants(Request $request,EtudiantRepository $etudiantRepository, InscriptionRepository $inscriptionRepository)
    {
        $matricule = $request->request->get('mat');
        // Supposons que vous ayez un service ou un repository pour récupérer l'étudiant
        $etudiant = $etudiantRepository->findOneBy(['matetud' => $matricule]);
        $inscription = $inscriptionRepository->findOneBy(['matetud' => $matricule]);
        $solde = $inscription->getSolde();
        $data = ['code'=>1, 'message'=>'Bien recuperer'];
        if(empty($etudiant)){
            $data = ['code'=>3, 'message'=>"Cet étudiant n'existe pas"];
        }else if ($etudiant){
            $nom = $etudiant->getNometud();
            $prenom = $etudiant->getPrenometud();
            $lieunaiss = $etudiant->getLieunaiss();
            $data = ['code'=>2, 'message'=>'Nom et Prénom bien recuperer'];
            $data['nom']   = $nom;
            $data['prenom']  = $prenom;
            $data['solde']  = $solde;
            $data['lieunaiss'] = $lieunaiss;
        }
        
        return $this->json($data,200,["Content-Type"=>"application/json"]);
    }
    #[Route('/complementinscription', name: 'app_inscriptionformation_complement')]
    public function complementinscripton(InscriptionformationRepository $inscriptionformationRepository): Response
    {
        $ids = $this->getUser()->getSiteiua()->getId();
        $inscriptionformation = $inscriptionformationRepository->findBy(['deletedAt' => NULL, 'siteiua' => $ids]);

        return $this->render('complementsinscription/index.html.twig', [
            'titles' => 'Liste des inscrits au formation',
            'inscriptionformation' => $inscriptionformation,
        ]);
    }
}
