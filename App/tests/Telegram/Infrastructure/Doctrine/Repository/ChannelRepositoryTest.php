<?php declare(strict_types=1);

namespace Test\XGuard\Bot\Telegram\Infrastructure\Doctrine\Repository;

use Test\XGuard\Bot\AbstractTestCase;
use XGuard\Bot\Telegram\Domain\Entity\ChannelEntity;
use XGuard\Bot\Telegram\Infrastructure\Doctrine\Repository\ChannelRepository;

/**
 *
 */
final class ChannelRepositoryTest extends AbstractTestCase
{

    /**
     * @return void
     */
    public function testConstruct(): void
    {
        $this->mockClassMetadata(ChannelEntity::class);

        self::assertIsObject(new ChannelRepository($this->mockedEntityManager));
    }
}
