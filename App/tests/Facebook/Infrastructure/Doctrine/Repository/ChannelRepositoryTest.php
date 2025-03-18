<?php declare(strict_types=1);

namespace Test\XGuard\Bot\Facebook\Infrastructure\Doctrine\Repository;

use Test\XGuard\Bot\AbstractTestCase;
use XGuard\Bot\Facebook\Domain\Entity\ChannelEntity;
use XGuard\Bot\Facebook\Infrastructure\Doctrine\Repository\ChannelRepository;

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
