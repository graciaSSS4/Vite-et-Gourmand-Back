<?php

namespace App\Controller;

use App\Entity\Plat;
use App\Repository\AllergeneRepository;
use App\Repository\PlatRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Serializer\Normalizer\AbstractNormalizer;


#[Route('/api/plat', name: 'app_api_plat_')]
final class PlatController extends AbstractController
{
    public function __construct(
        private EntityManagerInterface $manager,
        private PlatRepository $repository,
        private SerializerInterface $serializer,
        private UrlGeneratorInterface $urlGenerator,
        private AllergeneRepository $allergeneRepository,


    ) {}
    //CREATE
    #[Route(name: 'new', methods: 'POST')]
    public function new(Request $request): JsonResponse
    {
        $plat = $this->serializer->deserialize($request->getContent(), Plat::class, 'json');
        //Transformation du json en tableau
        $data = json_decode($request->getContent(), true);

        //Affecter un allergene  à un plat
        foreach ($data['allergeneIds'] as $id) {
            $allergene = $this->allergeneRepository->find($id);
            //Mise à jour de la relation
            $plat->addAllergene($allergene);
        }
        // file d'attente pour que tous les new objects en bdd soient listés et suivis par doctrine
        $this->manager->persist($plat);
        // Push the new objects in the DTB
        $this->manager->flush();

        $responseData = $this->serializer->serialize($plat, 'json', ['groups' => 'plat:read']);
        $location = $this->urlGenerator->generate(
            'app_api_plat_show',
            ['id' => $plat->getId()],
            UrlGeneratorInterface::ABSOLUTE_URL,
        );
        return new JsonResponse($responseData, Response::HTTP_CREATED, ["Location" => $location], true);
    }

    //READ
    #[Route('/{id}', name: 'show', methods: 'GET')]
    public function show(int $id): JsonResponse
    {

        $plat = $this->repository->findOneBy(['id' => $id]);
        if ($plat) {
            $responseData = $this->serializer->serialize($plat, 'json', ['groups' => 'plat:read']);
            return new JsonResponse($responseData, Response::HTTP_OK, [], true);
        }

        return new JsonResponse(null, Response::HTTP_NOT_FOUND);
    }

    //UPDATE
    #[Route('/{id}', name: 'edit', methods: 'PUT')]
    public function edit(int $id, Request $request): JsonResponse
    {

        $plat = $this->repository->findOneBy(['id' => $id]);

        if ($plat) {
            $plat = $this->serializer->deserialize(
                $request->getContent(),
                Plat::class,
                'json',
                [AbstractNormalizer::OBJECT_TO_POPULATE => $plat]
            );
            //Transformation du json en tableau
            $data = json_decode($request->getContent(), true);
            if (isset($data['allergeneIds'] as $id)){
                
            $this->manager->clear($allergene);
            
            //Affecter un allergene  à un plat
            foreach ($data['allergeneIds'] as $id) {
                $allergene = $this->allergeneRepository->find($id);
                //Mise à jour de la relation
                $plat->addAllergene($allergene);
            }
            }
            $this->manager->flush();
            return new JsonResponse(null, Response::HTTP_NO_CONTENT);
        }
        return new JsonResponse(null, Response::HTTP_NOT_FOUND);
    }
    //DELETE
    #[Route('/{id}', name: 'delete', methods: 'DELETE')]
    public function delete(int $id): JsonResponse
    {

        $plat = $this->repository->findOneBy(['id' => $id]);

        if ($plat) {

            $this->manager->remove($plat);
            $this->manager->flush();

            return new JsonResponse(null, Response::HTTP_NO_CONTENT);
        }
        return new JsonResponse(null, Response::HTTP_NOT_FOUND);
    }
}
