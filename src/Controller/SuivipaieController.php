<?php  

namespace App\Controller;  

use App\Form\SuivipaieType;  
use App\Repository\PaiementRepository;  
use App\Repository\InscriptionRepository;  
use Doctrine\ORM\EntityManagerInterface;  
use Dompdf\Dompdf;  
use Dompdf\Options;  
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;  
use Symfony\Component\HttpFoundation\Request;  
use Symfony\Component\HttpFoundation\Response;  
use Symfony\Component\Routing\Annotation\Route;  

class SuivipaieController extends AbstractController  
{  
    #[Route('/suivipaie', name: 'app_suivipaie')]  
    public function create(Request $request, EntityManagerInterface $entityManager, PaiementRepository $paiementRepository, InscriptionRepository $inscriptionRepository): Response  
    {  
        $form = $this->createForm(SuivipaieType::class);  
        $form->handleRequest($request);  

        if ($form->isSubmitted() && $form->isValid()) {  
            // Récupérer les données du formulaire  
            $anneescolaire = $form->get('anneescolaire')->getData();  
            $anneescolaires = $anneescolaire->getLibelleannee();
            $matetud = $form->get('matetud')->getData();  

            // Vérifier que les données sont valides  
            if (!empty($anneescolaire) AND !empty($matetud)) {  
                // Récupérer l'ID de l'année scolaire sélectionnée  
            $matetuds = $matetud->getMatetud();      
            $codeanneescolaire = $anneescolaire->getId();  
            $ids = $this->getUser()->getSiteiua()->getId();
            // Récupérer l'inscription de l'étudiant (nom et prénom)  
            $inscription = $inscriptionRepository->findBySuiviPaie($codeanneescolaire, $matetuds,$ids);  

            $montant = null;  
            $totalPaye = 0;  
                $montant = $inscription->getMontant();  

            // Récupérer les paiements avec les critères définis  
            $paiements = $paiementRepository->findBy(['codeanneescolaire' => $anneescolaires, 'matetud' => $matetuds]);  

            // Initialisation des variables  
            $date = 0;  
            $nrecu = 0;  
            $report = 0;  
            $montantverser = 0;  

            // Boucler sur les paiements et récupérer les informations  
            foreach ($paiements as $paiement) {  
                $totalPaye += $paiement->getMontantverse();  
                $date = $paiement->getDatepaiement();  
                $inscription->numrecu = $paiement->getNumrecu();  
                $inscription->reports = $paiement->getReports();  
                $inscription->montantverse = $paiement->getMontantverse();
                $inscription->datepai = $paiement->getDatepaiement();  

            }  
            // Calculer le solde : montant total à payer - total payé  
            $solde = $montant - $totalPaye;  
            // Générer le PDF avec les informations  
            $pdfOptions = new Options();  
            $pdfOptions->set('defaultFont', 'Arial');  
            $dompdf = new Dompdf($pdfOptions);  
            // Préparer le HTML pour le PDF  
            $html = $this->renderView('suivipaie/print.html.twig', [  
                'titles' => 'Suivi du Paiement',  
                'inscription'=> $inscription,
                'anneescolaire' => $anneescolaires,  
                'matricule' => $matetuds,  
                'montant' => $montant,  
                'Datepaiement' => $date,  
                'Numrecu' => $nrecu,  
                'Report' => $report,  
                'montantverser' => $montantverser,  
                'totalPaye' => $totalPaye,  
                'solde' => $solde,  
                'paiements' => $paiements,  
            ]);  

            // Charger le HTML dans Dompdf  
            $dompdf->loadHtml($html);  
            $dompdf->setPaper('A4', 'portrait');  
            $dompdf->render();  

            // Générer et afficher le PDF  
            $dompdf->stream("SUIVI DES VERSEMENT.pdf", [  
                "Attachment" => false  
            ]);  
            exit;  

            } else if(!empty($anneescolaire) AND $matetud == null) 
            {
                $montant = 0;
                $totalpaye = 0;
    
                // Récupérer l'ID de l'année scolaire sélectionnée  
                $codeanneescolaire = $anneescolaire->getId();  
                // Récupérer l'inscription de l'étudiant (nom et prénom)  
                $inscription = $inscriptionRepository->findBySuiviPaies ($codeanneescolaire); 
                foreach ($inscription as $inscriptions)
                {
                    $matetud = $inscriptions->getMatetud();
                    $paiement=$paiementRepository->findBy(['matetud' => $matetud]);
                    foreach ($paiement as $paiements) {  
                        $totalpaye += $paiements->getMontantverse();  
                        $date = $paiements->getDatepaiement();  
                        $inscriptions->numrecu = $paiements->getNumrecu();  
                        $inscriptions->reports = $paiements->getReports();  
                        $inscriptions->montantverse = $paiements->getMontantverse();
                        $inscriptions->datepaiement = $paiements->getDatepaiement(); 
                    }
                }
               
                $solde = $montant - $totalpaye; 
                 // Générer le PDF avec les informations  
                 $pdfOptions = new Options();  
                 $pdfOptions->set('defaultFont', 'Arial');  
                 $dompdf = new Dompdf($pdfOptions);  
     
                 // Préparer le HTML pour le PDF  
                 $html = $this->renderView('suivipaie/print1.html.twig', [  
                     'title' => 'Suivi du Paiement',  
                     'inscription'=> $inscription,
                     'anneescolaire' => $anneescolaires,  
                     'montant' => $montant,   
                     'totalPaye' => $totalpaye,  
                     'solde' => $solde,  
                     'paiements' => $paiements,  
                 ]);  
     
                 // Charger le HTML dans Dompdf  
                 $dompdf->loadHtml($html);  
                 $dompdf->setPaper('A4', 'portrait');  
                 $dompdf->render();  
     
                 // Générer et afficher le PDF  
                 $dompdf->stream("SUIVI DES VERSEMENTS.pdf", [  
                     "Attachment" => false  
                 ]);  
                 exit; 
            }

            
        }  

        // Afficher le formulaire  
        return $this->render('suivipaie/index.html.twig', [  
            'form' => $form->createView(),  
            'titles' => 'Suivi des Paiements',  
        ]);  
    }  

    #[Route('/suivipaie/get-student', name: 'get_student_data', methods: ['POST'])]  
    public function getStudentData(Request $request, InscriptionRepository $inscriptionRepository): Response  
    {  
        $data = json_decode($request->getContent(), true);  
        $matricule = $data['matricule'] ?? null;  
        $anneescolaireId = $data['anneescolaire'] ?? null;  

        // Validation des paramètres  
        if (!$matricule || !$anneescolaireId) {  
            return $this->json(['error' => 'Paramètres manquants.'], Response::HTTP_BAD_REQUEST);  
        }  

        // Rechercher l'inscription  
        $inscription = $inscriptionRepository->findOneBy([  
            'matetud' => $matricule,  
            'anneescolaires' => $anneescolaireId,  
        ]);  

        if (!$inscription) {  
            return $this->json(['error' => 'Aucune inscription trouvée.'], Response::HTTP_NOT_FOUND);  
        }  

        // Retourner les données de l'identité  
        return $this->json([  
            'identite' => $inscription->getNometud() . ' ' . $inscription->getPrenometud(),  
        ]);  
    }  
}