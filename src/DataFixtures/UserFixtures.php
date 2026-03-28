<?php

namespace App\DataFixtures;

use App\Entity\User;
use App\Entity\Venue;
use App\Entity\Event;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserFixtures extends Fixture
{
    private UserPasswordHasherInterface $passwordHasher;

    public function __construct(UserPasswordHasherInterface $passwordHasher)
    {
        $this->passwordHasher = $passwordHasher;
    }

    public function load(ObjectManager $manager): void
    {
        $user = new User();
        $user->setUsername('admin');
        $user->setRoles(['ROLE_ADMIN']);
        $user->setPassword(
            $this->passwordHasher->hashPassword($user, 'admin123')
        );
        $manager->persist($user);

        $venue = new Venue();
        $venue->setName('Main Hall');
        $venue->setAddress('Manila');
        $venue->setCapacity(500);
        $manager->persist($venue);

        $event = new Event();
        $event->setTitle('Tech Conference');
        $event->setDescription('Annual tech event');
        $event->setStartDate(new \DateTime());
        $event->setEndDate(new \DateTime('+1 day'));
        $event->setPrice(100);
        $event->setMaxAttendees(300);
        $event->setStatus('Scheduled');
        $event->setVenue($venue);
        $manager->persist($event);

        $manager->flush();
    }
}
