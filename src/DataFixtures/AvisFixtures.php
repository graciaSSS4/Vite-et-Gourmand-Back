<?php

namespace App\DataFixtures;

use App\Entity\Avis;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class AvisFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $client1 = $this->getReference('client_1', User::class);
        $client2 = $this->getReference('client_2', User::class);


        //client 1
        $avis = (new Avis())
            ->setNote("3")
            ->setDescription("desciption")
            ->setStatut('validé')
            ->setUser($client1);

        $manager->persist($avis);

        //client 2
        $avis = (new Avis())
            ->setNote("5")
            ->setDescription("desciption")
            ->setStatut('en attente')
            ->setUser($client2);

        $manager->persist($avis);

        $manager->flush();
    }
    public function getDependencies(): array
    {
        return [
            UserFixtures::class,
        ];
    }
}
