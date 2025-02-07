<?php

namespace App\Command;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\HttpFoundation\Response;
use App\Service\TideImporterService;

class ImportTidesCommand extends Command
{
    protected static $defaultName = 'app:import-tides';

    private $tideImporterService;

    public function __construct(TideImporterService $tideImporterService)
    {
        $this->tideImporterService = $tideImporterService;
        parent::__construct();
    }

    protected function configure()
    {
        $this
            ->setDescription('Importe les données des marées dans la base de données');
    }

    protected function execute(InputInterface $input, OutputInterface $output)
    {
        $tidesData = [
            [
                'date' => '2024-05-01',
                'tides' => [
                    ["Marée basse" => "00h57", "Marée haute" => "06h44", "coeff" => 42],
                    ["Marée basse" => "13h45", "Marée haute" => "19h34", "coeff" => 46]
                ]
            ],
            [
                'date' => '2024-05-02',
                'tides' => [
                    ["Marée basse" => "02h30", "Marée haute" => "08h18", "coeff" => 52],
                    ["Marée basse" => "15h19", "Marée haute" => "20h56", "coeff" => 59]
                ]
            ],
            [
                'date' => '2024-05-03',
                'tides' => [
                    ["Marée basse" => "03h59", "Marée haute" => "09h33", "coeff" => 67],
                    ["Marée basse" => "16h35", "Marée haute" => "22h00", "coeff" => 74]
                ]
            ],
            [
                'date' => '2024-05-04',
                'tides' => [
                    ["Marée basse" => "05h07", "Marée haute" => "10h34", "coeff" => 81],
                    ["Marée basse" => "17h39", "Marée haute" => "22h53", "coeff" => 87]
                ]
            ],
          
            
        ];
        

       // Convertir les chaînes de date en objets DateTime
       foreach ($tidesData as &$tide) {
        $tide['date'] = new \DateTime($tide['date']);
    }

    // Appel du service pour importer les données des marées
    $this->tideImporterService->importTides($tidesData);

    // Affichage du succès dans la sortie du terminal
    $output->writeln('Les données des marées ont été importées avec succès.');

    return Command::SUCCESS;
}
}