<?php

namespace App\Controller;

use App\Entity\Horaire;
use App\Repository\HoraireRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Serializer\Normalizer\AbstractNormalizer;


#[Route('/api/horaire', name: 'app_api_horaire_')]
final class HoraireController extends AbstractController
{
    public function __construct(
        private EntityManagerInterface $manager,
        private HoraireRepository $repository,
        private SerializerInterface $serializer,
        private UrlGeneratorInterface $urlGenerator,


    ) {}
    //CREATE
    #[Route(name: 'new', methods: 'POST')]
    public function new(Request $request): JsonResponse
    {
        $horaire = $this->serializer->deserialize($request->getContent(), Horaire::class, 'json');

        // file d'attente pour que tous les new objects en bdd soient listés et suivis par doctrine
        $this->manager->persist($horaire);
        // Push the new objects in the DTB
        $this->manager->flush();

        $responseData = $this->serializer->serialize($horaire, 'json');
        $location = $this->urlGenerator->generate(
            'app_api_horaire_show',
            ['id' => $horaire->getId()],
            UrlGeneratorInterface::ABSOLUTE_URL,
        );
        return new JsonResponse($responseData, Response::HTTP_CREATED, ["Location" => $location], true);
    }

    //READ
    #[Route('/{id}', name: 'show', methods: 'GET')]
    public function show(int $id): JsonResponse
    {

        $horaire = $this->repository->findOneBy(['id' => $id]);
        if ($horaire) {
            $responseData = $this->serializer->serialize($horaire, 'json');
            return new JsonResponse($responseData, Response::HTTP_OK, [], true);
        }

        return new JsonResponse(null, Response::HTTP_NOT_FOUND);
    }

    //UPDATE
    #[Route('/{id}', name: 'edit', methods: 'PUT')]
    public function edit(int $id, Request $request): JsonResponse
    {

        $horaire = $this->repository->findOneBy(['id' => $id]);

        if ($horaire) {
            $horaire = $this->serializer->deserialize(
                $request->getContent(),
                Horaire::class,
                'json',
                [AbstractNormalizer::OBJECT_TO_POPULATE => $horaire]
            );


            $this->manager->flush();
            return new JsonResponse(null, Response::HTTP_NO_CONTENT);
        }
        return new JsonResponse(null, Response::HTTP_NOT_FOUND);
    }
    //DELETE
    #[Route('/{id}', name: 'delete', methods: 'DELETE')]
    public function delete(int $id): JsonResponse
    {

        $horaire = $this->repository->findOneBy(['id' => $id]);

        if ($horaire) {

            $this->manager->remove($horaire);
            $this->manager->flush();

            return new JsonResponse(null, Response::HTTP_NO_CONTENT);
        }
        return new JsonResponse(null, Response::HTTP_NOT_FOUND);
    }
}
