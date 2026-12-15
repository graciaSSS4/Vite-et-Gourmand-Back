<?php

namespace App\DataFixtures;

use App\Entity\Horaire;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class HoraireFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {

        foreach (['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi', 'Dimanche'] as $jour) {
            $horaire = (new Horaire())
                ->setJour("$jour")
                ->setHeureOuverture("12:00")
                ->setHeureFermeture("23:00");

            // $product = new Product();
            // $manager->persist($product);
            $manager->persist($horaire);
        }
        $manager->flush();
    }
}
