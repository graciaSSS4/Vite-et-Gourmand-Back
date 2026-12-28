<?php

namespace App\DataFixtures;

use App\Entity\Avis;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;
use Faker;

class AvisFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $faker = Faker\Factory::create('fr_FR');

        for ($i = 1; $i <= 20; $i++) {
            $client = $this->getReference("client_" . random_int(1, UserFixtures::USER_NB_CLIENTS), User::class);


            //client
            $avis = (new Avis())
                ->setNote($faker->numberBetween(1, 5))
                ->setDescription($faker->realText(50))
                ->setStatut($faker->randomElement(['validé',  'en attente']))
                ->setUser($client);

            $manager->persist($avis);
        }
        $manager->flush();
    }
    public function getDependencies(): array
    {
        return [
            UserFixtures::class,
        ];
    }
}
