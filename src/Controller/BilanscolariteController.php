<?php

namespace App\Controller;

use App\Form\Bilan\BadgeType;
use App\Repository\EtudiantRepository;
use App\Service\PDFService;
use Dompdf\Dompdf;
use Dompdf\Options;
use PharIo\Version\Exception;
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

#[Route('/bilanscolarite', name: 'bilan')]
class BilanscolariteController extends AbstractController
{
    private $PDFService;

    public function __construct(PDFService $PDFService)
    {
        $this->PDFService = $PDFService;
    }
    #[Route('/badge', name: '_badge')]
    public function getbadge(Request $request, EtudiantRepository $etudiantRepository): Response
    {
        $form = $this->createForm(BadgeType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() ) {
            $data = $request->request->all()['badge'];
            $objannee = $form->get('anneescolaire')->getData();
            $idannee = $objannee->getId();
            $annee = $objannee->getLibelleannee();
            $matetud = $data['matricule'];
            $siteiua = $this->getUser()->getSiteiua();
            $ids = $siteiua->getId();
            $etudiant = $etudiantRepository->findbyBadge($idannee,$matetud,$ids);
            $base_url = $_SERVER['SYMFONY_DEFAULT_ROUTE_URL'];
            //Recuperation du site
            $base_url_image = $this->PDFService->getlogo();

            $pdfOptions = new Options();
            $pdfOptions->set('defaultFont', 'Georgia');
            $dompdf = new Dompdf($pdfOptions);

            $html = $this->renderView('bilanscolarite/print.html.twig', [
                'titles' => 'Badge IUA',
                'etudiant' => $etudiant,
                'annee' => $annee,
                'siteiua' => $siteiua,
                'matetud' => $matetud,
                'base_url' => $base_url_image,
            ]);

            $dompdf->loadhtml($html);
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();

            $dompdf->stream("Liste des vente ", [
                'Attachment' => false
            ]);
            exit;
        }
        return $this->render('bilanscolarite/badge.html.twig', [
            'form' => $form,
            'titles'=>'GESTION DES BILANS',
        ]);
    }
    #[Route('/badge/etudiant', name: '_badge_etudiant')]
    public function getbadgeetudiant(Request $request,EtudiantRepository $etudiantRepository): Response
    {
       $matricule = $request->request->get("matricule");

       $data = ['code' => 1, 'message' => 'Etudiant trouvé'];
        try {
            $listeetudiant = $etudiantRepository->findOneBy(['matetud'=> $matricule]);
            $dateCallback = function ($innerObject, $outerObject, string $attributeName, mixed $format = null, array $context = []) {
                return $innerObject instanceof \DateTime ? $innerObject->format('d-m-Y') : '';
            };
            $classMetadataFactory = new ClassMetadataFactory(new AttributeLoader());
            $normalizer = new ObjectNormalizer($classMetadataFactory);
            $serializer = new Serializer([$normalizer]);
            $data["rows"] = $serializer->normalize($listeetudiant, null,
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

        }catch (Exception $ex){
            $data['code'] = 3;
            $data['message'] = 'Etudiant inexistant '.$ex->getMessage();
        }

       return $this->json($data,Response::HTTP_OK,["ContentType"=>'application/json']);
    }
}
