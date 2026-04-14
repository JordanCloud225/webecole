<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class EtatecheanceController extends AbstractController
{
    #[Route('/etatecheance', name: 'app_etatecheance')]
    public function index(): Response
    {
        return $this->render('etatecheance/index.html.twig', [
            'controller_name' => 'EtatecheanceController',
        ]);
    }
}
