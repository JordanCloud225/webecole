<?php

namespace App\Controller;

use App\Form\LieudhabitatfiliereType;
use App\Form\LieudhabitatniveauType;
use App\Repository\EtudiantRepository;
use App\Repository\InscriptionformationRepository;
use App\Repository\InscriptionRepository;
use App\Service\PDFService;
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

#[Route('/lieudhabitat')]
class LieudhabitatController extends AbstractController
{
    private $PDFService;

    public function __construct(PDFService $PDFService)
    {
        $this->PDFService = $PDFService;
    }
    #[Route('/', name: 'app_lieudhabitat')]
    public function index(InscriptionRepository $inscriptionRepository, EtudiantRepository $etudiantRepository): Response
    {
        $ids = $this->getUser()->getSiteiua()->getId();
        $etudiant = $etudiantRepository->findBy(['deletedAt' => NULL, 'siteiua' => $ids]);
        return $this->render('lieudhabitat/index.html.twig', [
            'titles' => 'Liste des habitats',
            'etudiant' => $etudiant,
        ]);
    }
    #[Route('/filiere', name: 'app_lieudhabitat_filiere')]
    public function createfiliere(Request $request, InscriptionRepository $inscriptionRepository, EtudiantRepository $etudiantRepository): Response
    {
        $form = $this->createForm(LieudhabitatfiliereType::class);
        $form->handleRequest($request);
        if ($form->isSubmitted() &&  $form->isValid()) {
            $objannee = $form->get('anneescolaire')->getData();
            $objfiliere = $form->get('filiere')->getData();
            $idannee = $objannee->getId();
            $idfiliere = $objfiliere->getId();
            $annee = $objannee->getLibelleannee();
            $filiere = $objfiliere->getLibellefiliere();
            $ids = $this->getUser()->getSiteiua()->getId();
            $inscription = $inscriptionRepository->findBy(['anneescolaires' => $idannee, 'filieres' => $idfiliere, 'enattente' => 1, 'desister' => 0]);
            $etudiants = [];
            foreach ($inscription as $inscriptions) {
                $matetud = $inscriptions->getMatetud();
                $etudiant = $etudiantRepository->findBy(['matetud' => $matetud], ['nometud' => 'ASC']);
                foreach ($etudiant as $etud) {
                    $etud->codclass = $inscriptions->getCodclass();
                    $etud->filieres = $inscriptions->getFilieres();
                }
                $etudiants = array_merge($etudiants, $etudiant);
            }

            $siteiua = $this->getUser()->getSiteiua();
            $base_url_image = $this->PDFService->getlogo();

            $pdfOptions = new Options();
            $pdfOptions->set('defaultFont', 'Georgia');
            $dompdf = new Dompdf($pdfOptions);

            $html = $this->renderView('lieudhabitat/printfiliere.html.twig', [
                'titles' => 'Lieu d\'habitations des étudiants',
                'annee' => $annee,
                'filiere' => $filiere,
                'etudiants' => $etudiants,
                'inscription' => $inscription,
                'base_url' => $base_url_image,
                'siteiua' => $siteiua,
            ]);

            $dompdf->loadhtml($html);
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();

            $dompdf->stream("Liste d'habitat des étudiants", [
                'Attachment' => false
            ]);
            exit;
        }
        return $this->render('lieudhabitat/createfiliere.html.twig', [
            'titles' => 'Lieu d\'habitat selon la filière',
            'form' => $form
        ]);
    }
    #[Route('/niveau', name: 'app_lieudhabitat_niveau')]
    public function createniveau(Request $request, InscriptionRepository $inscriptionRepository, EtudiantRepository $etudiantRepository): Response
    {
        $form = $this->createForm(LieudhabitatniveauType::class);
        $form->handleRequest($request);
        if ($form->isSubmitted() &&  $form->isValid()) {
            $objannee = $form->get('anneescolaire')->getData();
            $objniveau = $form->get('niveau')->getData();
            $idannee = $objannee->getId();
            $idniveau = $objniveau->getId();
            $annee = $objannee->getLibelleannee();
            $niveau = $objniveau->getLibelleniveau();
            $inscription = $inscriptionRepository->findBy(['anneescolaires' => $idannee, 'filieres' => $idniveau, 'enattente' => 1, 'desister' => 0 ]);
            $matetud = null;
            $etudiants = [];
            foreach ($inscription as $inscriptions) {
                $matetud = $inscriptions->getMatetud();
                $etudiant = $etudiantRepository->findBy(['matetud' => $matetud], ['nometud' => 'ASC']);
                if (!empty($etudiant)) {
                    foreach ($etudiant as $etud) {
                        $etud->codclass = $inscriptions->getCodclass();
                        $etud->filieres = $inscriptions->getFilieres();
                    }
                    $etudiants = array_merge($etudiants, $etudiant);
                }
            }

            $siteiua = $this->getUser()->getSiteiua();
            $base_url_image = $this->PDFService->getlogo();


            $pdfOptions = new Options();
            $pdfOptions->set('defaultFont', 'Georgia');
            $dompdf = new Dompdf($pdfOptions);

            $html = $this->renderView('lieudhabitat/printniveau.html.twig', [
                'titles' => 'Lieu d\'habitations des étudiants',
                'annee' => $annee,
                'niveau' => $niveau,
                'etudiants' => $etudiants,
                'inscription' => $inscription,
                'base_url' => $base_url_image,
                'siteiua' => $siteiua,

            ]);

            $dompdf->loadhtml($html);
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();

            $dompdf->stream("Liste d'habitat des étudiants", [
                'Attachment' => false
            ]);
            exit;
        }
        return $this->render('lieudhabitat/createniveau.html.twig', [
            'titles' => 'Lieu d\'habitat selon le niveau',
            'form' => $form
        ]);
    }
    #[Route('/lister', name: 'app_lieudhabitat_lister', methods: ['GET'])]
    public function getlisteInscriptionformation(Request $request, EtudiantRepository $etudiantRepository): Response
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

        $liste = $etudiantRepository->getListeEtudiant($critere, 'DESC', $limit, $offset);
        $countliste = $etudiantRepository->getListeEtudiant($critere, 'DESC');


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
}
