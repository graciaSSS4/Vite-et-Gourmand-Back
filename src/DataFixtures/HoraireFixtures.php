<?php

namespace App\DataFixtures;

use App\Entity\Horaire;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class HoraireFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {

        for ($i = 1; $i <= 7; $i++) {
            $horaire = (new Horaire())
                ->setJour("Jour $i")
                ->setHeureOuverture("12:00")
                ->setHeureFermeture("23:00");

            // $product = new Product();
            // $manager->persist($product);
            $manager->persist($horaire);
        }
        $manager->flush();
    }
}
