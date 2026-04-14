<?php  

namespace App\Controller;  

use App\Form\RecettesType;  
use App\Repository\InscriptionRepository;  
use App\Repository\PaiementRepository;  
use Doctrine\ORM\EntityManagerInterface;  
use Dompdf\Dompdf;  
use Dompdf\Options;  
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;  
use Symfony\Component\HttpFoundation\Request;  
use Symfony\Component\HttpFoundation\Response;  
use Symfony\Component\Routing\Annotation\Route;  

class RecettesController extends AbstractController  
{  
    #[Route('/recettes', name: 'app_recettes')]  
    public function create(Request $request, EntityManagerInterface $entityManager, PaiementRepository $paiementRepository, InscriptionRepository $inscriptionRepository): Response  
    {  
        // Création du formulaire  
        $form = $this->createForm(RecettesType::class);  
        $form->handleRequest($request);  

        if ($form->isSubmitted() && $form->isValid()) {  
            $datdeb = $form->get('datedebut')->getData();  
            $datfin = $form->get('datefin')->getData(); 
            $ids = $this->getUser()->getSiteiua()->getId(); 

            if ($datdeb === null || $datfin === null) {  
                $this->addFlash('error', 'Les deux dates doivent être fournies.');  
                return $this->redirectToRoute('app_recettes');  
            }  

            if ($datfin > $datdeb) {  
                $paiements = $paiementRepository->findByPeriodRecette($datdeb, $datfin,$ids);  
                // Cet exemple suppose que vous récupérez le code de l'année scolaire d'un premier paiement. Ajustez selon votre logique métier.  
                $codeanneescolaire = $paiements[0]->getCodeAnneescolaire(); // Assurez-vous que c'est correct.  

                foreach ($paiements as $paiement) {  
                    $matetud = $paiement->getMatetud();  
                    $inscription = $inscriptionRepository->findOneBy([  
                        'matetud' => $matetud,  
                        'enattente' => 1  
                    ]);  

                    if ($inscription) {  
                        $paiement->nom = $inscription->getNometud();  
                        $paiement->prenom = $inscription->getPrenometud();  
                    }  
                }  

                // Initialiser les cumuls  
                $totalmontantcaisse = 0;  
                $totalmontantespecech = 0;  
                $totalmontantcheque = 0;  
                $totalmontantvirement = 0;  
                $totalmontantautres = 0;  
                $totalmontantimpot = 0;  
                $totalmontantverse = 0;  

                // Calculer le cumul des paiements pour la période  
                foreach ($paiements as $paiement) {  
                    $totalmontantcaisse += $paiement->getMontantcaisse();  
                    $totalmontantespecech += $paiement->getMtespecech();  
                    $totalmontantcheque += $paiement->getMtchequech();  
                    $totalmontantvirement += $paiement->getMtvirementch();  
                    $totalmontantautres += $paiement->getMtautresch();  
                    $totalmontantimpot += $paiement->getMtimpot();  
                    $totalmontantverse += $paiement->getMontantverse();  
                }  

                // Calculer la recette  
                $recette = $totalmontantcaisse   
                    + $totalmontantespecech   
                    + $totalmontantcheque   
                    + $totalmontantvirement   
                    + $totalmontantautres   
                    + $totalmontantimpot   
                    + $totalmontantverse;  

                // Générer le PDF  
                $pdfOptions = new Options();  
                $pdfOptions->set('defaultFont', 'Arial');  
                $dompdf = new Dompdf($pdfOptions);  

                // Préparer le HTML pour le PDF  
                $html = $this->renderView('recettes/print.html.twig', [  
                    'title' => 'Recette sur la période',  
                    'datedebut' => $datdeb,  
                    'datefin' => $datfin,  
                    'paiements' => $paiements,  
                    'totalmontantcaisse' => $totalmontantcaisse,  
                    'totalmontantespecech' => $totalmontantespecech,  
                    'totalmontantcheque' => $totalmontantcheque,  
                    'totalmontantvirement' => $totalmontantvirement,  
                    'totalmontantautre' => $totalmontantautres,  
                    'totalmontantimpot' => $totalmontantimpot,  
                    'totalmontantverser' => $totalmontantverse,  
                    'recette' => $recette, // Recette calculée pour la période  
                    'codeanneescolaire' => $codeanneescolaire, // Année scolaire  
                ]);  

                // Charger le HTML dans Dompdf  
                $dompdf->loadHtml($html);  
                $dompdf->setPaper('A4', 'landscape');  
                $dompdf->render();  

                // Générer et afficher le PDF  
                $dompdf->stream("recette_{$datdeb->format('Y-m-d')}_{$datfin->format('Y-m-d')}.pdf", [  
                    "Attachment" => false  
                ]);  
                exit;  

            } else {  
                $this->addFlash('error', 'La date de fin doit être supérieure à la date de début.');  
            }  
        }  

        // Afficher le formulaire  
        return $this->render('recettes/create.html.twig', [  
            'form' => $form->createView(),  
            'titles' => 'Recette',  
        ]);  
    }  
}