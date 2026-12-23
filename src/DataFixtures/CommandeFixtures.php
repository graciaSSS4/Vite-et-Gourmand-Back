<?php

namespace App\DataFixtures;

use App\Entity\Commande;
use App\Entity\Menu;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class CommandeFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $menus = [
            $this->getReference(MenuFixtures::MENU_NOEL_REFERENCE, Menu::class),
            $this->getReference(MenuFixtures::MENU_EVENEMENT_REFERENCE, Menu::class),
            $this->getReference(MenuFixtures::MENU_PACQUES_REFERENCE, Menu::class),
            $this->getReference(MenuFixtures::MENU_TEAM_BUILDING_REFERENCE, Menu::class),
        ];

        //Commande

        for ($i = 1; $i <= 20; $i++) {
            $client = $this->getReference("client_" . random_int(1, UserFixtures::USER_NB_CLIENTS), User::class);

            $commande = (new Commande())

                ->setNumeroCommande("CMD-$i")
                ->setDateCommande(new \DateTime('2026-12-01'))
                ->setDatePrestation(new \DateTime('2026-12-24'))
                ->setHeureLivraison('12:00')
                ->setPrixMenu(150)
                ->setNombrePersonne(6)
                ->setprixLivraison(5)
                ->setStatut('en attente de validation')
                ->setPretMateriel(false)
                ->setRestitutionMateriel(false)
                ->setUser($client)
                ->setMenu($menus[$i % 4]);

            $manager->persist($commande);
        }

        $manager->flush();
    }
    public function getDependencies(): array
    {
        return [
            UserFixtures::class,
            MenuFixtures::class,
        ];
    }
}
