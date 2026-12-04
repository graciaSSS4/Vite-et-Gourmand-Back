<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;
use Symfony\Component\Routing\Attribute\Route;


#[Route('/api/contact', name: 'app_api_contact_')]
final class ContactController extends AbstractController
{
    //CREATE
    #[Route(name: 'new', methods: 'POST')]
    public function new(Request $request, MailerInterface $mailer): JsonResponse
    {
        //Transformation du json en tableau
        $data = json_decode($request->getContent(), true);

        $email = new Email()
            ->from('noreply@viteandgourmand.com')
            ->to('contact@viteandgourmand.com')
            ->replyTo($data['email'])
            ->subject($data['titre'])
            ->text($data['description']);


        $mailer->send($email);

        return new JsonResponse(['message' => 'Votre message a bien été envoyé !'], Response::HTTP_OK);
    }
}
