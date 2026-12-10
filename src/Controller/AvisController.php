<?php

namespace App\Controller;

use App\Entity\Avis;
use App\Repository\AvisRepository;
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


#[Route('/api/avis', name: 'app_api_avis_')]
final class AvisController extends AbstractController
{
    public function __construct(
        private EntityManagerInterface $manager,
        private AvisRepository $repository,
        private SerializerInterface $serializer,
        private UrlGeneratorInterface $urlGenerator,


    ) {}
    //CREATE
    #[Route(name: 'new', methods: 'POST')]
    public function new(Request $request): JsonResponse
    {
        $avis = $this->serializer->deserialize($request->getContent(), Avis::class, 'json');

        //Affecter
        $user = $this->getUser();
        //Mise à jour de la relation
        $avis->setUser($user);


        $avis->setStatut('en attente');
        // file d'attente pour que tous les new objects en bdd soient listés et suivis par doctrine
        $this->manager->persist($avis);
        // Push the new objects in the DTB
        $this->manager->flush();

        $responseData = $this->serializer->serialize($avis, 'json', ['groups' => 'avis:read']);
        $location = $this->urlGenerator->generate(
            'app_api_avis_show',
            ['id' => $avis->getId()],
            UrlGeneratorInterface::ABSOLUTE_URL,
        );
        return new JsonResponse($responseData, Response::HTTP_CREATED, ["Location" => $location], true);
    }

    //READ ALL
    #[Route(name: 'index', methods: 'GET')]
    public function index(): JsonResponse
    {

        $avis = $this->repository->findBy(['statut' => 'validé']);

        $responseData = $this->serializer->serialize($avis, 'json', ['groups' => 'avis:read']);
        return new JsonResponse($responseData, Response::HTTP_OK, [], true);
    }

    //IN WAITING
    #[Route('/en-attente', name: 'en_attente', methods: 'GET')]
    public function enAttente(): JsonResponse
    {

        $avis = $this->repository->findBy(['statut' => 'en attente']);

        $responseData = $this->serializer->serialize($avis, 'json', ['groups' => 'avis:read']);
        return new JsonResponse($responseData, Response::HTTP_OK, [], true);
    }

    //READ ONE
    #[Route('/{id}', name: 'show', methods: 'GET')]
    public function show(int $id): JsonResponse
    {

        $avis = $this->repository->findOneBy(['id' => $id]);
        if ($avis) {
            $responseData = $this->serializer->serialize($avis, 'json', ['groups' => 'avis:read']);
            return new JsonResponse($responseData, Response::HTTP_OK, [], true);
        }

        return new JsonResponse(null, Response::HTTP_NOT_FOUND);
    }


    //UPDATE
    #[Route('/{id}/valider', name: 'edit', methods: 'PUT')]
    public function valider(int $id): JsonResponse
    {

        $avis = $this->repository->findOneBy(['id' => $id]);
        if ($avis) {
            $avis->setStatut('validé');

            $this->manager->flush();
            return new JsonResponse(null, Response::HTTP_NO_CONTENT);
        }
        return new JsonResponse(null, Response::HTTP_NOT_FOUND);
    }

    //DELETE
    #[Route('/{id}', name: 'delete', methods: 'DELETE')]
    public function delete(int $id): JsonResponse
    {

        $avis = $this->repository->findOneBy(['id' => $id]);

        if ($avis) {

            $this->manager->remove($avis);
            $this->manager->flush();

            return new JsonResponse(null, Response::HTTP_NO_CONTENT);
        }
        return new JsonResponse(null, Response::HTTP_NOT_FOUND);
    }
}
