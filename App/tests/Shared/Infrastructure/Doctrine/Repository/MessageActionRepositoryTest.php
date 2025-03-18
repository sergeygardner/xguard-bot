<?php declare(strict_types=1);

namespace Test\XGuard\Bot\Shared\Infrastructure\Doctrine\Repository;

use Test\XGuard\Bot\AbstractTestCase;
use XGuard\Bot\Shared\Domain\Entity\MessageActionEntity;
use XGuard\Bot\Shared\Infrastructure\Doctrine\Repository\MessageActionRepository;

/**
 *
 */
final class MessageActionRepositoryTest extends AbstractTestCase
{

    /**
     * @return void
     */
    public function testConstruct(): void
    {
        $this->mockClassMetadata(MessageActionEntity::class);

        self::assertIsObject(new MessageActionRepository($this->mockedEntityManager));
    }
}
