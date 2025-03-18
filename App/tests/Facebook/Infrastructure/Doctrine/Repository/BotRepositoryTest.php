<?php declare(strict_types=1);

namespace Test\XGuard\Bot\Facebook\Infrastructure\Doctrine\Repository;

use Test\XGuard\Bot\AbstractTestCase;
use XGuard\Bot\Facebook\Domain\Entity\BotEntity;
use XGuard\Bot\Facebook\Infrastructure\Doctrine\Repository\BotRepository;

/**
 *
 */
final class BotRepositoryTest extends AbstractTestCase
{

    /**
     * @return void
     */
    public function testConstruct(): void
    {
        $this->mockClassMetadata(BotEntity::class);

        self::assertIsObject(new BotRepository($this->mockedEntityManager));
    }
}
