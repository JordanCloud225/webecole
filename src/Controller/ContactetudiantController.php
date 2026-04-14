<?php

namespace App\Controller;

use App\Form\ContactetudiantType;
use App\Repository\EtudiantRepository;
use App\Repository\InscriptionRepository;
use App\Service\PDFService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Dompdf\Dompdf;
use Dompdf\Options;

class ContactetudiantController extends AbstractController
{
    private $PDFService;

    public function __construct(PDFService $PDFService)
    {
        $this->PDFService = $PDFService;
    }
    #[Route('/contactetudiant', name: 'app_contactetudiant')]
    public function index(
        Request $request, 
        EntityManagerInterface $entityManager, 
        InscriptionRepository $inscriptionRepository, 
        EtudiantRepository $etudiantRepository
    ): Response {
        // Création et gestion du formulaire
        $form = $this->createForm(ContactetudiantType::class);  
        $form->handleRequest($request);  

        $anneescolaires = null;  
        $codclass = null;   
        $etudiants = [];  

        // Vérification si le formulaire a été soumis et est valide
        if ($form->isSubmitted() && $form->isValid()) {  
            $action = $request->request->get('action');  
            
            // Récupération des données du formulaire
            $anneescolaires = $form->get('anneescolaires')->getData();  
            $codclass = $form->get('codclass')->getData();  
            $ids = $this->getUser()->getSiteiua()->getId();

            // Validation des données
            if ($anneescolaires && $codclass) {
                $idAnneescolaires = $anneescolaires->getId();  
                $idCodclass = $codclass->getCodegrclass();  
            } else {
                throw new \InvalidArgumentException('Les données du formulaire sont invalides.');
            }
            $siteiua = $this->getUser()->getSiteiua();
            $base_url_image = $this->PDFService->getlogo();
            // Traitement selon l'action choisie
            switch ($action) {
                case 'listeClasse':
                    $etudiants = $inscriptionRepository->findEtudiantsByClassAndYear($idAnneescolaires, $idCodclass, $ids);  
                    $this->generatePdf('contactetudiant/print.html.twig', [
                        'anneescolaires' => $anneescolaires,  
                        'siteiua' => $siteiua,  
                        'base_url' => $base_url_image,  
                        'codclass' => $codclass,  
                        'etudiants' => $etudiants,  
                    ], "contactetudiant_{$anneescolaires->getLibelleannee()}.pdf");
                    break;

                case 'FicheContact':
                    $etudiants = $inscriptionRepository->findEtudiantsByClassAndYearWithFilters($idAnneescolaires, $idCodclass, $ids);  
                    foreach ($etudiants as $etudiant) {
                        $matetud = $etudiant->getMatetud();
                        $etuds = $etudiantRepository->findBy(['matetud' => $matetud]);
                        foreach ($etuds as $etud) {
                            $etudiant->contactetudiant = $etud->getContactetudiant();
                            $etudiant->celmere = $etud->getCelmere();
                            $etudiant->celpere = $etud->getCelpere();
                            $etudiant->celcorrespondant = $etud->getCelcorrespondant();
                        }
                    }
                    $this->generatePdf('contactetudiant/printcontact.html.twig', [
                        'anneescolaires' => $anneescolaires,  
                        'siteiua' => $siteiua,  
                        'base_url' => $base_url_image, 
                        'codclass' => $codclass,  
                        'etudiants' => $etudiants,  
                    ], "contactetudiant_{$anneescolaires->getLibelleannee()}.pdf");
                    break;

                case 'Mail':
                    $etudiants = $inscriptionRepository->findEtudiantsWithMailByClassAndYear($idAnneescolaires, $idCodclass, $ids);  
                    $this->generatePdf('contactetudiant/printmail.html.twig', [
                        'anneescolaires' => $anneescolaires,  
                        'codclass' => $codclass,  
                        'siteiua' => $siteiua,  
                        'base_url' => $base_url_image, 
                        'etudiants' => $etudiants,  
                    ], "contactetudiant_{$anneescolaires->getLibelleannee()}.pdf");
                    break;

                case 'Mesr':
                    $inscription = $inscriptionRepository->findEtudiantsWithMesrByClassAndYear($idAnneescolaires, $idCodclass, $ids); 
                    foreach ($inscription as $inscriptions) {
                        $matetud = $inscriptions->getMatetud();
                        $etudiant = $etudiantRepository->findBy(['matetud' => $matetud]);
                        foreach ($etudiant as $etudiants) {
                        $inscriptions->genreetud = $etudiants->getGenreetud();
                        $inscriptions->datenaiss = $etudiants->getDatenaiss();
                        $inscriptions->nationalite = $etudiants->getNationalite();
                        $inscriptions->anneeobtention = $etudiants->getAnneeobtention();
                        $inscriptions->bac = $etudiants->getBac();
                        $inscriptions->anneeobtbac = $etudiants->getAnneeobtbac();                  
                    }
                    }
                    $this->generatePdf('contactetudiant/printmesr.html.twig', [
                        'anneescolaires' => $anneescolaires,  
                        'codclass' => $codclass,  
                        'siteiua' => $siteiua,  
                        'base_url' => $base_url_image, 
                        'inscription' => $inscription,  
                    ], "contactetudiant_{$anneescolaires->getLibelleannee()}.pdf");
                    break;

                    case 'Naf':
                        $etudiants = $inscriptionRepository->findEtudiantsWithNafByClassAndYear($idAnneescolaires, $idCodclass,$ids); 
                        foreach ($etudiants as $etudiant) {
                            $matetud = $etudiant->getMatetud();
                            $etuds = $etudiantRepository->findBy(['matetud' => $matetud]);
                            foreach ($etuds as $etud) {
                                $etudiant->contactetudiant = $etud->getContactetudiant();
                                $etudiant->celmere = $etud->getCelmere();
                                $etudiant->celpere = $etud->getCelpere();
                                $etudiant->celcorrespondant = $etud->getCelcorrespondant();                 
                        }
                        }
                        $this->generatePdf('contactetudiant/printnaf.html.twig', [
                            'anneescolaires' => $anneescolaires,  
                            'codclass' => $codclass,  
                            'siteiua' => $siteiua,  
                            'base_url' => $base_url_image, 
                            'etudiants' => $etudiants,
                        ], "contactetudiant_{$anneescolaires->getLibelleannee()}.pdf");
                        break;

                default:
                    throw new \InvalidArgumentException('Action non reconnue.');
            }
        }

        // Rendu de la vue par défaut
        return $this->render('contactetudiant/index.html.twig', [
            'titles' => 'Contact etudiant',
            'form' => $form->createView(),
            'etudiants' => $etudiants,  
            'anneescolaires' => $anneescolaires,
            'codclass' => $codclass,
        ]);
    }

    /**
     * Méthode utilitaire pour générer et envoyer un PDF
     */
    private function generatePdf(string $template, array $data, string $filename): void
    {
        $pdfOptions = new Options();
        $pdfOptions->set('defaultFont', 'Arial');

        $dompdf = new Dompdf($pdfOptions);
        $html = $this->renderView($template, $data);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();
        $dompdf->stream($filename, ["Attachment" => false]);
        exit;
    }
}
