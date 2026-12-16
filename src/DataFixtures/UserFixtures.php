<?php

namespace App\DataFixtures;

use App\Entity\Role;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserFixtures extends Fixture implements DependentFixtureInterface
{
    public function __construct(
        private UserPasswordHasherInterface $userPasswordHasher
    ) {}



    /** @throws \Exception*/
    public function load(ObjectManager $manager): void
    {
        $roleClient = $this->getReference(RoleFixtures::CLIENT_ROLE_REFERENCE, Role::class);
        $roleAdmin = $this->getReference(RoleFixtures::ADMIN_ROLE_REFERENCE, Role::class);
        $roleEmployee = $this->getReference(RoleFixtures::EMPLOYEE_ROLE_REFERENCE, Role::class);


        //ADMIN
        $admin = (new User())
            ->setEmail("adminemail@gmail.com")
            ->setPrenom("Prenom")
            ->setNom("Nom")
            ->setVille("Ville")
            ->setAdressePostale("AdressePostale")
            ->setCodePostal("CodePostal")
            ->setTelephone("Telephone")
            ->setRole($roleAdmin);

        $admin->setPassword($this->userPasswordHasher->hashPassword($admin, 'password'));

        $manager->persist($admin);

        //EMPLOYEE
        for ($i = 1; $i <= 20; $i++) {
            $employee = (new User())
                ->setEmail("employeeemail.$i@gmail.com")
                ->setPrenom("Prenom $i")
                ->setNom("Nom $i")
                ->setVille("Ville $i")
                ->setAdressePostale("AdressePostale $i")
                ->setCodePostal("CodePostal $i")
                ->setTelephone("Telephone $i")
                ->setRole($roleEmployee);

            $employee->setPassword($this->userPasswordHasher->hashPassword($employee, 'password' . $i));

            $manager->persist($employee);
        }
        //CLIENT
        for ($i = 1; $i <= 30; $i++) {

            $user = (new User())
                ->setEmail("email.$i@gmail.com")
                ->setPrenom("Prenom $i")
                ->setNom("Nom $i")
                ->setVille("Ville $i")
                ->setAdressePostale("AdressePostale $i")
                ->setCodePostal("CodePostal $i")
                ->setTelephone("Telephone $i")
                ->setRole($roleClient);

            $user->setPassword($this->userPasswordHasher->hashPassword($user, 'password' . $i));

            $manager->persist($user);

            // other fixtures can get this object using the UserFixtures::ADMIN_USER_REFERENCE constant
            $this->addReference("client_$i", $user);
        }




        $manager->flush();
    }
    public function getDependencies(): array
    {
        return [
            RoleFixtures::class,
        ];
    }
}
