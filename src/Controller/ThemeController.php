<?php

namespace App\Controller;

use App\Entity\Theme;
use App\Repository\ThemeRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\SerializerInterface;


#[Route('/api/theme', name: 'app_api_theme_')]
final class ThemeController extends AbstractController
{
    public function __construct(
        private ThemeRepository $repository,
        private SerializerInterface $serializer,
    ) {}

    //READ ALL
    #[Route(name: 'index', methods: 'GET')]
    public function index(): JsonResponse
    {

        $theme = $this->repository->findAll();
        if ($theme) {
            $responseData = $this->serializer->serialize($theme, 'json', ['groups' => 'theme:read']);
            return new JsonResponse($responseData, Response::HTTP_OK, [], true);
        }

        return new JsonResponse(null, Response::HTTP_NOT_FOUND);
    }

    //READ ONE
    #[Route('/{id}', name: 'show', methods: 'GET')]
    public function show(int $id): JsonResponse
    {

        $theme = $this->repository->findOneBy(['id' => $id]);
        if ($theme) {
            $responseData = $this->serializer->serialize($theme, 'json', ['groups' => 'theme:read']);
            return new JsonResponse($responseData, Response::HTTP_OK, [], true);
        }

        return new JsonResponse(null, Response::HTTP_NOT_FOUND);
    }
}
