<?php

namespace App\Controller;

use App\Form\ProvenancetudType;
use App\Repository\EtudiantRepository;
use App\Repository\InscriptionRepository;
use App\Service\PDFService;
use Dompdf\Dompdf;
use Dompdf\Options;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ProvenancetudController extends AbstractController
{
    private $PDFService;

    public function __construct(PDFService $PDFService)
    {
        $this->PDFService = $PDFService;
    }
    #[Route('/provenancetud', name: 'app_provenancetud')]
    public function provenanceetud(Request $request, InscriptionRepository $inscriptionRepository, EtudiantRepository $etudiantRepository): Response
    {
        $ids = $this->getUser()->getSiteiua()->getId();
        $form = $this->createForm(ProvenancetudType::class,null,['ids' => $ids]);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $choix = $request->request->all('provenancetud')['choix'];
            $objtannee = $form->get('anneescolaire')->getData();
            $annee = $objtannee->getId();
            $annees = $objtannee->getLibelleannee();
            $ids = $this->getUser()->getSiteiua()->getId();
            $matetud = null;
            $inscription = null;

            if ($choix === 'ecole') {
                $objtecole =  $form->get('ecoletudiant')->getData();
                $etudiant = [];

                if (!empty($objtecole)) {
                    $ecole = $objtecole->getEcoleprove();
                    $inscription = $inscriptionRepository->findBy(['anneescolaires' => $annee, 'enattente' => 1, 'siteiua' => $ids, 'desister' => 0]);
                    foreach ($inscription as $inscriptions) {
                        $matetud = $inscriptions->getMatetud();
                        $etudiants = $etudiantRepository->findBy(['matetud' =>  $matetud, 'ecoleprove' => $ecole], ['nometud' => 'ASC']);
                        if (!empty($etudiants)) {
                            $etudiant = array_merge($etudiant, $etudiants);
                        }
                    }
                } else {
                    $inscription = $inscriptionRepository->findBy(['anneescolaires' => $annee, 'enattente' => 1, 'siteiua' => $ids, 'desister' => 0]);
                    foreach ($inscription as $inscriptions) {
                        $matetud = $inscriptions->getMatetud();
                        $etudiants = $etudiantRepository->findby(['matetud' =>  $matetud], ['nometud' => 'ASC']);
                        if (!empty($etudiants)) {
                            $etudiant = array_merge($etudiant, $etudiants);
                        }
                    }
                }
                $siteiua = $this->getUser()->getSiteiua();
                $base_url_image = $this->PDFService->getlogo();

                $pdfOptions = new Options();
                $pdfOptions->set('defaultFont', 'Arial');
                $dompdf = new Dompdf($pdfOptions);
                // Préparer le HTML pour le PDF
                $html = $this->renderView('provenancetud/printecole.html.twig', [
                    'titles' => 'PROVENANCE ET LISTE DES CONTACTS',
                    'etudiant' => $etudiant,
                    'ecole' => $ecole,
                    'annees' => $annees,
                    'base_url' => $base_url_image,
                    'siteiua' => $siteiua,
                ]);
                // Charger le HTML dans Dompdf
                $dompdf->loadHtml($html);
                $dompdf->setPaper('A4', 'portrait');
                $dompdf->render();

                $dompdf->stream("Liste de provenance.pdf", [
                    'Attachment' => false
                ]);
                exit;
            } elseif ($choix === 'ville') {
                $etudiant = [];
                $objtville = $form->get('villetudiant')->getData();
                if (!empty($objtville)) {
                    $ville = $objtville->getVillebac();
                    $inscription = $inscriptionRepository->findBy(['anneescolaires' => $annee, 'enattente' => 1, 'siteiua' => $ids, 'desister' => 0]);
                    foreach ($inscription as $inscriptions) {
                        $matetud = $inscriptions->getMatetud();
                        $etudiants = $etudiantRepository->findBy(['matetud' =>  $matetud, 'villebac' => $ville], ['nometud' => 'ASC']);
                        if (!empty($etudiants)) {
                            $etudiant = array_merge($etudiant, $etudiants);
                        }
                    }
                } else {
                    $inscription = $inscriptionRepository->findBy(['anneescolaires' => $annee, 'enattente' => 1, 'siteiua' => $ids, 'desister' => 0]);
                    foreach ($inscription as $inscriptions) {
                        $matetud = $inscriptions->getMatetud();
                        $etudiants = $etudiantRepository->findBy(['matetud' =>  $matetud], ['nometud' => 'ASC']);
                        if (!empty($etudiants)) {
                            $etudiant = array_merge($etudiant, $etudiants);
                        }
                    }
                }
                $siteiua = $this->getUser()->getSiteiua();
                $base_url_image = $this->PDFService->getlogo();

                $pdfOptions = new Options();
                $pdfOptions->set('defaultFont', 'Arial');
                $dompdf = new Dompdf($pdfOptions);
                // Préparer le HTML pour le PDF
                $html = $this->renderView('provenancetud/printville.html.twig', [
                    'titles' => 'PROVENANCE ET LISTE DES CONTACTS',
                    'etudiant' => $etudiant,
                    'ville' => $ville,
                    'annees' => $annees,
                    'base_url' => $base_url_image,
                    'siteiua' => $siteiua,
                ]);
                // Charger le HTML dans Dompdf
                $dompdf->loadHtml($html);
                $dompdf->setPaper('A4', 'portrait');
                $dompdf->render();

                $dompdf->stream("Liste de provenance.pdf", [
                    'Attachment' => false
                ]);
                exit;
            }
        }
        return $this->render('provenancetud/index.html.twig', [
            'titles' => 'Provenance des  étudiants',
            'form' => $form,
        ]);
    }
}
