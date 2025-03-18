<?php
declare(strict_types=1);

namespace Test\XGuard\Bot;

use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Platforms\PostgreSQLPlatform;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Mapping\ClassMetadata;
use PHPUnit\Framework\TestCase;

abstract class AbstractTestCase extends TestCase
{
    protected ?EntityManagerInterface $mockedEntityManager;

    protected function setUp(): void
    {
        $this->mockedEntityManager = $this->getMockBuilder(EntityManagerInterface::class)
            ->disableOriginalConstructor()
            ->getMock();
        $mockedConnection          = $this->getMockBuilder(Connection::class)
            ->disableOriginalConstructor()->getMock();
        $mockedConnection->method('getDatabasePlatform')
            ->willReturn(new PostgreSQLPlatform());
        $this->mockedEntityManager->method('getConnection')->willReturn($mockedConnection);
    }

    protected function mockClassMetadata(string $classMetadata): void
    {
        $this->mockedEntityManager
            ->method('getClassMetadata')
            ->with($classMetadata)
            ->willReturn(
                $this->getMockBuilder(ClassMetadata::class)
                    ->setConstructorArgs(['name' => $classMetadata])
                    ->getMock(),
            );
    }

    protected function mockClassesMetadata(string ...$classesMetadata): void
    {
        $this->mockedEntityManager
            ->method('getClassMetadata')
            ->with($this->logicalOr(...$classesMetadata))
            ->willReturnCallback(
                fn(string $classMetadata) => $this->getMockBuilder(ClassMetadata::class)
                    ->setConstructorArgs(['name' => $classMetadata])
                    ->getMock(),
            );
    }
}
