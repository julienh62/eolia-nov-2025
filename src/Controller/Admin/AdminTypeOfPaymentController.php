<?php


namespace App\Controller\Admin;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use App\Form\TypeOfPaymentType;
use App\Entity\TypeOfPayment;
use Doctrine\ORM\EntityManagerInterface;
use App\Repository\TypeOfPaymentRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class AdminTypeOfPaymentController extends AbstractController
{
    #[Route('admin/typeofpayment', name: 'app_admin_typeofpayment_index')]
    public function index(TypeOfPaymentRepository $typeOfPaymentRepository): Response
    {
        $typeOfPayments = $typeOfPaymentRepository->findAll(); 
       // dd($typeOfPayments);
        return $this->render('admin/admin_typeofpayment/index.html.twig', [
            'typeOfPayments' => $typeOfPayments,
        ]);
    }
    #[Route('admin/typeofpayment/new', name: 'app_admin_typeofpayment_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $typeOfPayment = new TypeOfPayment();
        $form = $this->createForm(TypeOfPaymentType::class, $typeOfPayment);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($typeOfPayment);
            $entityManager->flush();

            return $this->redirectToRoute('app_admin_typeofpayment_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->renderForm('admin/admin_typeofpayment/new.html.twig', [
            'typeofpayment' => $typeOfPayment,
            'form' => $form,
        ]);
    }
    #[Route('admin/typeofpayment/{id}/edit', name: 'app_admin_typeofpayment_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, TypeOfPayment $typeOfPayment, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(TypeOfPaymentType::class, $typeOfPayment);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_admin_typeofpayment_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->renderForm('admin/admin_typeofpayment/edit.html.twig', [
            'typeOfPayment' => $typeOfPayment,
            'form' => $form,
        ]);
    }

    #[Route('admin/typeofpayment/{id}', name: 'app_admin_typeofpayment_delete', methods: ['POST'])]
    public function delete(Request $request, TypeOfPayment $typeOfPayment, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$typeOfPayment->getId(), $request->request->get('_token'))) {
            $entityManager->remove($typeOfPayment);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_admin_typeofpayment_index', [], Response::HTTP_SEE_OTHER);
    }
}



