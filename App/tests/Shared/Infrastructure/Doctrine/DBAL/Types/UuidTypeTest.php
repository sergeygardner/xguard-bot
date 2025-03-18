<?php declare(strict_types=1);

namespace Test\XGuard\Bot\Shared\Infrastructure\Doctrine\Types;

use Doctrine\DBAL\Exception;
use Test\XGuard\Bot\AbstractTestCase;
use XGuard\Bot\Shared\Domain\ValueObject\UuidValueObject;
use XGuard\Bot\Shared\Infrastructure\Doctrine\DBAL\Types\UuidType;

/**
 *
 */
final class UuidTypeTest extends AbstractTestCase
{

    /**
     * @return void
     * @throws Exception
     */
    public function testConstruct(): void
    {

        $databasePlatform = $this->mockedEntityManager->getConnection()->getDatabasePlatform();
        $uuidTypeType     = new UuidType();
        self::assertIsObject($uuidTypeType);
        self::assertNotEmpty($uuidTypeType->getBindingType());
        self::assertNotEmpty(
            $uuidTypeType->convertToDatabaseValue(UuidValueObject::generate(), $databasePlatform)
        );
        self::assertInstanceOf(
            UuidValueObject::class,
            $uuidTypeType->convertToPHPValue((string)UuidValueObject::generate(), $databasePlatform)
        );
        self::assertNotEmpty(
            $uuidTypeType->convertToDatabaseValueSQL('uuid="'.UuidValueObject::generate().'"', $databasePlatform)
        );
        self::assertNotEmpty(
            $uuidTypeType->convertToPHPValueSQL('uuid="'.UuidValueObject::generate().'"', $databasePlatform)
        );
        self::assertEmpty($uuidTypeType->getMappedDatabaseTypes($databasePlatform));
        self::assertNotEmpty(
            $uuidTypeType->getSQLDeclaration(
                [
                    'uuid' => ['columnName' => 'uuid', 'type' => 'UuidType'],
                ],
                $databasePlatform
            )
        );
    }
}
