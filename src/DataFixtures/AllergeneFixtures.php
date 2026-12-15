<?php

namespace App\DataFixtures;

use App\Entity\Allergene;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AllergeneFixtures extends Fixture
{
    public const ALLERGENE_GLUTEN_REFERENCE = 'allergene_gluten';
    public const ALLERGENE_CRUSTACES_REFERENCE = 'allergene_crustaces';
    public const ALLERGENE_OEUFS_REFERENCE = 'allergene_oeufs';
    public const ALLERGENE_POISSON_REFERENCE = 'allergene_poisson';
    public const ALLERGENE_ARACHIDES_REFERENCE = 'allergene_arachides';
    public const ALLERGENE_SOJA_REFERENCE = 'allergene_soja';
    public const ALLERGENE_LAIT_REFERENCE = 'allergene_lait';
    public const ALLERGENE_CELERI_REFERENCE = 'allergene_celeri';
    public const ALLERGENE_MOUTARDE_REFERENCE = 'allergene_moutarde';
    public const ALLERGENE_SESAME_REFERENCE = 'allergene_sesame';
    public const ALLERGENE_FRUITS_A_COQUE_REFERENCE = 'allergene_fruits_a_coque';

    public function load(ObjectManager $manager): void
    {

        $allergeneGluten = new Allergene();
        $allergeneGluten->setLibelle('Gluten');
        $manager->persist($allergeneGluten);

        $allergeneCrustaces = new Allergene();
        $allergeneCrustaces->setLibelle('Crustacés');
        $manager->persist($allergeneCrustaces);

        $allergeneOeufs = new Allergene();
        $allergeneOeufs->setLibelle('Oeufs');
        $manager->persist($allergeneOeufs);

        $allergenePoisson = new Allergene();
        $allergenePoisson->setLibelle('Poisson');
        $manager->persist($allergenePoisson);

        $allergeneArachides = new Allergene();
        $allergeneArachides->setLibelle('Arachides');
        $manager->persist($allergeneArachides);

        $allergeneSoja = new Allergene();
        $allergeneSoja->setLibelle('Soja');
        $manager->persist($allergeneSoja);

        $allergeneLait = new Allergene();
        $allergeneLait->setLibelle('Lait');
        $manager->persist($allergeneLait);

        $allergeneCeleri = new Allergene();
        $allergeneCeleri->setLibelle('Céleri');
        $manager->persist($allergeneCeleri);

        $allergeneMoutarde = new Allergene();
        $allergeneMoutarde->setLibelle('Moutarde');
        $manager->persist($allergeneMoutarde);

        $allergeneSesame = new Allergene();
        $allergeneSesame->setLibelle('Sésame');
        $manager->persist($allergeneSesame);

        $allergeneFruitsACoque = new Allergene();
        $allergeneFruitsACoque->setLibelle('Fruits à coque');
        $manager->persist($allergeneFruitsACoque);



        // other fixtures can get this object using the UserFixtures::ADMIN_USER_REFERENCE constant
        $this->addReference(self::ALLERGENE_GLUTEN_REFERENCE, $allergeneGluten);
        $this->addReference(self::ALLERGENE_CRUSTACES_REFERENCE, $allergeneCrustaces);
        $this->addReference(self::ALLERGENE_OEUFS_REFERENCE, $allergeneOeufs);
        $this->addReference(self::ALLERGENE_POISSON_REFERENCE, $allergenePoisson);
        $this->addReference(self::ALLERGENE_ARACHIDES_REFERENCE, $allergeneArachides);
        $this->addReference(self::ALLERGENE_SOJA_REFERENCE, $allergeneSoja);
        $this->addReference(self::ALLERGENE_LAIT_REFERENCE, $allergeneLait);
        $this->addReference(self::ALLERGENE_CELERI_REFERENCE, $allergeneCeleri);
        $this->addReference(self::ALLERGENE_MOUTARDE_REFERENCE, $allergeneMoutarde);
        $this->addReference(self::ALLERGENE_SESAME_REFERENCE, $allergeneSesame);
        $this->addReference(self::ALLERGENE_FRUITS_A_COQUE_REFERENCE, $allergeneFruitsACoque);

        $manager->flush();
    }
}
