<?php

namespace App\DataFixtures;

use App\Entity\Role;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class RoleFixtures extends Fixture
{
    public const ADMIN_ROLE_REFERENCE = 'ROLE_ADMIN';
    public const EMPLOYEE_ROLE_REFERENCE = 'ROLE_EMPLOYEE';
    public const CLIENT_ROLE_REFERENCE = 'ROLE_CLIENT';

    public function load(ObjectManager $manager): void
    {
        // $product = new Product();
        // $manager->persist($product);


        $roleAdmin = new Role();
        $roleAdmin->setLibelle('ROLE_ADMIN');
        $manager->persist($roleAdmin);

        $roleEmployee = new Role();
        $roleEmployee->setLibelle('ROLE_EMPLOYEE');
        $manager->persist($roleEmployee);

        $roleClient = new Role();
        $roleClient->setLibelle('ROLE_CLIENT');
        $manager->persist($roleClient);

        // other fixtures can get this object using the UserFixtures::ADMIN_USER_REFERENCE constant
        $this->addReference(self::ADMIN_ROLE_REFERENCE, $roleAdmin);
        $this->addReference(self::EMPLOYEE_ROLE_REFERENCE, $roleEmployee);
        $this->addReference(self::CLIENT_ROLE_REFERENCE, $roleClient);

        $manager->flush();
    }
}
