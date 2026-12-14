<?php

namespace App\Controller;

use App\Entity\Menu;
use App\Repository\MenuRepository;
use App\Repository\RegimeRepository;
use App\Repository\ThemeRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Serializer\Normalizer\AbstractNormalizer;

#[OA\Tag(name: 'Menus')]
#[Route('/api/menu', name: 'app_api_menu_')]
final class MenuController extends AbstractController
{
    public function __construct(
        private EntityManagerInterface $manager,
        private MenuRepository $repository,
        private SerializerInterface $serializer,
        private UrlGeneratorInterface $urlGenerator,
        private ThemeRepository $themeRepository,
        private RegimeRepository $regimeRepository,

    ) {}
    //CREATE
    #[Route(name: 'new', methods: 'POST')]
    public function new(Request $request): JsonResponse
    {
        $menu = $this->serializer->deserialize($request->getContent(), Menu::class, 'json');
        //Transformation du json en tableau
        $data = json_decode($request->getContent(), true);
        //Affecter un theme  à un menu
        $theme = $this->themeRepository->find($data['themeId']);
        //Mise à jour de la relation
        $menu->setTheme($theme);
        //Affecter un regime à un menu
        $regime = $this->regimeRepository->find($data['regimeId']);
        //Mise à jour de la relation
        $menu->setRegimeEntity($regime);

        // file d'attente pour que tous les new objects en bdd soient listés et suivis par doctrine
        $this->manager->persist($menu);
        // Push the new objects in the DTB
        $this->manager->flush();

        $responseData = $this->serializer->serialize($menu, 'json', ['groups' => 'menu:read']);
        $location = $this->urlGenerator->generate(
            'app_api_menu_show',
            ['id' => $menu->getId()],
            UrlGeneratorInterface::ABSOLUTE_URL,
        );
        return new JsonResponse($responseData, Response::HTTP_CREATED, ["Location" => $location], true);
    }

    //READ ALL
    #[Route(name: 'index', methods: 'GET')]
    public function index(): JsonResponse
    {
        $menu = $this->repository->findAll();

        $responseData = $this->serializer->serialize($menu, 'json', ['groups' => 'menu:read']);
        return new JsonResponse($responseData, Response::HTTP_OK, [], true);
    }

    //READ ONE
    /**
     * Afficher un menu par son id
     */
    #[Route('/{id}', name: 'show', methods: 'GET')]

    #[OA()]
    public function show(int $id): JsonResponse
    {

        $menu = $this->repository->findOneBy(['id' => $id]);
        if ($menu) {
            $responseData = $this->serializer->serialize($menu, 'json', ['groups' => 'menu:read']);
            return new JsonResponse($responseData, Response::HTTP_OK, [], true);
        }

        return new JsonResponse(null, Response::HTTP_NOT_FOUND);
    }

    //UPDATE
    #[Route('/{id}', name: 'edit', methods: 'PUT')]
    public function edit(int $id, Request $request): JsonResponse
    {

        $menu = $this->repository->findOneBy(['id' => $id]);

        if ($menu) {
            $menu = $this->serializer->deserialize(
                $request->getContent(),
                Menu::class,
                'json',
                [AbstractNormalizer::OBJECT_TO_POPULATE => $menu]
            );
            //Transformation du json en tableau
            $data = json_decode($request->getContent(), true);
            //Affecter un theme  à un menu
            $theme = $this->themeRepository->find($data['themeId']);
            //Mise à jour de la relation
            $menu->setTheme($theme);
            //Affecter un regime à un menu
            $regime = $this->regimeRepository->find($data['regimeId']);
            //Mise à jour de la relation
            $menu->setRegimeEntity($regime);

            $this->manager->flush();
            return new JsonResponse(null, Response::HTTP_NO_CONTENT);
        }
        return new JsonResponse(null, Response::HTTP_NOT_FOUND);
    }
    //DELETE
    #[Route('/{id}', name: 'delete', methods: 'DELETE')]
    public function delete(int $id): JsonResponse
    {

        $menu = $this->repository->findOneBy(['id' => $id]);

        if ($menu) {

            $this->manager->remove($menu);
            $this->manager->flush();

            return new JsonResponse(null, Response::HTTP_NO_CONTENT);
        }
        return new JsonResponse(null, Response::HTTP_NOT_FOUND);
    }
}
