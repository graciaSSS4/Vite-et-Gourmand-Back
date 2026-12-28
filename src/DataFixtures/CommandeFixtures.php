<?php

namespace App\DataFixtures;

use App\Entity\Commande;
use App\Entity\Menu;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;
use Faker;

class CommandeFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $faker = Faker\Factory::create('fr_FR');

        $menus = [
            $this->getReference(MenuFixtures::MENU_NOEL_REFERENCE, Menu::class),
            $this->getReference(MenuFixtures::MENU_EVENEMENT_REFERENCE, Menu::class),
            $this->getReference(MenuFixtures::MENU_PACQUES_REFERENCE, Menu::class),
            $this->getReference(MenuFixtures::MENU_TEAM_BUILDING_REFERENCE, Menu::class),
        ];

        //Commande

        for ($i = 1; $i <= 20; $i++) {

            $datecommands = $faker->dateTimeBetween('-1 year', '+2 months');

            $client = $this->getReference("client_" . random_int(1, UserFixtures::USER_NB_CLIENTS), User::class);

            $commande = (new Commande())

                ->setNumeroCommande("CDM-$i")
                ->setDateCommande($datecommands)
                ->setDatePrestation($faker->dateTimeInInterval($datecommands, '+2 months'))
                ->setHeureLivraison('12:00')
                ->setPrixMenu(150)
                ->setNombrePersonne(6)
                ->setprixLivraison(5)
                ->setStatut($faker->randomElement(['en attente de validation', 'accepté', 'modifié', 'en préparation', 'en cours de livraison', 'livré', 'en attente du retour matériel', 'terminé', 'annulé']))
                ->setPretMateriel($faker->boolean())
                ->setRestitutionMateriel($faker->boolean())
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
