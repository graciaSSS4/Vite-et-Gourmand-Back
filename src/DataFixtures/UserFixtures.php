<?php

namespace App\DataFixtures;

use App\Entity\Role;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Faker;

class UserFixtures extends Fixture implements DependentFixtureInterface
{
    public const USER_NB_EMPLOYEE = 20;
    public const USER_NB_CLIENTS = 30;

    public function __construct(
        private UserPasswordHasherInterface $userPasswordHasher
    ) {}

    /** @throws \Exception*/
    public function load(ObjectManager $manager): void
    {
        $faker = Faker\Factory::create('fr_FR');

        $citys = ['Bordeaux' => '33000', 'Mérignac' => '33700', 'Pessac' => '33600', 'Talence' => '33400', 'Bègles' => '33130', 'Cenon' => '33150', 'Lormont' => '33310'];

        $roleClient = $this->getReference(RoleFixtures::CLIENT_ROLE_REFERENCE, Role::class);
        $roleAdmin = $this->getReference(RoleFixtures::ADMIN_ROLE_REFERENCE, Role::class);
        $roleEmployee = $this->getReference(RoleFixtures::EMPLOYEE_ROLE_REFERENCE, Role::class);


        //ADMIN
        $admin = (new User())
            ->setEmail("adminemail@gmail.com")
            ->setPrenom($faker->firstName())
            ->setNom($faker->lastName())
            ->setVille('Bordeaux')
            ->setAdressePostale($faker->streetAddress())
            ->setCodePostal('33000')
            ->setTelephone($faker->phoneNumber())
            ->setRole($roleAdmin);

        $admin->setPassword($this->userPasswordHasher->hashPassword($admin, 'password'));

        $manager->persist($admin);

        //EMPLOYEE
        for ($i = 1; $i <= self::USER_NB_EMPLOYEE; $i++) {
            $city = $faker->randomElement(array_keys($citys));

            $employee = (new User())
                ->setEmail("employeeemail.$i@gmail.com")
                ->setPrenom($faker->firstName())
                ->setNom($faker->lastName())
                ->setVille($city)
                ->setAdressePostale($faker->streetAddress())
                ->setCodePostal($citys[$city])
                ->setTelephone($faker->phoneNumber())
                ->setRole($roleEmployee);

            $employee->setPassword($this->userPasswordHasher->hashPassword($employee, 'password' . $i));

            $manager->persist($employee);
        }
        //CLIENT
        for ($i = 1; $i <= self::USER_NB_CLIENTS; $i++) {

            $city = $faker->randomElement(array_keys($citys));

            $user = (new User())
                ->setEmail("email.$i@gmail.com")
                ->setPrenom($faker->firstName())
                ->setNom($faker->lastName())
                ->setVille($city)
                ->setAdressePostale($faker->streetAddress())
                ->setCodePostal($citys[$city])
                ->setTelephone($faker->phoneNumber())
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
