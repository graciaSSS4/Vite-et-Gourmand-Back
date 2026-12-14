<?php

namespace App\Controller;

use App\Entity\User;
use App\Repository\RoleRepository;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\{JsonResponse, Request, Response};
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Serializer\Normalizer\AbstractNormalizer;
use Symfony\Component\Serializer\SerializerInterface;

#[Route('/api', name: 'app_api_')]
final class SecurityController extends AbstractController
{
    public function __construct(
        private EntityManagerInterface $manager,
        private SerializerInterface $serializer,
        private RoleRepository $roleRepository,
        private UserRepository $userRepository,

    ) {}
    //SINGIN
    #[Route('/registration', name: 'registration', methods: 'POST')]


    public function resgiter(Request $request, UserPasswordHasherInterface $userPasswordHasher): JsonResponse
    {
        $user = $this->serializer->deserialize($request->getContent(), User::class, 'json');
        $user->setPassword($userPasswordHasher->hashpassword($user, $user->getPassword()));

        $role = $this->roleRepository->findOneBy(['libelle' => 'ROLE_CLIENT']);
        $user->setRole($role);
        // file d'attente pour que tous les new objects en bdd soient listés et suivis par doctrine
        $this->manager->persist($user);
        // Push the new objects in the DTB
        $this->manager->flush();
        return new JsonResponse(
            ['user' => $user->getUserIdentifier(), 'apiToken' => $user->getApiToken(), 'roles' => $user->getRoles()],
            Response::HTTP_CREATED
        );
    }

    //LOGIN
    #[Route('/login', name: 'login', methods: 'POST')]
    public function login(#[CurrentUser] ?User $user): JsonResponse
    {
        if (null === $user) {
            return new JsonResponse([
                'message' => 'missing credentials',
            ], Response::HTTP_UNAUTHORIZED);
        }

        return new JsonResponse(
            [
                'user' => $user->getUserIdentifier(),
                'apiToken' => $user->getApiToken(),
                'roles' => $user->getRoles()
            ],
        );
    }

    //ACCOUNT/ME
    #[Route('/account/me', name: 'me', methods: 'GET')]
    public function me(): JsonResponse
    {

        $user = $this->getUser();

        $responseData = $this->serializer->serialize($user, 'json', ['groups' => 'user:read']);
        return new JsonResponse($responseData, Response::HTTP_OK, [], true);
    }

    //UPDATE
    #[Route('/account/edit', name: 'edit', methods: 'PUT')]
    public function edit(Request $request, UserPasswordHasherInterface $userPasswordHasher): JsonResponse
    {

        $user = $this->getUser();

        $user = $this->serializer->deserialize(
            $request->getContent(),
            User::class,
            'json',
            [AbstractNormalizer::OBJECT_TO_POPULATE => $user]
        );
        //Transformation du json en tableau
        $data = json_decode($request->getContent(), true);
        if (isset($data['password'])) {
            $user->setPassword($userPasswordHasher->hashPassword($user, $user->getPassword()));
        }
        $this->manager->flush();
        return new JsonResponse(null, Response::HTTP_NO_CONTENT);
    }

    //DELETE
    #[Route('/account/delete', name: 'delete', methods: 'DELETE')]
    public function delete(Request $request): JsonResponse
    {

        $user = $this->getUser();

        if ($user) {

            $this->manager->remove($user);
            $this->manager->flush();

            return new JsonResponse(null, Response::HTTP_NO_CONTENT);
        }
        return new JsonResponse(null, Response::HTTP_UNAUTHORIZED);
    }
}
