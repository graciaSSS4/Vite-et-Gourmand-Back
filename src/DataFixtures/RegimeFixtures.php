<?php

namespace App\DataFixtures;

use App\Entity\Regime;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class RegimeFixtures extends Fixture
{
    public const REGIME_VEGETARIEN_REFERENCE = 'regime_vegetarien';
    public const REGIME_VEGAN_REFERENCE = 'regime_vegan';
    public const REGIME_SANS_GLUTEN_REFERENCE = 'regime_sans_gluten';
    public const REGIME_CLASSIQUE_REFERENCE = 'regime_classique';
    public const REGIME_HALAL_REFERENCE = 'regime_halal';
    public const REGIME_SANS_LACTOSE_REFERENCE = 'regime_sans_lactose';

    public function load(ObjectManager $manager): void
    {


        $regimeVegetarien = new Regime();
        $regimeVegetarien->setLibelle('Végétarien');
        $manager->persist($regimeVegetarien);

        $regimeVegan = new Regime();
        $regimeVegan->setLibelle('Vegan');
        $manager->persist($regimeVegan);

        $regimeSansGluten = new Regime();
        $regimeSansGluten->setLibelle('Sans Gluten');
        $manager->persist($regimeSansGluten);

        $regimeClassique = new Regime();
        $regimeClassique->setLibelle('Classique');
        $manager->persist($regimeClassique);

        $regimeHalal = new Regime();
        $regimeHalal->setLibelle('Halal');
        $manager->persist($regimeHalal);

        $regimeSansLactose = new Regime();
        $regimeSansLactose->setLibelle('Sans lactose');
        $manager->persist($regimeSansLactose);

        // other fixtures can get this object using the UserFixtures::ADMIN_USER_REFERENCE constant
        $this->addReference(self::REGIME_VEGETARIEN_REFERENCE, $regimeVegetarien);
        $this->addReference(self::REGIME_VEGAN_REFERENCE, $regimeVegan);
        $this->addReference(self::REGIME_SANS_GLUTEN_REFERENCE, $regimeSansGluten);
        $this->addReference(self::REGIME_CLASSIQUE_REFERENCE, $regimeClassique);
        $this->addReference(self::REGIME_HALAL_REFERENCE, $regimeHalal);
        $this->addReference(self::REGIME_SANS_LACTOSE_REFERENCE, $regimeSansLactose);

        $manager->flush();
    }
}
