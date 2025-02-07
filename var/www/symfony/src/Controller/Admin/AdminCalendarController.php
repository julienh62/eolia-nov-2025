<?php

namespace App\Controller\Admin;

use App\Entity\Calendar;
use App\Entity\Activity;
use App\Entity\Staff;
use App\Service\StaffAssignmentValidator;
use App\Form\CalendarType;
use App\Form\ActivityEditType;
use App\Form\StaffScheduleEditType;
use App\Service\Formatdate;
use App\Entity\StaffSchedule;
use App\Repository\CalendarRepository;
use App\Repository\ActivityRepository;
use Doctrine\ORM\EntityManagerInterface;
use App\Repository\StaffScheduleRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;



class AdminCalendarController extends AbstractController
{

    #[Route('admin/createCalendarChoose', name: 'app_admin_formChooseCalendar')]
    public function chooseLocationForm(Request $request): Response
    {
        $clickedDate = $request->cookies->get('clickedDate');
        // dd($clickedDate);
        
        return $this->render('admin/admin_calendar/chooseCalendar.html.twig', [
            'clickedDate' => $clickedDate]);
    }



    #[Route('/admin/calendar/new/{typeCalendar}', name: 'app_admin_calendar_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager, StaffAssignmentValidator $validator, string $typeCalendar): Response
    {
        $calendarClass = "App\\Entity\\" . $typeCalendar;
        $calendar = new $calendarClass();

        $clickedDate = $request->query->get('clickedDate');

        $formClass = "App\\Form\\" . $typeCalendar . "Type";
        $form = $this->createForm(
            $formClass,
            $calendar,
            ['clickedDate' => $clickedDate]
        );
        
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            foreach ($calendar->getStaffs() as $staff) {
                if ($validator->hasConflict($staff, $calendar)) {
                    $this->addFlash('error', "Le staff {$staff->getFullName()} est déjà assigné à un autre événement pour cet horaire.");
                    return $this->render('admin/admin_calendar/new.html.twig', [
                        'calendar' => $calendar,
                        'form' => $form->createView(),
                    ]);
                }
                $calendar->addStaff($staff);
            }

            $entityManager->persist($calendar);
            $entityManager->flush();

            $response = new RedirectResponse($this->generateUrl('app_admin_agenda'));
            $response->headers->clearCookie('clickedDate');

            return $response;
        }

        return $this->render('admin/admin_calendar/new.html.twig', [
            'calendar' => $calendar,
            'form' => $form->createView(),
        ]);
    }

    

    #[Route('admin/calendar/{id}', name: 'app_admin_calendar_show', methods: ['GET'])]
    public function show(Calendar $calendar): Response
    {
        return $this->render('admin/admin_calendar/show.html.twig', [
            'calendar' => $calendar,
        ]);
    }


    #[Route('admin/edit/{id}/{typeCalendar}', name: 'admin_calendar_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, EntityManagerInterface $entityManager, string $typeCalendar, int $id): Response
    {
        $calendar = $entityManager->getRepository("App\\Entity\\" . $typeCalendar)->find($id);
          
        if (!$calendar) {
            throw $this->createNotFoundException('Calendar not found');
        }
    
        $form = $this->createForm(
            "App\\Form\\" . $typeCalendar . "Type",
            $calendar
        );
    
        $form->handleRequest($request);
    
        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();
    
            return $this->redirectToRoute('app_admin_agenda');
        }
    
        return $this->render('admin/admin_calendar/edit.html.twig', [
            'calendar' => $calendar,
            'form' => $form->createView(),
        ]);
    }


    #[Route('admin/{id}/edit', name: 'admin_activity_edit', methods: ['GET', 'POST'], priority: 2)]
    public function activityEdit(Request $request, Calendar $calendar, CalendarRepository $calendarRepository): Response
    {
        $form = $this->createForm(ActivityEditType::class, $calendar);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

       
            $calendarRepository->save($calendar, true);

            return $this->redirectToRoute('app_admin_agenda', [], Response::HTTP_SEE_OTHER);
        }

        return $this->renderForm('admin/calendar/edit.html.twig', [
            'calendar' => $calendar,
            'form' => $form,
        ]);
    }
    
    #[Route('admin/{id}/editstaffschedule', name: 'admin_staffschedule_edit', methods: ['GET', 'POST'], priority: 2)]
    public function staffEdit(Request $request, Calendar $calendar, CalendarRepository $calendarRepository): Response
    {

          // Obtenez le nom de la classe de l'entité Calendar
          $typeCalendar = (new \ReflectionClass($calendar))->getShortName();

        $form = $this->createForm(StaffScheduleEditType::class, $calendar);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

       
            $calendarRepository->save($calendar, true);

            return $this->redirectToRoute('app_admin_agenda', [], Response::HTTP_SEE_OTHER);
        }

        return $this->renderForm('admin/calendar/staff_schedule_edit.html.twig', [
            'calendar' => $calendar,
            'form' => $form,
            'typeCalendar' => $typeCalendar
        ]);
    }
    

    
    #[Route('admin/calendardelete/{id}', name: 'admin_calendar_delete', methods: ['POST'])]
    public function delete(Request $request, CalendarRepository $calendarRepository, Calendar $calendar,$id,  EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$calendar->getId(), $request->request->get('_token'))) {
         // Dissocier les membres du personnel associés au calendrier
         $staffs = $calendar->getStaffs();
         foreach ($staffs as $staff) {
             $calendar->removeStaff($staff); // Dissocie seulement l'association
         }
           
         // Enregistrer les modifications pour les dissociations
         // Attention à l'odre dans lequel on modifie et on flush
         $entityManager->flush();
 
         // Maintenant, supprimer les éléments liés au calendrier
         $purchaseItems = $calendar->getPurchaseItems();
         if ($purchaseItems !== null) {
             foreach ($purchaseItems as $purchaseItem) {
                 $entityManager->remove($purchaseItem);
             }
         }
 
         // Enregistrer les modifications pour la suppression des éléments liés
         $entityManager->flush();
 
         // Enfin, supprimer le calendrier
         $entityManager->remove($calendar);
         $entityManager->flush();
     }

        return $this->redirectToRoute('app_admin_agenda', [], Response::HTTP_SEE_OTHER);
    }
}
