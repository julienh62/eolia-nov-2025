<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use App\Form\ContactType;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email; 
use Symfony\Component\HttpFoundation\Request;

class ContactController extends AbstractController
{
    #[Route('/contact', name: 'app_contact_form')]
    public function contactForm(Request $request, MailerInterface $mailer): Response
    {
        $form = $this->createForm(ContactType::class);
        $form->handleRequest($request);
    
        if ($form->isSubmitted() && $form->isValid()) {
            // Récupérez les données du formulaire
            $formData = $form->getData();

              // Vérifier le champ honeypot
                if (!empty($formData['website'])) {
                    // Le formulaire est probablement soumis par un bot
                    return $this->redirectToRoute('app_contact_form');
            }



            $objetDuMessage = $formData['objetDuMessage'];
            $name = $formData['name'];
            $phone = $formData['phone'];
            $userEmail = $formData['email']; // Utilisez $userEmail pour l'e-mail de l'utilisateur
            $message = $formData['message'];
    
            // Utilisez une adresse e-mail autorisée par IONOS comme expéditeur
            $fromEmail = 'basenautique@jereservemonactivite.fr'; // Adresse IONOS autorisée
    
            // Créez l'e-mail
            $email = (new Email())
                ->from($fromEmail) // Utilisez l'adresse IONOS autorisée comme expéditeur
                ->to('basenautique@jereservemonactivite.fr')
                ->subject('Nouvelle soumission de formulaire de contact')
                ->text('Name: ' . $name . PHP_EOL .
                'objetDuMessage: ' . $objetDuMessage . PHP_EOL .
                'phone: ' . $phone . PHP_EOL .
                'E-mail: ' . $userEmail . PHP_EOL . // Utilisez $userEmail pour l'e-mail de l'utilisateur  
                'Message: ' . $message);
    
            // Ajoutez l'adresse e-mail de l'utilisateur en tant que réponse
            $email->replyTo($userEmail); // Utilisez $userEmail pour l'e-mail de l'utilisateur

            // Envoyez l'e-mail
            $mailer->send($email);
            
            $this->addFlash('success', 'Votre message a été envoyé avec succès.');
            // Custom confirmation message
            $confirmationMessage = 'Nous vous remercions de votre confiance. Notre équipe vous répondra très bientôt. Bien cordialement.';
    
            // Send a confirmation email to the user
            $userEmail = $formData['email'];
            $confirmationEmail = (new Email())
                ->from('basenautique@jereservemonactivite.fr') // Replace with your email address
                ->to($userEmail) // Use the user's email address as the recipient
                ->subject('Confirmation de soumission de formulaire de contact')
                ->text($confirmationMessage);
    
            $mailer->send($confirmationEmail);
    
            return $this->redirectToRoute('app_contact_form');
        }
    
        return $this->render('contact/contact_form.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}    