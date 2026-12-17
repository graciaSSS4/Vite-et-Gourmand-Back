<?php

namespace App\DataFixtures;

use App\Entity\Allergene;
use App\Entity\Plat;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class PlatFixtures extends Fixture implements DependentFixtureInterface
{

    public const PLAT_NOIXSTJ_REFERENCE = 'plat_noix_stj';
    public const PLAT_CHAPONR_REFERENCE = 'plat_chapon_roti';
    public const PLAT_TIRAMISU_REFERENCE = 'plat_tiramisu_fromage';
    public const PLAT_BOEUF_REFERENCE = 'plat_boeuf_vin_rouge';
    public const PLAT_BUCHE_REFERENCE = 'plat_buche_noel';
    public const PLAT_SABLEE_REFERENCE = 'plat_sablée_acidulée';


    public function load(ObjectManager $manager): void
    {
        $allergeneGluten = $this->getReference(AllergeneFixtures::ALLERGENE_GLUTEN_REFERENCE, Allergene::class);
        $allergeneLait = $this->getReference(AllergeneFixtures::ALLERGENE_LAIT_REFERENCE, Allergene::class);
        $allergeneCeleri = $this->getReference(AllergeneFixtures::ALLERGENE_CELERI_REFERENCE, Allergene::class);
        $allergeneMoutarde = $this->getReference(AllergeneFixtures::ALLERGENE_MOUTARDE_REFERENCE, Allergene::class);
        $allergeneOeufs = $this->getReference(AllergeneFixtures::ALLERGENE_OEUFS_REFERENCE, Allergene::class);


        //ENTREES
        $platNoixStj = (new Plat())
            ->setTitrePlat("Noix de Saint-Jacques poêlée")
            ->setPhoto("image/noixstjacques.jpg")
            ->addAllergene($allergeneMoutarde);

        $manager->persist($platNoixStj);

        // other fixtures can get this object using the UserFixtures::ADMIN_USER_REFERENCE constant
        $this->addReference(self::PLAT_NOIXSTJ_REFERENCE, $platNoixStj);

        $platTiramisu = (new Plat())
            ->setTitrePlat("Tiramisu au fromage frais et tartare de tomate")
            ->setPhoto("image/tiramisufromageettartare.jpg")
            ->addAllergene($allergeneLait)
            ->addAllergene($allergeneOeufs);

        $manager->persist($platTiramisu);

        // other fixtures can get this object using the UserFixtures::ADMIN_USER_REFERENCE constant
        $this->addReference(self::PLAT_TIRAMISU_REFERENCE, $platTiramisu);

        //PLATS

        $platChaponRoti = (new Plat())
            ->setTitrePlat("Un chapon rôti farci aux champignons et marron")
            ->setPhoto("image/unchaponrotifarci.jpg")
            ->addAllergene($allergeneCeleri);

        $manager->persist($platChaponRoti);

        // other fixtures can get this object using the UserFixtures::ADMIN_USER_REFERENCE constant
        $this->addReference(self::PLAT_CHAPONR_REFERENCE, $platChaponRoti);

        $platBoeufVinRouge = (new Plat())
            ->setTitrePlat("Bœuf confit au vin rouge façon grand mère")
            ->setPhoto("image/Bœufconfitauvinrougefacongrandmère.jpg")
            ->addAllergene($allergeneCeleri);

        $manager->persist($platBoeufVinRouge);

        // other fixtures can get this object using the UserFixtures::ADMIN_USER_REFERENCE constant
        $this->addReference(self::PLAT_BOEUF_REFERENCE, $platBoeufVinRouge);

        //DESSERTS

        $platBucheNoel = (new Plat())
            ->setTitrePlat("Traditionnelle bûche de Noël")
            ->setPhoto("image/traditionnellebuchedenoel.jpg")
            ->addAllergene($allergeneGluten)
            ->addAllergene($allergeneOeufs);

        $manager->persist($platBucheNoel);

        // other fixtures can get this object using the UserFixtures::ADMIN_USER_REFERENCE constant
        $this->addReference(self::PLAT_BUCHE_REFERENCE, $platBucheNoel);

        $platSableeAcidulee = (new Plat())
            ->setTitrePlat("La Sablée Acidulée bordelais")
            ->setPhoto("image/sabléeaciduléebordelais.jpg")
            ->addAllergene($allergeneLait)
            ->addAllergene($allergeneGluten)
            ->addAllergene($allergeneOeufs);

        $manager->persist($platSableeAcidulee);

        // other fixtures can get this object using the UserFixtures::ADMIN_USER_REFERENCE constant
        $this->addReference(self::PLAT_SABLEE_REFERENCE, $platSableeAcidulee);


        $manager->flush();
    }
    public function getDependencies(): array
    {
        return [
            AllergeneFixtures::class,
        ];
    }
}
