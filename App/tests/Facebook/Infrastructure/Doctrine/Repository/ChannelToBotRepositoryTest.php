<?php declare(strict_types=1);

namespace Test\XGuard\Bot\Facebook\Infrastructure\Doctrine\Repository;

use Test\XGuard\Bot\AbstractTestCase;
use XGuard\Bot\Facebook\Domain\Entity\ChannelToBotEntity;
use XGuard\Bot\Facebook\Infrastructure\Doctrine\Repository\ChannelToBotRepository;

/**
 *
 */
final class ChannelToBotRepositoryTest extends AbstractTestCase
{

    /**
     * @return void
     */
    public function testConstruct(): void
    {
        $this->mockClassMetadata(ChannelToBotEntity::class);

        self::assertIsObject(new ChannelToBotRepository($this->mockedEntityManager));
    }
}
