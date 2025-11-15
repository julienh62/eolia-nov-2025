<?php

namespace App\Controller\Admin;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class AdminModeEmploiController extends AbstractController
{
    #[Route('/admin/modeEmploi', name: 'app_admin_mode_emploi')]
    public function index(): Response
    {
        return $this->render('admin/modeEmploi.html.twig', [
         
        ]);
    }
}
