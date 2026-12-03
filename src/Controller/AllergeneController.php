<?php

namespace App\Controller;

use App\Entity\Allergene;
use App\Repository\AllergeneRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\SerializerInterface;


#[Route('/api/allergene', name: 'app_api_allergene_')]
final class AllergeneController extends AbstractController
{
    public function __construct(
        private AllergeneRepository $repository,
        private SerializerInterface $serializer,
    ) {}

    //READ ALL
    #[Route(name: 'index', methods: 'GET')]
    public function index(): JsonResponse
    {

        $allergene = $this->repository->findAll();
        if ($allergene) {
            $responseData = $this->serializer->serialize($allergene, 'json', ['groups' => 'allergene:read']);
            return new JsonResponse($responseData, Response::HTTP_OK, [], true);
        }

        return new JsonResponse(null, Response::HTTP_NOT_FOUND);
    }

    //READ ONE
    #[Route('/{id}', name: 'show', methods: 'GET')]
    public function show(int $id): JsonResponse
    {

        $allergene = $this->repository->findOneBy(['id' => $id]);
        if ($allergene) {
            $responseData = $this->serializer->serialize($allergene, 'json', ['groups' => 'allergene:read']);
            return new JsonResponse($responseData, Response::HTTP_OK, [], true);
        }

        return new JsonResponse(null, Response::HTTP_NOT_FOUND);
    }
}
