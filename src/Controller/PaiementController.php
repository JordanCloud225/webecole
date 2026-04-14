<?php

namespace App\Controller;

use App\Entity\Paiement;
use App\Form\PaiementType;
use App\Repository\AnneescolaireRepository;
use App\Repository\EtudiantRepository;
use App\Repository\InscriptionRepository;
use App\Repository\PaiementRepository;
use App\Service\PDFService;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Container\ContainerInterface;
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

#[Route('/paiement')]
class PaiementController extends AbstractController
{
    protected $paiementRepository;
    public function __construct(
        PaiementRepository $paiementRepository,
        InscriptionRepository $inscriptionRepository
    ) {
        $this->paiement = $paiementRepository;
        $this->inscription = $inscriptionRepository;
    }
    #[Route('/', name: 'app_paiement_index', methods: ['GET'])]
    public function index(PaiementRepository $paiementRepository): Response
    {
        return $this->render('paiement/index.html.twig', ['titles' => 'GESTION DES PAIEMENTS']);
    }
    #[Route('/lister', name: 'paiement_lister', methods: ['GET'])]
    public function getListe(Request $request, PaiementRepository $paiementRepository): Response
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

        $liste = $paiementRepository->getListePaiement($critere, 'DESC', $limit, $offset);
        $countliste = $paiementRepository->getListePaiement($critere, 'DESC');

        $data['recordsTotal'] = count($liste);
        $data['recordsFiltered'] = count($countliste);
        //Serialisation
        $dateCallback = function ($innerObject, $outerObject, string $attributeName, string $format = null, array $context = []) {
            return $innerObject instanceof \DateTime ? $innerObject->format('d-m-Y') : '';
        };
        $classMetadataFactory = new ClassMetadataFactory(new AttributeLoader());
        $normalizer = new ObjectNormalizer($classMetadataFactory);
        $serializer = new Serializer([$normalizer]);
        $data["data"] = $serializer->normalize(
            $liste,
            null,
            [
                AbstractObjectNormalizer::ENABLE_MAX_DEPTH => true,
                AbstractNormalizer::GROUPS => "show:liste",
                AbstractNormalizer::CIRCULAR_REFERENCE_LIMIT => 2,
                AbstractObjectNormalizer::PRESERVE_EMPTY_OBJECTS,
                AbstractObjectNormalizer::SKIP_NULL_VALUES,
                AbstractNormalizer::CALLBACKS => [
                    'datepaiement' => $dateCallback

                ],
            ]
        );

        return $this->json($data, 200, ["Content-Type" => "application/json"]);
    }
    #[Route('/new', name: 'app_paiement_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $nombrerecu = count($this->paiement->findAll());
        $totalrecu = 1 + $nombrerecu;
        $paiement = new Paiement();
        $paiement->setCoderecu($totalrecu);
        $form = $this->createForm(PaiementType::class, $paiement);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $data = $form->getData();
            //Recuperation du site
            $siteiua = $this->getUser()->getSiteiua();
            //   dd($data);
            //recuperation des donnees du formulaire

            $enreglemt       = $form->get('enreglemt')->getData();
            $anneescolaire   = $form->get('anneescolaire')->getData();
            $matricule       = $form->get('matricule')->getData();
            $montant         = $form->get('montant')->getData();
            $solde           = $form->get('solde')->getData();
            $totalpaye       = $form->get('totalpaye')->getData();
            $banque          = $form->get('banque')->getData();
            $totalscolarite  = $form->get('totalscolarite')->getData();
            $totalpayemt     = $form->get('totalpayemt')->getData();
            $restepaye       = $form->get('restepaye')->getData();

            $modepaiement = $data->getModepaiement();
            if ($modepaiement == 'espece') {
                $paiement->setCheque(1); 
                $paiement->setCodeimpot("442810");
                $paiement->setNumcptecaisse("571100");
            } else if ($modepaiement == 'cheque') {
                $paiement->setCheque(1); 
                $paiement->setCodeimpot("513000");
                $paiement->setNumcptecaisse("513000");
            } else if ($modepaiement == 'virement') {
                $paiement->setVirement(1); 
                $paiement->setCodeimpot("588000");
                $paiement->setNumcptecaisse("588000");
            } else if ($modepaiement == 'autres') {
                 
                $paiement->setAutres(1); 
                $paiement->setCodeimpot("471800");
                $paiement->setNumcptecaisse("471800");
            } else if ($modepaiement == 'pchmes') {

                $paiement->setPchmes(1); 
                $paiement->setCodeimpot("442818");
                $paiement->setNumcptecaisse("411410");
            } else if ($modepaiement == 'pchmd') {

                $paiement->setPchmd(1); 
                $paiement->setCodeimpot("442810");
                $paiement->setNumcptecaisse("411430");
            } else if ($modepaiement == 'pchcp') {

                $paiement->setPchcp(1); 
                $paiement->setCodeimpot("442810");
                $paiement->setNumcptecaisse("411420");
            } else if ($modepaiement == 'pchorgint') {

                $paiement->setPchorgint(1); 
                $paiement->setCodeimpot("442810");
                $paiement->setNumcptecaisse("411500");
            }
            $paiement->setCodeanneescolaire($anneescolaire->getLibelleannee());
            $paiement->setSiteiua($siteiua->getId());
            $paiement->setMatetud($matricule->getMatetud());
            $paiement->setBanque($banque->getLibelle());
            $paiement->setEnreglemt($enreglemt->getLibelle());
            $paiement->setNumrecu($data->getCoderecu());
            $paiement->setMontantcaisse($data->getMontantverse());
            $paiement->setHeures(new \DateTime('now'));
            $paiement->setCreatedAt(new \DateTime('now'));
            $paiement->setUpdatedAt(new \DateTime('now'));
            $paiement->setCreatedBy($this->getUser()->getid());
            $paiement->setUpdatedBy($this->getUser()->getid());
            $entityManager->persist($paiement);
            $entityManager->flush();
            //recuperation du total verse de l'etudiant
            $liste = $this->paiement->findBy(['codeanneescolaire' => $anneescolaire->getLibelleannee(), 'matetud' => $matricule->getMatetud(), 'deletedAt' => NULL]);
            $totalmontant = 0;
            foreach ($liste as $item) {
                $totalmontant += $item->getMontantverse();
            }
            //recherche d'etudiant pour modification inscription
            $etudiant = $this->inscription->findOneBy(['anneescolaires' => $anneescolaire, 'matetud' => $matricule->getMatetud(), 'deletedAt' => NULL]);
            $solde = $etudiant->getMontant() - $totalmontant;

            // enregistrement de l'etudiant
            $etudiant->setSolde($solde);
            $etudiant->setTotmt($totalmontant);
            if ($solde == 0) {
                $etudiant->setConcours(True);
            } else {
                $etudiant->setConcours(False);
            }
            $entityManager->flush();

            return $this->redirectToRoute('app_paiement_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('paiement/new.html.twig', [
            'paiement' => $paiement,
            'form' => $form,
            'titles' => 'GESTION DES PAIEMENTS',
        ]);
    }


    #[Route('/{id}/edit', name: 'app_paiement_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Paiement $paiement, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(PaiementType::class, $paiement);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $data = $form->getData();
            //Recuperation du site
            $siteiua = $this->getUser()->getSiteiua();

            //recuperation des donnees du formulaire

            $enreglemt       = $form->get('enreglemt')->getData();
            $anneescolaire   = $form->get('anneescolaire')->getData();
            $matricule       = $form->get('matricule')->getData();
            $montant         = $form->get('montant')->getData();
            $solde           = $form->get('solde')->getData();
            $totalpaye       = $form->get('totalpaye')->getData();
            $banque          = $form->get('banque')->getData();


            $paiement->setCodeanneescolaire($anneescolaire->getLibelleannee());
            $paiement->setMatetud($matricule->getMatetud());
            $paiement->setBanque($banque->getLibelle());
            $paiement->setEnreglemt($enreglemt->getLibelle());
            $paiement->setMontantcaisse($data->getMontantverse());
            $paiement->setSiteiua($siteiua->getId());



            $paiement->setHeures(new \DateTime('now'));
            $paiement->setUpdatedAt(new \DateTime('now'));
            $paiement->setUpdatedBy($this->getUser()->getid());

            $entityManager->flush();

            return $this->redirectToRoute('app_paiement_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('paiement/edit.html.twig', [
            'paiement' => $paiement,
            'form' => $form,
            'titles' => 'GESTION DES PAIEMENTS',
        ]);
    }

    #[Route('/delete', name: 'app_paiement_delete', methods: ['POST'])]
    public function delete(Request $request, EntityManagerInterface $entityManager): Response
    {
        $id = $request->request->get('id-delete');
        $liste = $this->paiement->find($id);
        $liste->setDeletedAt(new \DateTime("now"));
        $liste->setDeletedBy($this->getUser()->getId());
        $entityManager->flush();

        $this->addFlash(
            'success',
            'Suppression effectuée avec succès'
        );

        return $this->redirectToRoute('app_paiement_index', [], Response::HTTP_SEE_OTHER);
    }

    #[Route('/paiementgetstudent', name: 'paiement_student_etudiant', methods: ['POST'])]
    public function getStudent(
        Request $request,
        EtudiantRepository $etudiantRepository,
        PaiementRepository $paiementRepository,
        InscriptionRepository $inscriptionRepository,
        AnneescolaireRepository $anneescolaireRepository
    ) {
        $data = ['code' => 1, 'message' => 'Bien recuperer'];
        $data['data'] = '';

        $matricule     = $request->request->get('matricule');
        $anneescolaire = $request->request->get('anneescolaire');
        if (!$matricule) {
            $data = ['code' => 3, 'message' => 'Veuillez renseigner le matricule'];
            return $this->json($data, 200, ["Content-Type" => "application/json"]);
        }

        if (!$anneescolaire) {
            $data = ['code' => 3, 'message' => 'Veuillez renseigner l\'année académique'];
            return $this->json($data, 200, ["Content-Type" => "application/json"]);
        }
        //recuperer l'annee scolaire
        $anneescolaires = $anneescolaireRepository->find($anneescolaire);


        try {
            $resultat            =  $etudiantRepository->findOneByMatetud($matricule);

            if (!$resultat) {
                $data = ['code' => 3, 'message' => "Cet étudiant n'existe pas"];
            }
            //rEQUETE POUR ANNEE SCOLAIRE
            $listepaiementmat    =  $paiementRepository->findBy(['matetud' => $matricule, 'codeanneescolaire' => $anneescolaires->getLibelleannee(), 'deletedAt' => NULL]);
            $listeinscription    =  $inscriptionRepository->findBy(['matetud' => $matricule, 'anneescolaires' => $anneescolaires, 'deletedAt' => NULL]);
            // REQUETE POUR TOUTYES LES ANNEES
            $listepaiementant    =  $paiementRepository->findBy(['matetud' => $matricule, 'deletedAt' => NULL]);
            $listeinscriptionant =  $inscriptionRepository->findBy(['matetud' => $matricule, 'deletedAt' => NULL]);


            $cumulverspaye       = 0;
            $cumulsolde          = 0;
            $montant             = 0;
            $solde               = 0;
            $totalpaye           = 0;
            $totalscolariteant   = 0;
            $totalxpayeant       = 0;
            $resteapayerant      = 0;

            $nom              = '';
            $prenom           = '';
            $classes          = '';
            $codedepart       = '';
            $codeniveau       = '';

            foreach ($listepaiementmat as $liste) {
                $cumulverspaye += $liste->getMontantverse();
            }

            foreach ($listeinscription as $listes) {
                $montant       += $listes->getMontant();
                $classes        = $listes->getCodclass();
                $codedepart     = $listes->getCodedepart();
                $codeniveau     = $listes->getNiveaus()->getLibelleniveau();
            }
            //Montant verse anterieur
            foreach ($listepaiementant as $anterieur) {
                $totalxpayeant += $anterieur->getMontantverse();
            }
            // Montant anterieur
            foreach ($listeinscriptionant as $monanterieur) {
                $totalscolariteant += $monanterieur->getMontant();
                $cumulsolde        += $monanterieur->getSolde();
            }
            //Reste anterieur
            $resteapayerant = $totalscolariteant - $totalxpayeant;



            $solde      = $montant - $cumulverspaye;

            $nom = $resultat->getNometud();
            $prenom = $resultat->getPrenometud();

            $data['classe']               = $classes;
            $data['nom']                  = $nom;
            $data['prenom']               = $prenom;
            $data['solde']                = $solde;
            $data['totalpaye']            = $cumulverspaye;
            $data['montant']              = $montant;
            $data['soldeant']             = $cumulsolde;
            $data['montantantpaye']       = $totalxpayeant;
            $data['montantantscol']       = $totalscolariteant;
            $data['montantantreste']      = $resteapayerant;
            $data['codedepart']           = $codedepart;
            $data['codeniveau']           = $codeniveau;

            //            $classMetadataFactory = new ClassMetadataFactory(new AttributeLoader());
            //            $normalizer = new ObjectNormalizer($classMetadataFactory);
            //            $serializer = new Serializer([$normalizer]);
            //            $data["data"] = $serializer->normalize($resultat, null,
            //                [
            //                    AbstractObjectNormalizer::ENABLE_MAX_DEPTH => true,
            //                    AbstractNormalizer::GROUPS=>"show:liste",
            //                    AbstractNormalizer::CIRCULAR_REFERENCE_LIMIT=>2,
            //                    AbstractObjectNormalizer::PRESERVE_EMPTY_OBJECTS,
            //                    AbstractObjectNormalizer::SKIP_NULL_VALUES,
            //
            //                ]);
        } catch (Exception $ex) {
            $data = ['code' => 3, 'message' => $ex->getMessage()];
        }
        return $this->json($data, 200, ["Content-Type" => "application/json"]);
    }
    #[Route('/print/paiement', name: 'impression_paiement', methods: ['POST', 'GET'])]
    public function printPaiement(
        PDFService $PDFService,
        Request $request,
        EtudiantRepository $etudiantRepository,
        PaiementRepository $paiementRepository,
        InscriptionRepository $inscriptionRepository,
        AnneescolaireRepository $anneescolaireRepository
    ) {

        $base_url = $_SERVER['SYMFONY_DEFAULT_ROUTE_URL'];
        //Recuperation du site
        $siteiua = $this->getUser()->getSiteiua();

        //Recuperation etudiant et inscription
        $id = $request->query->get('id');
        $listepaiement = $paiementRepository->find($id);
        $rensetudiant = $etudiantRepository->findOneBy(['matetud' => $listepaiement->getMatetud()]);
        //Recuperer la classe annee scolaire
        $anneescolaire = $anneescolaireRepository->findOneByLibelleannee($listepaiement->getCodeanneescolaire());
        $inscriptions = $inscriptionRepository->findOneBy(['matetud' =>  $listepaiement->getMatetud(), 'anneescolaires' => $anneescolaire]);
        //recuperer l'etudiant

        // dd($inscriptions);
        //$inscription = $inscriptionRepository->findBy(['']);
        $base_url_image = $base_url . "images/logo.png";

        $html = $this->renderView('impression/recupaiement.html.twig', [
            'siteiua' => $siteiua,
            'etudiant' => $rensetudiant,
            'paiement' => $listepaiement,
            'mode' => $listepaiement->getModepaiement(),
            'solde' => $inscriptions->getSolde(),
            'inscriptions' => $inscriptions,
            'base_url' => $base_url_image,

        ]);

        //dd($base_url);
        $html .= '<link rel="stylesheet" href= "' . $base_url . 'printcss.css" type="text/css"> ';

        //        $html .= '<script src="/assets/sadmin2/js/sb-admin-2.min.js"></script>';

        $PDFService->generatePdf($html);
        exit();
        //  $this->wrapper->getStreamResponse($html, 'document.pdf');



    }
}
