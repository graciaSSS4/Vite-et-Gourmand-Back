<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Routing\Attribute\Route;


#[Route('/api/contact', name: 'app_api_contact_')]
final class ContactController extends AbstractController
{
    //CREATE
    #[Route(name: 'new', methods: 'POST')]
    public function new(MailerInterface $mailer): JsonResponse
    {
        //Transformation du json en tableau
        $data = json_decode($request->getContent(), true);
    }
}
