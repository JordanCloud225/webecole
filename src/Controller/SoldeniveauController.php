<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class SoldeniveauController extends AbstractController
{
    #[Route('/soldeniveau', name: 'app_soldeniveau')]
    public function index(): Response
    {
        return $this->render('soldeniveau/index.html.twig', [
            'controller_name' => 'SoldeniveauController',
        ]);
    }
}
