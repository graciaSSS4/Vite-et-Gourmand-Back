<?php

namespace App\Controller;

use App\Entity\Regime;
use App\Repository\RegimeRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\SerializerInterface;


#[Route('/api/regime', name: 'app_api_regime_')]
final class RegimeController extends AbstractController
{
    public function __construct(
        private RegimeRepository $repository,
        private SerializerInterface $serializer,
    ) {}

    //READ ALL
    #[Route(name: 'index', methods: 'GET')]
    public function index(): JsonResponse
    {

        $regime = $this->repository->findAll();
        if ($regime) {
            $responseData = $this->serializer->serialize($regime, 'json', ['groups' => 'regime:read']);
            return new JsonResponse($responseData, Response::HTTP_OK, [], true);
        }

        return new JsonResponse(null, Response::HTTP_NOT_FOUND);
    }

    //READ ONE
    #[Route('/{id}', name: 'show', methods: 'GET')]
    public function show(int $id): JsonResponse
    {

        $regime = $this->repository->findOneBy(['id' => $id]);
        if ($regime) {
            $responseData = $this->serializer->serialize($regime, 'json', ['groups' => 'regime:read']);
            return new JsonResponse($responseData, Response::HTTP_OK, [], true);
        }

        return new JsonResponse(null, Response::HTTP_NOT_FOUND);
    }
}
