<?php

namespace App\Controller\Admin;

use \DateTime;
use App\Entity\Payment;
use App\Entity\User;
use App\Form\PaymentType;
use App\Entity\PurchaseItem;
use App\Entity\Purchase;
use App\Repository\UserRepository;
use App\Service\Formatdate;
use App\Repository\PaymentRepository;
use App\Repository\PurchaseItemRepository;
use App\Service\PaymentService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\String\Slugger\SluggerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\JsonResponse;

  

class AdminPaymentFilterController extends AbstractController
{

#[Route('admin/paymentFilter', name: 'paymentFilter', methods: ['GET', 'POST'], priority: 2)]
public function index(PaymentRepository $paymentRepository, Formatdate $formatdateService,
UserRepository $userRepository, Request $request): Response
{
    $payments = $paymentRepository->findAll();

    setlocale(LC_TIME, 'fr_FR');

    // Formate les dates avec le service Formatdate
    foreach ($payments as $payment) {
        $payment->formattedStartDate = $formatdateService->formatCustomDate($payment->getCreated());
        $payment->formattedEndDate = $formatdateService->formatCustomDate($payment->getCreated());
    }

    $users = $userRepository->findAll();

    return $this->render('admin/admin_payment/paymentFilter/index.html.twig', [
        'payments' => $payments,
        

    ]);
}

#[Route('/filterDate', name: 'filterDate', methods: ['GET', 'POST'], priority: 2)]
public function filterDatePay(PaymentRepository $paymentRepository, Formatdate $formatdateService,
UserRepository $userRepository, Request $request): JsonResponse
{
   // $payments = $paymentRepository->findAll();
    $users = $userRepository->findAll();
    
    // Récupérer les paramètres de filtre depuis la requête
    $filter = $request->get("filter");
    $begin = $request->get("begin");
    $end = $request->get("end");
    $id = $request->get("id");
  
    //dd($begin);
    // Filtrer les paiements  en fonction des paramètres
    $paymentsFilter = $paymentRepository->filter($filter, $begin, $end,$id);
    //dd($paymentsFilters);
    $ids = [];
        foreach ($paymentsFilter as $payment) {
            $ids[] = $payment['id'];
        }
     // dd($ids);
    $detailPaymentsFilter = $paymentRepository->getDetailPaymentsFilter($paymentsFilter, $ids);
      // dd($detailPaymentsFilter);

      // Formater les dates des séances avec le service Formatdate
      foreach ($detailPaymentsFilter as &$paymentData) {
        $formattedStartDate = $formatdateService->formatCustomDate($paymentData['created']);
        $formattedEndDate = $formatdateService->formatCustomDate($paymentData['created']);
       
        // Ajouter les dates formatées au tableau de données
        $paymentData['formattedStartDate'] = $formattedStartDate;
        $paymentData['formattedEndDate'] = $formattedEndDate;
        $paymentData['value'] = $paymentData['value'];
        $paymentData['title'] = $paymentData['title'];
        $paymentData['fullName'] = $paymentData['fullName'];
        $paymentData['userId'] = $paymentData['userId'];
        $paymentData['email'] = $paymentData['email'];
        $paymentData['id'] = $paymentData['id'];
    
         // Ajouter l'URL pour la séance en utilisant son ID
         $paymentData['url'] = $this->generateUrl('admin_paiement_show', ['id' => $paymentData['id']]);
         // dd($paymentData['url']);


        }

        // Renvoyer les résultats de la recherche au format JSON
        return new JsonResponse([
            'payments' => $detailPaymentsFilter,
           
        ]);
  }

  
#[Route('admin/paymentShow/{id}', name: 'admin_paiement_show', methods: ['GET', 'POST'], priority: -1)]
public function show(PaymentRepository $paymentRepository, Request $request, $id): Response


{
    
   
    $payments = $paymentRepository->findAll();
    //dd($payment);




    $detailPayment = $paymentRepository->getDetailPayment($id);
    //dd($detailPayment);
    
   

    return $this->render('admin/admin_payment/showPayment.html.twig', [
       'detailPayment' => $detailPayment,
       // 'price'  => $price
     
    ]);
}



}