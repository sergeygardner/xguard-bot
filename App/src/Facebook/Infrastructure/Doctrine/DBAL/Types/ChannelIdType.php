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

namespace XGuard\Bot\Facebook\Infrastructure\Doctrine\DBAL\Types;

use Doctrine\DBAL\Platforms\AbstractPlatform;
use Doctrine\DBAL\Types\ConversionException;
use Doctrine\DBAL\Types\Type;
use Throwable;
use XGuard\Bot\Facebook\Domain\ValueObject\ChannelIdValueObject;

/**
 * DBAL ChannelId
 */
final class ChannelIdType extends Type
{

    /**
     * {@inheritDoc}
     * @throws ConversionException
     */
    public function convertToPHPValue($value, AbstractPlatform $platform): ?ChannelIdValueObject
    {
        if ($value === null) {
            return null;
        }

        try {
            return new ChannelIdValueObject((string)$value);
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
        if (!($value instanceof ChannelIdValueObject)) {
            throw new ConversionException(
                message: sprintf(
                    'Value (%s) is not an instance of (%s)',
                    var_export($value, true),
                    ChannelIdValueObject::class,
                ),
            );
        }

        return $value->getValue();
    }

    public function getSQLDeclaration(array $column, AbstractPlatform $platform): string
    {
        return $platform->getBigIntTypeDeclarationSQL($column);
    }
}
