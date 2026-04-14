<?php

namespace App\Controller;

use App\Entity\Urgencemedicale;
use App\Form\UrgencemedicaleType;
use App\Repository\UrgencemedicaleRepository;
use DateTime;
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


#[Route('/urgencemedicale')]
class UrgencemedicaleController extends AbstractController
{
    #[Route('/', name: 'app_urgencemedicale')]
    public function index(UrgencemedicaleRepository $urgencemedicaleRepository): Response
    {
        $urgencemedicale = $urgencemedicaleRepository->findBy(['deletedAt' => NULL]);

        return $this->render('urgencemedicale/index.html.twig', [
            'titles' => 'Urgence medicale',
            'urgencemedicale' =>  $urgencemedicale,
        ]);
    }
    #[Route('/create', name: 'app_urgencemedicale_create', methods: ['GET', 'POST'])]
    public function create(Request $request, EntityManagerInterface $entityManagerInterface): Response
    {
        $urgence = new Urgencemedicale();
        $form = $this->createForm(UrgencemedicaleType::class,$urgence);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $objeannee = $form->get('annescolaire')->getData();
            $objmatetud = $form->get('matetud')->getData();
            $objclasse = $form->get('codclass')->getData();
            $objfiliere = $form->get('filiere')->getData();
            $annee = $objeannee->getLibelleannee();
            $matetud = $objmatetud->getMatetud();
            $classe = $objclasse->getCodegrclass();
            $filiere = $objfiliere->getLibellefiliere();
            $ids = $this->getUser()->getSiteiua()->getId();
            $user = $this->getUser()->getId();
            $urgence->setAnnescolaire($annee);
            $urgence->setMatetud($matetud);
            $urgence->setCodclass($classe);
            $urgence->setFiliere($filiere);
            $urgence->setcreatedAt(new DateTime("now"));
            $urgence->setSiteiua($ids);
            $urgence->setCreatedBy($user);
            $entityManagerInterface->persist($urgence);
            $entityManagerInterface->flush();
            $this->addFlash('message', 'Enregistrement avec succès.');
            return $this->redirectToRoute('app_urgencemedicale', [], Response::HTTP_SEE_OTHER);
        }
        return $this->render('urgencemedicale/create.html.twig', [
            'titles' => 'Urgence médicale',
            'form' => $form
        ]);
    }
    #[Route('/lister', name: 'app_urgencemedicale_lister', methods: ['GET'])]
    public function getListe(Request $request, UrgencemedicaleRepository $urgencemedicaleRepository): Response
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

        $liste = $this->$urgencemedicaleRepository->getlisteinfo($critere, 'DESC', $limit, $offset);
        $countliste = $this->$urgencemedicaleRepository->getlisteinfo($critere, 'DESC');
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
            ]
        );

        return $this->json($data, 200, ["Content-Type" => "application/json"]);
    }
}
