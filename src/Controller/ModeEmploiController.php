<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class ModeEmploiController extends AbstractController
{
    #[Route('/modeEmploi', name: 'app_mode_emploi')]
    public function index(): Response
    {
        
        return $this->render('modeEmploi/modeEmploi.html.twig', [
         
        ]);
    }
}
