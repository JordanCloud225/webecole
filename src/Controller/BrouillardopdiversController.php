<?php

namespace App\Controller;

use App\Form\DatdebDatfinType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class BrouillardopdiversController extends AbstractController
{
    #[Route('/brouillardopdivers', name: 'app_brouillardopdivers')]
    public function index(Request $request): Response
    {
        $form = $this->createForm(DatdebDatfinType::class);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) 
        {
            $datdeb = $form->get('datdeb')->getData();
            $datfin = $form->get('datfin')->getData();
            $action = $request->request->get('action');

            if ($action == 'LibSimple')
            {
                echo "Etat inachevé";
            } else if($action == 'NometLib')
            {
                echo "Etat inachevé";
            }
        }
        return $this->render('brouillardopdivers/index.html.twig', [
            'titles' => 'Brouillard opdivers',
            'form' => $form,
        ]);
    }
}
