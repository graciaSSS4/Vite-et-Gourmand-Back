<?php

namespace App\DataFixtures;

use App\Entity\Menu;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class MenuFixtures extends Fixture implements DependentFixtureInterface
{

    public const MENU_NOEL_REFERENCE = 'menu_noel';
    public const MENU_EVENEMENT_REFERENCE = 'menu_evenement';
    public const MENU_PACQUES_REFERENCE = 'menu_pacques';
    public const MENU_TEAM_BUILDING_REFERENCE = 'menu_team_building';


    public function load(ObjectManager $manager): void
    {
        $allergeneGluten = $this->getReference(AllergeneFixtures::ALLERGENE_GLUTEN_REFERENCE, Allergene::class);
        $allergeneLait = $this->getReference(AllergeneFixtures::ALLERGENE_LAIT_REFERENCE, Allergene::class);
        $allergeneCeleri = $this->getReference(AllergeneFixtures::ALLERGENE_CELERI_REFERENCE, Allergene::class);
        $allergeneMoutarde = $this->getReference(AllergeneFixtures::ALLERGENE_MOUTARDE_REFERENCE, Allergene::class);
        $allergeneOeufs = $this->getReference(AllergeneFixtures::ALLERGENE_OEUFS_REFERENCE, Allergene::class);


        //MENU NOEL
        $menuNoel = (new Menu())
            ->setTitre("Menu de Noël")
            ->setNombrePersonneMinimum(6)
            ->setPrixParPersonne(25)
    ->setDescription("description")
->setQuantiteRestante(30)
->addPlat($platNoixStj)
->addPlat($platChaponRoti)
->addPlat($platBucheNoel);
->setTheme($this->getReference(ThemeFixtures::THEME_NOEL_REFERENCE, Theme::class))
->setRegime($this->getReference(RegimeFixtures::REGIME_SANS_LACTOSE_REFERENCE, Regime::class));


        $manager->persist($menuNoel);

        // other fixtures can get this object using the UserFixtures::ADMIN_USER_REFERENCE constant
        $this->addReference(self::PLAT_NOIXSTJ_REFERENCE, $platNoixStj);

       
        //MENU EVENEMENT

        $platChaponRoti = (new Plat())
            ->setTitrePlat("Un chapon rôti farci aux champignons et marron")
            ->setPhoto("image/unchaponrotifarci.jpg")
            ->addAllergene($allergeneCeleri);

        $manager->persist($platChaponRoti);

        // other fixtures can get this object using the UserFixtures::ADMIN_USER_REFERENCE constant
        $this->addReference(self::PLAT_CHAPONR_REFERENCE, $platChaponRoti);

       
        //MENU PÂCQUES

        $platBucheNoel = (new Plat())
            ->setTitrePlat("Traditionnelle bûche de Noël")
            ->setPhoto("image/traditionnellebuchedenoel.jpg")
            ->addAllergene($allergeneGluten)
            ->addAllergene($allergeneOeufs);

        $manager->persist($platBucheNoel);

        // other fixtures can get this object using the UserFixtures::ADMIN_USER_REFERENCE constant
        $this->addReference(self::PLAT_BUCHE_REFERENCE, $platBucheNoel);

       

         //MENU TEAM BUILDING



        $manager->persist($platSableeAcidulee);

        // other fixtures can get this object using the UserFixtures::ADMIN_USER_REFERENCE constant
        $this->addReference(self::PLAT_SABLEE_REFERENCE, $platSableeAcidulee);


        $manager->flush();
    }
    public function getDependencies(): array
    {
        return [
            AllergeneFixtures::class,
            RegimeFixtures::class,
            PlatFixtures::class
        ];
    }
}

