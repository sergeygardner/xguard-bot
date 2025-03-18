<?php declare(strict_types=1);

namespace Test\XGuard\Bot\Telegram\Infrastructure\Doctrine\DBAL\Types;

use Doctrine\DBAL\Exception;
use Test\XGuard\Bot\AbstractTestCase;
use XGuard\Bot\Shared\Domain\ValueObject\BotNameValueObject;
use XGuard\Bot\Shared\Infrastructure\Doctrine\DBAL\Types\BotNameType;

/**
 *
 */
final class BotNameTypeTest extends AbstractTestCase
{

    /**
     * @return void
     * @throws Exception
     */
    public function testConstruct(): void
    {

        $databasePlatform = $this->mockedEntityManager->getConnection()->getDatabasePlatform();
        $botNameType      = new BotNameType();
        self::assertIsObject($botNameType);
        self::assertNotEmpty($botNameType->getBindingType());
        self::assertNotEmpty(
            $botNameType->convertToDatabaseValue(new BotNameValueObject('botName'), $databasePlatform)
        );
        self::assertInstanceOf(
            BotNameValueObject::class,
            $botNameType->convertToPHPValue('botName', $databasePlatform)
        );
        self::assertNotEmpty($botNameType->convertToDatabaseValueSQL('bot_name="BOT_NAME"', $databasePlatform));
        self::assertNotEmpty($botNameType->convertToPHPValueSQL('bot_name="BOT_NAME"', $databasePlatform));
        self::assertEmpty($botNameType->getMappedDatabaseTypes($databasePlatform));
        self::assertNotEmpty(
            $botNameType->getSQLDeclaration(
                [
                    'name' => ['columnName' => 'name', 'type' => 'BotNameType'],
                ],
                $databasePlatform
            )
        );
    }
}
