<?php

namespace App\Service;

use App\Entity\Tide;
use Doctrine\ORM\EntityManagerInterface;

class TideImporterService
{
    private $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    public function importTides(array $tidesData): void
    {
        foreach ($tidesData as $tideData) {
            // Extraction de la date et des marées à partir des données
            $day = $tideData['date'];
            $tides = $tideData['tides'];

            // Vérifier si la date est vide ou nulle
            if (!empty($day)) {
                // Convertir la chaîne de date en objet DateTime en spécifiant le format
                $dateTime = new \DateTime($day->format('Y-m-d'));


                if ($dateTime === false) {
                    throw new \Exception("Erreur lors de la conversion de la date : $day");
                }

                // Parcourir les marées et les traiter
                foreach ($tides as $tide) {
                    $heureBasse = $this->parseTime($tide["Marée basse"]);
                    $heureHaute = $this->parseTime($tide["Marée haute"]);
                    $coeff = $tide["coeff"];

                    // Créer une nouvelle entité Tide et la sauvegarder
                    $newTide = new Tide();
                    $newTide->setDate($dateTime);
                    $newTide->setHeureBasse($heureBasse);
                    $newTide->setHeureHaute($heureHaute);
                    $newTide->setCoeff($coeff);

                    $this->entityManager->persist($newTide);
                }

                // Flush des changements une fois toutes les marées traitées
                $this->entityManager->flush();
            } else {
                // Gérer le cas où la date est vide ou nulle
                throw new \Exception("La date est vide ou nulle : $day");
            }
        }
    }

    private function parseTime(string $time): \DateTime
    {
        // Extraction de l'heure et de la minute de la chaîne
        $matches = [];
        preg_match('/(\d{2})h(\d{2})/', $time, $matches);
        $hour = $matches[1];
        $minute = $matches[2];

        // Création et retour de l'objet DateTime
        return new \DateTime("today $hour:$minute");
    }

    private function parseHauteur(string $data): string
    {
        // Extraction de la hauteur de la chaîne
        $matches = [];
        preg_match('/\(([\d.]+m)\)/', $data, $matches);

        // Retour de la hauteur
        return $matches[1];
    }
}
