<?php

namespace App\Controller;

use App\Entity\Role;
use App\Repository\RoleRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\SerializerInterface;


#[Route('/api/role', name: 'app_api_role_')]
final class RoleController extends AbstractController
{
    public function __construct(
        private RoleRepository $repository,
        private SerializerInterface $serializer,
    ) {}

    //READ ALL
    #[Route(name: 'index', methods: 'GET')]
    public function index(): JsonResponse
    {

        $role = $this->repository->findAll();
        if ($role) {
            $responseData = $this->serializer->serialize($role, 'json', ['groups' => 'role:read']);
            return new JsonResponse($responseData, Response::HTTP_OK, [], true);
        }

        return new JsonResponse(null, Response::HTTP_NOT_FOUND);
    }

    //READ ONE
    #[Route('/{id}', name: 'show', methods: 'GET')]
    public function show(int $id): JsonResponse
    {

        $role = $this->repository->findOneBy(['id' => $id]);
        if ($role) {
            $responseData = $this->serializer->serialize($role, 'json', ['groups' => 'role:read']);
            return new JsonResponse($responseData, Response::HTTP_OK, [], true);
        }

        return new JsonResponse(null, Response::HTTP_NOT_FOUND);
    }
}
