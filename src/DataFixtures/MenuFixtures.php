<?php

namespace App\DataFixtures;

use App\Entity\Menu;
use App\Entity\Plat;
use App\Entity\Regime;
use App\Entity\Theme;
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

        $platNoixStj = $this->getReference(PlatFixtures::PLAT_NOIXSTJ_REFERENCE, Plat::class);
        $platChaponRoti = $this->getReference(PlatFixtures::PLAT_CHAPONR_REFERENCE, Plat::class);
        $platTiramisu = $this->getReference(PlatFixtures::PLAT_TIRAMISU_REFERENCE, Plat::class);
        $platBoeufVinRouge = $this->getReference(PlatFixtures::PLAT_BOEUF_REFERENCE, Plat::class);
        $platBucheNoel = $this->getReference(PlatFixtures::PLAT_BUCHE_REFERENCE, Plat::class);
        $platSableeAcidulee = $this->getReference(PlatFixtures::PLAT_SABLEE_REFERENCE, Plat::class);



        //MENU NOEL
        $menuNoel = (new Menu())
            ->setTitre("Menu de Noël")
            ->setNombrePersonneMinimum(6)
            ->setPrixParPersonne(25)
            ->setDescription("description")
            ->setQuantiteRestante(30)
            ->setRegime('Sans lactose')
            ->addPlat($platNoixStj)
            ->addPlat($platChaponRoti)
            ->addPlat($platBucheNoel)
            ->setTheme($this->getReference(ThemeFixtures::THEME_NOEL_REFERENCE, Theme::class))
            ->setRegimeEntity($this->getReference(RegimeFixtures::REGIME_SANS_LACTOSE_REFERENCE, Regime::class));


        $manager->persist($menuNoel);

        // other fixtures can get this object using the UserFixtures::ADMIN_USER_REFERENCE constant
        $this->addReference(self::MENU_NOEL_REFERENCE, $menuNoel);


        //MENU EVENEMENT

        $menuEvenement = (new Menu())
            ->setTitre("Menu d'évènement")
            ->setNombrePersonneMinimum(4)
            ->setPrixParPersonne(20)
            ->setDescription("description")
            ->setQuantiteRestante(12)
            ->setRegime('Classique')
            ->addPlat($platTiramisu)
            ->addPlat($platBoeufVinRouge)
            ->addPlat($platSableeAcidulee)
            ->setTheme($this->getReference(ThemeFixtures::THEME_EVENEMENT_REFERENCE, Theme::class))
            ->setRegimeEntity($this->getReference(RegimeFixtures::REGIME_CLASSIQUE_REFERENCE, Regime::class));


        $manager->persist($menuEvenement);

        // other fixtures can get this object using the UserFixtures::ADMIN_USER_REFERENCE constant
        $this->addReference(self::MENU_EVENEMENT_REFERENCE, $menuEvenement);


        //MENU PÂCQUES

        $menuPacques = (new Menu())
            ->setTitre("Menu de Pâques")
            ->setNombrePersonneMinimum(8)
            ->setPrixParPersonne(80)
            ->setDescription("description")
            ->setQuantiteRestante(4)
            ->setRegime('Classique')
            ->addPlat($platTiramisu)
            ->addPlat($platBoeufVinRouge)
            ->addPlat($platSableeAcidulee)
            ->setTheme($this->getReference(ThemeFixtures::THEME_PAQUES_REFERENCE, Theme::class))
            ->setRegimeEntity($this->getReference(RegimeFixtures::REGIME_CLASSIQUE_REFERENCE, Regime::class));


        $manager->persist($menuPacques);

        // other fixtures can get this object using the UserFixtures::ADMIN_USER_REFERENCE constant
        $this->addReference(self::MENU_PACQUES_REFERENCE, $menuPacques);



        //MENU TEAM BUILDING

        $menuTeamBuilding = (new Menu())
            ->setTitre("Menu de Team Building")
            ->setNombrePersonneMinimum(130)
            ->setPrixParPersonne(100)
            ->setDescription("description")
            ->setQuantiteRestante(300)
            ->setRegime('Classique')
            ->addPlat($platTiramisu)
            ->addPlat($platBoeufVinRouge)
            ->addPlat($platSableeAcidulee)
            ->setTheme($this->getReference(ThemeFixtures::THEME_CLASSIQUE_REFERENCE, Theme::class))
            ->setRegimeEntity($this->getReference(RegimeFixtures::REGIME_CLASSIQUE_REFERENCE, Regime::class));


        $manager->persist($menuTeamBuilding);

        // other fixtures can get this object using the UserFixtures::ADMIN_USER_REFERENCE constant
        $this->addReference(self::MENU_TEAM_BUILDING_REFERENCE, $menuTeamBuilding);



        $manager->flush();
    }
    public function getDependencies(): array
    {
        return [
            ThemeFixtures::class,
            RegimeFixtures::class,
            PlatFixtures::class
        ];
    }
}
