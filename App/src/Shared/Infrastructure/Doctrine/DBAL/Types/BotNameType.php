<?php
declare(strict_types=1);
/*
 * This file is part of XGuardBot.
 *
 * 2023 (c) Sergei Gardner <sergeigardner@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace XGuard\Bot\Shared\Infrastructure\Doctrine\DBAL\Types;

use Doctrine\DBAL\Platforms\AbstractPlatform;
use Doctrine\DBAL\Types\ConversionException;
use Doctrine\DBAL\Types\StringType;
use Throwable;
use XGuard\Bot\Shared\Domain\ValueObject\BotNameValueObject;

/**
 * DBAL BotName
 */
final class BotNameType extends StringType
{

    /**
     * {@inheritDoc}
     * @throws ConversionException
     */
    public function convertToPHPValue($value, AbstractPlatform $platform): ?BotNameValueObject
    {
        if ($value === null) {
            return null;
        }

        try {
            return new BotNameValueObject($value);
        } catch (Throwable $exception) {
            throw new ConversionException(
                previous: $exception,
            );
        }
    }

    /**
     * {@inheritDoc}
     * @throws ConversionException
     */
    public function convertToDatabaseValue($value, AbstractPlatform $platform): string
    {
        if (!($value instanceof BotNameValueObject)) {
            throw new ConversionException(
                message: sprintf(
                    'Value (%s) is not an instance of (%s)',
                    var_export($value, true),
                    BotNameValueObject::class,
                ),
            );
        }

        return (string)$value;
    }

}
