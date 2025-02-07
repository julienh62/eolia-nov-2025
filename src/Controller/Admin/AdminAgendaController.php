<?php

namespace App\Controller\Admin;

use App\Repository\ActivityRepository;
use App\Repository\CalendarRepository;
use App\Repository\TideRepository;
use Symfony\Component\Serializer\Encoder\JsonEncoder;
use Symfony\Component\Serializer\Normalizer\ObjectNormalizer;
use Symfony\Component\Serializer\Serializer;
use App\Repository\PurchaseItemRepository;
use Symfony\Component\HttpClient\HttpClient;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Serializer\SerializerInterface;


    

class AdminAgendaController extends AbstractController
{

    private $serializer;

    public function __construct(SerializerInterface $serializer)
    {
        $this->serializer = $serializer;
    }

    #[Route('admin/agenda', name: 'app_admin_agenda')]
    public function index(Request $request, TideRepository $tideRepository,CalendarRepository $calendarRepository,PurchaseItemRepository $purchaseItemRepository): Response
    {
        $tides = $tideRepository->findAll();
        $heuresBassesParJour = []; // Initialisation du tableau pour stocker les heures de marée basse
    
        // Organiser les marées par date
        foreach ($tides as $tide) {
            $date = $tide->getDate()->format('Y-m-d'); // Format YYYY-MM-DD
            $heureBasse = $tide->getHeureBasse()->format('H:i');
    
            // Ajouter l'heure de marée basse seulement si elle n'existe pas déjà pour cette date
            if (!in_array($heureBasse, $heuresBassesParJour[$date] ?? [])) {
                $heuresBassesParJour[$date][] = $heureBasse;
            }
        }
    
        // Maintenant, $heuresBassesParJour contient les heures de marée basse uniques par jour
       // dd($heuresBassesParJour);
    
      
    // Encodage des données en JSON
    $horairesMaréeBasseJson = json_encode($heuresBassesParJour);

    // Maintenant, $horairesMaréeBasseJson contient les heures de marée basse par jour encodées en JSON
   // dd($horairesMaréeBasseJson);

   /*    // Pour chaque marée basse, préparez les données
       foreach ($tides as $tide) {
           $heureBasse = $tide->getHeureBasse()->format('H:i'); // Format HH:mm
           $date = $tide->getDate()->format('Y-m-d'); // Format YYYY-MM-DD
   
           // Ajoutez les horaires de marée basse à votre tableau horairesMaréeBasse
           $horairesMaréeBasse[$date] = $heureBasse;

        // Encodez votre tableau PHP en JSON une fois que vous avez terminé de le construire
           $horairesMaréeBasseJson = $this->serializer->serialize($horairesMaréeBasse, 'json');

         

       }  */


        $events = $calendarRepository->findAll();
     // dd($events);
        $rdvs = [];
        
        foreach ($events as $event) {
            $staffCollection = $event->getStaffs();
            $staffNames = [];

            
            $startISO8601 = $event->getStart()->format('Y-m-d\TH:i:sP'); // Format ISO 8601 avec le fuseau horaire
            $endISO8601 = $event->getEnd()->format('Y-m-d\TH:i:sP');

            
            foreach ($staffCollection as $staff) {
                $staffNames[] = $staff->getFullName();
            }
        
            $staffFullName = implode(', ', $staffNames);


            $colorSettings = $event->getCategory()->getCategorySetting();
            //dd($colorSettings);
  
            if ($colorSettings) {
               $backGroundColor = $colorSettings->getBackGroundColor();
               $borderColor = $colorSettings->getBorderColor();
               $textColor = $colorSettings->getTextColor();
           } else {
               // Définissez des valeurs par défaut au cas où CategorySetting n'est pas défini pour cette catégorie
               $backGroundColor = '#d3dce3';
               $borderColor = '#ffffff';
               $textColor = '#000000';
           }
        
            if ($event instanceof \App\Entity\Activity) {
                $resultquery = $purchaseItemRepository->getPurchaseQuantitySum($event->getId());
                //dd($resultquery);
                $quantityCommanded = $resultquery['quantity'];
    

                $rdvs[] = [
                    'id' => $event->getId(),
                    'start' => $startISO8601,
                      'end' => $endISO8601,
                    'stock' => $event->getStock(),
                    'staffs' => $staffFullName,
                    'title' => $event->getTitle(),
                    'annulation' => $event->isAnnulation(),
                 //   'tideBasse' => $event->getHeureBasse(),
                    // Utilisation des couleurs pour Activity (s'il y en a)
                    'backgroundColor' => $backGroundColor,
                    'borderColor' => $borderColor,
                      'textColor' => $textColor,
                      'quantityCommanded' => $quantityCommanded,
                ];
            } elseif ($event instanceof \App\Entity\StaffSchedule) {
                $colorSettings = $event->getCategory()->getCategorySetting();
                $resultquerye=$event->getId();
              

                $rdvs[] = [
                    'id' => $event->getId(),
                    'start' => $startISO8601,
                    'end' => $endISO8601,
                    'staffs' => $staffFullName,
                    'title' => $event->getTitle(),
                    // Utilisation des couleurs pour StaffSchedule
                    'backgroundColor' => $backGroundColor,
                    'borderColor' => $borderColor,
                      'textColor' => $textColor,
                ];
            }
        }
        
        return $this->render('admin/admin_agenda/index.html.twig', [
            'data' => json_encode($rdvs),
            'horairesMaréeBasse' => $horairesMaréeBasseJson,            ]);
    }
}