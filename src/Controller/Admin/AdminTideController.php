<?php

namespace App\Controller\Admin;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Annotation\Route;
use App\Repository\TideRepository;
use App\Service\TideImporterService;
use App\Command\ImportTidesCommand;
use Symfony\Component\HttpFoundation\Response;

class AdminTideController extends AbstractController
{
    private $tideImporterService;
    private $importTidesCommand;

    public function __construct(TideImporterService $tideImporterService, ImportTidesCommand $importTidesCommand)
    {
        $this->tideImporterService = $tideImporterService;
        $this->importTidesCommand = $importTidesCommand;
    }

    /**
     * @Route("admin/tides", name="tides")
     */
    public function index(TideRepository $tideRepository)
    {
        // Créer des instances vides de InputInterface et OutputInterface
        $input = new \Symfony\Component\Console\Input\ArrayInput([]);
        $output = new \Symfony\Component\Console\Output\BufferedOutput();

        // Exécuter la commande ImportTidesCommand en utilisant la méthode execute()
        $this->importTidesCommand->run($input, $output);

        // Récupérer les marées depuis la base de données
        $tides = $tideRepository->findAll();

        // Afficher le résultat dans votre vue
        return $this->render('admin/admin_tide/index.html.twig', [
            'tides' => $tides,
            'output' => $output->fetch(), // Récupérer le contenu de la sortie
        ]);
    }
}
