<?php

namespace App\Controller;

use App\Entity\Commande;
use App\Repository\CommandeRepository;
use App\Repository\MenuRepository;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Serializer\Normalizer\AbstractNormalizer;


#[Route('/api/commande', name: 'app_api_commande_')]
final class CommandeController extends AbstractController
{
    public function __construct(
        private EntityManagerInterface $manager,
        private CommandeRepository $repository,
        private SerializerInterface $serializer,
        private UrlGeneratorInterface $urlGenerator,
        private MenuRepository $menuRepository,

    ) {}
    //CREATE
    #[Route(name: 'new', methods: 'POST')]
    public function new(Request $request): JsonResponse
    {
        $commande = $this->serializer->deserialize($request->getContent(), Commande::class, 'json');
        //Transformation du json en tableau
        $data = json_decode($request->getContent(), true);
        //Affecter un menu  à une commande
        $menu = $this->menuRepository->find($data['menuId']);
        //Mise à jour de la relation
        $commande->setMenu($menu);
        $user = $this->getUser();
        //Mise à jour de la relation
        $commande->setUser($user);

        // file d'attente pour que tous les new objects en bdd soient listés et suivis par doctrine
        $this->manager->persist($commande);
        // Push the new objects in the DTB
        $this->manager->flush();

        $responseData = $this->serializer->serialize($commande, 'json', ['groups' => 'commande:read']);
        $location = $this->urlGenerator->generate(
            'app_api_commande_show',
            ['id' => $commande->getId()],
            UrlGeneratorInterface::ABSOLUTE_URL,
        );
        return new JsonResponse($responseData, Response::HTTP_CREATED, ["Location" => $location], true);
    }

    //READ
    #[Route('/{id}', name: 'show', methods: 'GET')]
    public function show(int $id): JsonResponse
    {

        $commande = $this->repository->findOneBy(['id' => $id]);
        if ($commande) {
            $responseData = $this->serializer->serialize($commande, 'json', ['groups' => 'commande:read']);
            return new JsonResponse($responseData, Response::HTTP_OK, [], true);
        }

        return new JsonResponse(null, Response::HTTP_NOT_FOUND);
    }

    //UPDATE
    #[Route('/{id}', name: 'edit', methods: 'PUT')]
    public function edit(int $id, Request $request): JsonResponse
    {

        $commande = $this->repository->findOneBy(['id' => $id]);

        if ($commande) {
            $commande = $this->serializer->deserialize(
                $request->getContent(),
                Commande::class,
                'json',
                [AbstractNormalizer::OBJECT_TO_POPULATE => $commande]
            );
            //Transformation du json en tableau
            $data = json_decode($request->getContent(), true);
            //Affecter un menu  à une commande
            $menu = $this->menuRepository->find($data['menuId']);
            //Mise à jour de la relation
            $commande->setMenu($menu);

            $this->manager->flush();
            return new JsonResponse(null, Response::HTTP_NO_CONTENT);
        }
        return new JsonResponse(null, Response::HTTP_NOT_FOUND);
    }
    //DELETE
    #[Route('/{id}', name: 'delete', methods: 'DELETE')]
    public function delete(int $id): JsonResponse
    {

        $commande = $this->repository->findOneBy(['id' => $id]);

        if ($commande) {

            $this->manager->remove($commande);
            $this->manager->flush();

            return new JsonResponse(null, Response::HTTP_NO_CONTENT);
        }
        return new JsonResponse(null, Response::HTTP_NOT_FOUND);
    }
}
