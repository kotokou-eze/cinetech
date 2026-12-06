<?php

declare(strict_types=1);

namespace App\Tests;

use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class WatchlistControllerTest extends WebTestCase
{
    public function testWatchlistRequiresAuthentication(): void
    {
        $client = static::createClient();
        $client->request('GET', '/watchlist');

        $this->assertResponseRedirects('/connexion');
    }

    public function testAuthenticatedUserCanAccessWatchlist(): void
    {
        $client = static::createClient();
        $userRepository = static::getContainer()->get(UserRepository::class);
        $testUser = $userRepository->findOneBy(['email' => 'user@cinetech.fr']);

        $this->assertNotNull($testUser);
        $client->loginUser($testUser);
        $client->request('GET', '/watchlist');

        $this->assertResponseIsSuccessful();
    }
}