<?php

namespace App\DataFixtures;

use App\Entity\Allergene;
use App\Entity\Plat;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class PlatFixtures extends Fixture implements DependentFixtureInterface
{

    public const ADMIN_ROLE_REFERENCE = 'ROLE_ADMIN';
    public const EMPLOYEE_ROLE_REFERENCE = 'ROLE_EMPLOYEE';
    public const CLIENT_ROLE_REFERENCE = 'ROLE_CLIENT';

    public function load(ObjectManager $manager): void
    {
        $allergeneGluten = $this->getReference(AllergeneFixtures::ALLERGENE_GLUTEN_REFERENCE, Allergene::class);
        $allergeneArachides = $this->getReference(AllergeneFixtures::ALLERGENE_ARACHIDES_REFERENCE, Allergene::class);
        $allergeneLait = $this->getReference(AllergeneFixtures::ALLERGENE_LAIT_REFERENCE, Allergene::class);
        $allergeneCeleri = $this->getReference(AllergeneFixtures::ALLERGENE_CELERI_REFERENCE, Allergene::class);
        $allergeneMoutarde = $this->getReference(AllergeneFixtures::ALLERGENE_MOUTARDE_REFERENCE, Allergene::class);
        $allergeneFruitsACoque = $this->getReference(AllergeneFixtures::ALLERGENE_FRUITS_A_COQUE_REFERENCE, Allergene::class);
        $allergeneSoja = $this->getReference(AllergeneFixtures::ALLERGENE_SOJA_REFERENCE, Allergene::class);
        $allergeneSesame = $this->getReference(AllergeneFixtures::ALLERGENE_SESAME_REFERENCE, Allergene::class);
        $allergeneOeufs = $this->getReference(AllergeneFixtures::ALLERGENE_OEUFS_REFERENCE, Allergene::class);


        //ENTREES
        $plat = (new Plat())
         ->setTitrePlat("Noix de Saint-Jacques poêlée")
         ->setPhoto("image/noixstjacques.jpg")
         ->addAllergene($allergeneSesame);

            $manager->persist($plat);

            // other fixtures can get this object using the UserFixtures::ADMIN_USER_REFERENCE constant
            $this->addReference(self::PLAT_ENTREE_REFERENCE, $roleAdmin);

              $plat = (new Plat())
         ->setTitrePlat("Noix de Saint-Jacques poêlée")
         ->setPhoto("image/noixstjacques.jpg")
         ->addAllergene($allergeneSesame);

            $manager->persist($plat);

            // other fixtures can get this object using the UserFixtures::ADMIN_USER_REFERENCE constant
            $this->addReference(self::PLAT_ENTREE_REFERENCE, $roleAdmin);
            
            //PLATS
        }
        for ($i = 1; $i <= 18; $i++) {
            $plat = (new Plat())
                ->setTitrePlat("Entrée $i")
                ->setPhoto("image/plat$i.jpg")
                ->addAllergene($allergeneSesame);

            $manager->persist($plat);

            // other fixtures can get this object using the UserFixtures::ADMIN_USER_REFERENCE constant
            $this->addReference(self::PLAT_ROLE_REFERENCE, $roleAdmin);
        }

        //DESSERTS
        for ($i = 1; $i <= 18; $i++) {
            $plat = (new Plat())
                ->setTitrePlat("Entrée $i")
                ->setPhoto("image/plat$i.jpg")
                ->addAllergene($allergeneSesame);

            $manager->persist($plat);

            // other fixtures can get this object using the UserFixtures::ADMIN_USER_REFERENCE constant
            $this->addReference(self::PLAT_ROLE_REFERENCE, $roleAdmin);
        }
        $manager->flush();
    }
    public function getDependencies(): array
    {
        return [
            AllergeneFixtures::class,
        ];
    }
}
