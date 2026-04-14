<?php

namespace App\Controller;

use App\Entity\Etudiant;
use App\Form\EtudiantType;
use App\Repository\EtudiantRepository;
use App\Repository\NiveauRepository;
use Doctrine\ORM\EntityManagerInterface;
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
use Symfony\Component\Serializer\Normalizer\DateTimeNormalizer;
use Symfony\Component\Serializer\SerializerInterface;

#[Route('/etudiant')]
class EtudiantController extends AbstractController
{
    #[Route('/', name: 'app_etudiant_index', methods: ['GET'])]
    public function index(EtudiantRepository $etudiantRepository): Response
    {
        return $this->render('etudiant/index.html.twig',['titles'=>'GESTION DES ETUDIANTS']);
    }

    #[Route('/lister', name: 'etudiant_lister', methods: ['GET'])]
    public function getListeEtudiant(Request $request, EtudiantRepository $etudiantRepository): Response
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
        $ids = $this->getUser()->getSiteiua()->getId(); // on doit trier par siteiua
        $liste = $etudiantRepository->getListeEtudiant($critere, 'DESC',$limit,$offset);
        $countliste = $etudiantRepository->getListeEtudiant($critere, 'DESC');

        $data['recordsTotal']= count($liste);
        $data['recordsFiltered'] = count($countliste);
        //Serialisation
        $dateCallback = function ($innerObject, $outerObject, string $attributeName, mixed $format = null, array $context = []) {
            return $innerObject instanceof \DateTime ? $innerObject->format('d-m-Y') : '';
        };
        $classMetadataFactory = new ClassMetadataFactory(new AttributeLoader());
        $normalizer = new ObjectNormalizer($classMetadataFactory);
        $serializer = new Serializer([$normalizer]);
        $data["data"] = $serializer->normalize($liste, null, ['groups' => 'show:liste']);
        $data["rows"] = $serializer->normalize($liste, null,
            [
                AbstractObjectNormalizer::ENABLE_MAX_DEPTH => true,
                AbstractNormalizer::GROUPS=>"show:liste",
                AbstractNormalizer::CIRCULAR_REFERENCE_LIMIT=>2,
                AbstractObjectNormalizer::PRESERVE_EMPTY_OBJECTS,
                AbstractObjectNormalizer::SKIP_NULL_VALUES,
                AbstractNormalizer::CALLBACKS => [
                    'datenaiss' => $dateCallback

                ],
            ]);

        return $this->json($data,200, ["Content-Type" => "application/json"]);
    }

    #[Route('/new', name: 'app_etudiant_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $etudiant = new Etudiant();
        $form = $this->createForm(EtudiantType::class, $etudiant);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            //Recuperation du site
            $siteiua = $this->getUser()->getSiteiua();
            $etudiant->setSiteiua($siteiua->getId());
            $etudiant->setCreatedAt(new \DateTime('now'));
            $etudiant->setUpdatedAt(new \DateTime('now'));
            $entityManager->persist($etudiant);
            $entityManager->flush();
            $this->addFlash('message', 'Enregistrement avec succès.');
            return $this->redirectToRoute('app_etudiant_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('etudiant/new.html.twig', [
            'etudiant' => $etudiant,
            'form' => $form,
            'titles'=>'GESTION DES ETUDIANTS',
        ]);
    }

    #[Route('/{id}', name: 'app_etudiant_show', methods: ['GET'])]
    public function show(Etudiant $etudiant): Response
    {
        return $this->render('etudiant/show.html.twig', [
            'etudiant' => $etudiant,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_etudiant_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Etudiant $etudiant, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(EtudiantType::class, $etudiant);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            //Recuperation du site
            $siteiua = $this->getUser()->getSiteiua();
            $etudiant->setSiteiua($siteiua->getId());
            $etudiant->setCreatedAt(new \DateTime('now'));
            $etudiant->setUpdatedAt(new \DateTime('now'));
            $entityManager->flush();
            $this->addFlash('message', 'Enregistrement avec succès.');
            return $this->redirectToRoute('app_etudiant_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('etudiant/edit.html.twig', [
            'etudiant' => $etudiant,
            'form' => $form,
            'titles'=>'GESTION DES ETUDIANTS',
        ]);
    }

    #[Route('/delete', name: 'app_etudiant_delete', methods: ['POST'])]
    public function delete(Request $request, EtudiantRepository $etudiantRepository, EntityManagerInterface $entityManager): Response
    {
        $id = $request->request->get('id-delete');
        $liste = $etudiantRepository->find($id);
        $liste->setDeletedAt(new \DateTime("now"));
        $liste->setDeletedBy($this->getUser()->getId());
        $entityManager->flush();

        $this->addFlash(
            'success',
            'Suppression effectuée avec succès'
        );
        return $this->redirectToRoute('app_etudiant_index', [], Response::HTTP_SEE_OTHER);
    }
}
