<?php

namespace App\DataFixtures;

use App\Entity\Admin;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AdminFixtures extends Fixture
{
    private UserPasswordHasherInterface $passwordHasher;

    public function __construct(UserPasswordHasherInterface $passwordHasher)
    {
        $this->passwordHasher = $passwordHasher;
    }

    public function load(ObjectManager $manager): void
    {
        $admin = new Admin();
        $admin->setFirstName('Super');
        $admin->setLastName('Admin');
        $admin->setEmail('admin@gmail.com');

        // Hachage du mot de passe
        $hashedPassword = $this->passwordHasher->hashPassword(
            $admin,
            '11446652' // mot de passe sécurisé
        );
        $admin->setPassword($hashedPassword);

        $admin->setRoles(['ROLE_ADMIN']);
        $admin->setIsVerified(true);

        $manager->persist($admin);
        $manager->flush();
    }
}
