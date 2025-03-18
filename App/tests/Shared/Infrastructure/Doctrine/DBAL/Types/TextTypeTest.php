<?php declare(strict_types=1);

namespace Test\XGuard\Bot\Shared\Infrastructure\Doctrine\Types;

use Doctrine\DBAL\Exception;
use Test\XGuard\Bot\AbstractTestCase;
use XGuard\Bot\Shared\Domain\ValueObject\TextValueObject;
use XGuard\Bot\Shared\Infrastructure\Doctrine\DBAL\Types\TextType;

/**
 *
 */
final class TextTypeTest extends AbstractTestCase
{

    /**
     * @return void
     * @throws Exception
     */
    public function testConstruct(): void
    {

        $databasePlatform = $this->mockedEntityManager->getConnection()->getDatabasePlatform();
        $textTypeType     = new TextType();
        self::assertIsObject($textTypeType);
        self::assertNotEmpty($textTypeType->getBindingType());
        self::assertNotEmpty(
            $textTypeType->convertToDatabaseValue(new TextValueObject('text'), $databasePlatform)
        );
        self::assertInstanceOf(
            TextValueObject::class,
            $textTypeType->convertToPHPValue('text2', $databasePlatform)
        );
        self::assertNotEmpty($textTypeType->convertToDatabaseValueSQL('text="text3"', $databasePlatform));
        self::assertNotEmpty($textTypeType->convertToPHPValueSQL('text="text4"', $databasePlatform));
        self::assertEmpty($textTypeType->getMappedDatabaseTypes($databasePlatform));
        self::assertNotEmpty(
            $textTypeType->getSQLDeclaration(
                [
                    'text' => ['columnName' => 'text', 'type' => 'TextType'],
                ],
                $databasePlatform
            )
        );
    }
}
