<?php

namespace App\DataFixtures;

use App\Entity\Theme;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class ThemeFixtures extends Fixture
{


    public const THEME_NOEL_REFERENCE = 'theme_noel';
    public const THEME_PAQUES_REFERENCE = 'theme_paques';
    public const THEME_CLASSIQUE_REFERENCE = 'theme_classique';
    public const THEME_EVENEMENT_REFERENCE = 'theme_evenement';


    public function load(ObjectManager $manager): void
    {


        $themeNoel = new Theme();
        $themeNoel->setLibelle('Noël');
        $manager->persist($themeNoel);

        $themePaques = new Theme();
        $themePaques->setLibelle('Pâques');
        $manager->persist($themePaques);

        $themeClassique = new Theme();
        $themeClassique->setLibelle('Classique');
        $manager->persist($themeClassique);

        $themeEvenement = new Theme();
        $themeEvenement->setLibelle('Événement');
        $manager->persist($themeEvenement);

        // other fixtures can get this object using the UserFixtures::ADMIN_USER_REFERENCE constant
        $this->addReference(self::THEME_NOEL_REFERENCE, $themeNoel);
        $this->addReference(self::THEME_PAQUES_REFERENCE, $themePaques);
        $this->addReference(self::THEME_CLASSIQUE_REFERENCE, $themeClassique);
        $this->addReference(self::THEME_EVENEMENT_REFERENCE, $themeEvenement);

        $manager->flush();
    }
}
