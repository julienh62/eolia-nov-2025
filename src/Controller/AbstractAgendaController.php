<?php

namespace App\Controller;

use App\Service\EventService;
use App\Repository\CalendarRepository;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

abstract class AbstractAgendaController extends AbstractController
{
    protected $eventService;
    protected $calendarRepository;

    public function __construct(EventService $eventService, CalendarRepository $calendarRepository)
    {
        $this->eventService = $eventService;
        $this->calendarRepository = $calendarRepository;
    }

    protected function renderAgendaByCategory(string $categoryTitle): Response
    {
        $image = $this->calendarRepository->getCategoryImage($categoryTitle);
        $data = $this->eventService->getEventData($categoryTitle);
         //dd($data);
        // Set your condition for visibility
        $visible = true; 

        // Check if $image is null and set a default image if needed
        if ($image === null) {
            $image = ['image' => 'default-image.png'];
        }

        return $this->render('agenda/agenda.html.twig', [
            'data' => $data,
            'categoryTitle' => $categoryTitle,
            'image' => $image,
            'visible' => $visible,
        ]);
    }
}
