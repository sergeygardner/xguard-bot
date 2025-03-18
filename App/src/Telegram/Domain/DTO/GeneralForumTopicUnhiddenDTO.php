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

namespace XGuard\Bot\Telegram\Domain\DTO;

use JsonSerializable;

/**
 * This class represents a service message about General forum topic unhidden in the chat. Currently, it holds no information.
 */
final class GeneralForumTopicUnhiddenDTO implements JsonSerializable
{
    /**
     * @param array<string, mixed> $values
     */
    public function __construct(public readonly array $values)
    {
    }

    /**
     * @return array<string, mixed> 
     */
    public function jsonSerialize(): array
    {
        return $this->values;
    }
}
