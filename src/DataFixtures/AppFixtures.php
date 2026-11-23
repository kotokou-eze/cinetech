<?php

namespace App\DataFixtures;

use App\Entity\Category;
use App\Entity\Movie;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // 1. Création des catégories
        $action = new Category();
        $action->setName('Action');
        $manager->persist($action);

        $sciFi = new Category();
        $sciFi->setName('Science-Fiction');
        $manager->persist($sciFi);

        $drama = new Category();
        $drama->setName('Drame');
        $manager->persist($drama);

        // 2. Création des films et association avec les catégories
        $movie1 = new Movie();
        $movie1->setTitle('Inception');
        $movie1->setSynopsis('Un voleur qui s\'immisce dans les rêves pour y subtiliser des secrets.');
        $movie1->setDuration(148);
        $movie1->setReleaseDate(new \DateTime('2010-07-21'));
        $movie1->setRating(4.8);
        $movie1->setCategory($sciFi); // Association avec la catégorie Sci-Fi
        $manager->persist($movie1);

        $movie2 = new Movie();
        $movie2->setTitle('Mad Max: Fury Road');
        $movie2->setSynopsis('Course-poursuite effrénée dans un monde post-apocalyptique.');
        $movie2->setDuration(120);
        $movie2->setReleaseDate(new \DateTime('2015-05-14'));
        $movie2->setRating(4.6);
        $movie2->setCategory($action); // Association avec la catégorie Action
        $manager->persist($movie2);

        // 3. Enregistrement effectif en base de données
        $manager->flush();
    }
}