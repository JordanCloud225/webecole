<?php

namespace App\Controller;

use App\Form\EtatconvocationType;
use App\Repository\AnneescolaireRepository;
use App\Repository\EtudiantRepository;
use App\Repository\InscriptionRepository;
use App\Service\PDFService;
use Dompdf\Dompdf;
use Dompdf\Options;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/etatconvocation')]
class EtatconvocationController extends AbstractController
{
    private $PDFService;

    public function __construct(PDFService $PDFService)
    {
        $this->PDFService = $PDFService;
    }
    #[Route('/', name: 'app_etatconvocation_index', methods: ['POST', 'GET'])]
public function index(Request $request, EtudiantRepository $etudiantRepository, InscriptionRepository $inscriptionRepository): Response
{
    // Crée le formulaire
    $form = $this->createForm(EtatconvocationType::class);
    $form->handleRequest($request);

    // Vérifie si le formulaire est soumisp
    if ($form->isSubmitted()) {
        // le formulaire est bien mais pas valide, la raison m'est inconnu mais je sais que c'est en rapport avec le code ajax qui gere l'année scolaire pour le filtre de la classe
        $choix = $request->request->get('action');
        $objannee = $form->get('anneescolaire')-> getData();
        $idannee = $objannee->getId();
        $annee = $objannee->getLibelleannee();
        $classe = $request->request->all('etatconvocation')['classe'];
        $objetudiant = $form->get('matetud')->getData();
        $matetud = $objetudiant->getMatetud();
        $objmodalite = $form->get('modalite')->getData();
        $modalite = $objmodalite->getCodemodalite();
        $validite = $form->get('validite')->getData();
        $faculte = $form->get('faculte')->getData();
        $departement = $form->get('departement')->getData();
        $examen = $form->get('examen')->getData();
        $ids = $this->getUser()->getSiteiua()->getId();
        if($choix == 'ok')
        {
            $etudiants = $etudiantRepository->findByConvoc($idannee,$classe,$matetud,$modalite,$ids);
         } 
        if ($modalite == 'modalite 7')
        {
            if($choix == 'affsold')
                {
                    $etudiants = $etudiantRepository->findByConvocAffSold($idannee,$classe,$matetud,$ids);
                } 
            if($choix == 'affpasold')
                {
                    $etudiants = $etudiantRepository->findByConvocAffPaSold($idannee,$classe,$matetud,$ids);
                }
        }
            if($choix == 'naffsold')
                {
                    $etudiants = $etudiantRepository->findByConvocNaffSold($idannee,$classe,$matetud,$ids);
                }
            if($choix == 'naffpasold')
            {
                $etudiants = $etudiantRepository->findByConvocNaffPaSold($idannee,$classe,$matetud,$ids);
            }
            $siteiua = $this->getUser()->getSiteiua();
            $base_url_image = $this->PDFService->getlogo();    

            $pdfOptions = new Options();
            $pdfOptions->set('defaultFont', 'Calibri');
            $dompdf = new Dompdf($pdfOptions);

            $html = $this->renderView('etatconvocation/print.html.twig', [
                'titles' => 'Convocation',
                'annee' => $annee,
                'classe' => $classe,
                'faculte' => $faculte,
                'departement' => $departement,
                'examen' => $examen,
                'validite' => $validite,
                'etudiant' => $etudiants,
                'base_url' => $base_url_image,
                'siteiua' => $siteiua,
            ]);

            $dompdf->loadhtml($html);
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();
            $dompdf->stream("Convocation ", [
                'Attachment' => false
            ]);
            exit;         
    }
    // Debug : Vérifie les données de la requête
    // Rend le formulaire
    return $this->render('etatconvocation/index.html.twig', [
        'titles' => 'Etat convocation',
        'form' => $form->createView(),
    ]);
}

    #[Route('/select_classe', name:'app_etatconvocation_filtre_classe', methods:['POST','GET'])]
    public function FiltreClasseParAnnee(Request $request, InscriptionRepository $inscriptionRepository, AnneescolaireRepository $anneescolaireRepository)
    {
        $idannee = $request->request->get('ans');
        $ids = $this->getUser()->getSiteiua()->getId();
        $inscription = $inscriptionRepository->findBy(['anneescolaires' => $idannee, 'siteiua' => $ids]);
        if (!$inscription) {
            $data = ['code' => 1, 'message' => 'Classe non récupérée'];
        } else {
            $classe = [];
            foreach ($inscription as $inscriptions) {
                $classe[] = $inscriptions->getCodclass();
                $classe = array_unique($classe);
            }
            $data = [
                'code' => 2,
                'message' => 'Informations bien prises',
                'classe' => $classe,
            ];
        }

        return $this->json($data);

    }
    #[Route('/ConvocationEdition', name: 'app_etatconvocation_ConvocatEdition', methods: ['POST', 'GET'])]
    public function ConvcatEdition(Request $request, EtudiantRepository $etudiantRepository, InscriptionRepository $inscriptionRepository): Response
    {
        // Crée le formulaire
        $form = $this->createForm(EtatconvocationType::class);
        $form->handleRequest($request);
    
        // Vérifie si le formulaire est soumisp
        if ($form->isSubmitted() && $form->isValid()) {
            // le formulaire est bien mais pas valide, la raison m'est inconnu mais je sais que c'est en rapport avec le code ajax qui gere l'année scolaire pour le filtre de la classe
            $objannee = $form->get('anneescolaire')-> getData();
            $idannee = $objannee->getId();
            $annee = $objannee->getLibelleannee();
            $classe = $request->request->all('etatconvocation')['classe'];
            $objetudiant = $form->get('matetud')->getData();
            $matetud = $objetudiant->getMatetud();
            $objmodalite = $form->get('modalite')->getData();
            $modalite = $objmodalite->getCodemodalite();
            $validite = $form->get('validite')->getData();
            $faculte = $form->get('faculte')->getData();
            $departement = $form->get('departement')->getData();
            $examen = $form->get('examen')->getData();
            $ids = $this->getUser()->getSiteiua()->getId();
                $etudiants = $etudiantRepository->findByConvoc($idannee,$classe,$matetud,$modalite,$ids);

                $siteiua = $this->getUser()->getSiteiua();
                $base_url_image = $this->PDFService->getlogo();    
    
                $pdfOptions = new Options();
                $pdfOptions->set('defaultFont', 'Calibri');
                $dompdf = new Dompdf($pdfOptions);
    
                $html = $this->renderView('etatconvocation/print.html.twig', [
                    'titles' => 'Convocation',
                    'annee' => $annee,
                    'classe' => $classe,
                    'faculte' => $faculte,
                    'departement' => $departement,
                    'examen' => $examen,
                    'validite' => $validite,
                    'etudiant' => $etudiants,
                    'base_url' => $base_url_image,
                    'siteiua' => $siteiua,
                ]);
    
                $dompdf->loadhtml($html);
                $dompdf->setPaper('A4', 'portrait');
                $dompdf->render();
                $dompdf->stream("Convocation ", [
                    'Attachment' => false
                ]);
                exit;         
        }
        // Debug : Vérifie les données de la requête
        // Rend le formulaire
        return $this->render('etatconvocation/convocatedition.html.twig', [
            'titles' => 'Etat convocation',
            'form' => $form->createView(),
        ]);
    }
}
