<?php declare(strict_types=1);

namespace Test\XGuard\Bot\Shared\Infrastructure\Doctrine\Repository;

use Test\XGuard\Bot\AbstractTestCase;
use XGuard\Bot\Shared\Domain\Entity\MessageEntity;
use XGuard\Bot\Shared\Infrastructure\Doctrine\Repository\MessageRepository;

/**
 *
 */
final class MessageRepositoryTest extends AbstractTestCase
{

    /**
     * @return void
     */
    public function testConstruct(): void
    {
        $this->mockClassMetadata(MessageEntity::class);

        self::assertIsObject(new MessageRepository($this->mockedEntityManager));
    }
}
