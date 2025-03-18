<?php declare(strict_types=1);

namespace Test\XGuard\Bot\Telegram\Infrastructure\Doctrine\Repository;

use Test\XGuard\Bot\AbstractTestCase;
use XGuard\Bot\Telegram\Domain\Entity\BotEntity;
use XGuard\Bot\Telegram\Infrastructure\Doctrine\Repository\BotRepository;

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
