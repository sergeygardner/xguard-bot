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

namespace XGuard\Bot\Shared\Domain\DTO;

use JsonSerializable;

/**
 *
 */
final class CriteriaDTO implements JsonSerializable
{

    /**
     * @param string $class
     * @param array<string, mixed> $value
     */
    public function __construct(public readonly string $class, public readonly array $value)
    {

    }

    /**
     * @return array<string, mixed> 
     */
    public function jsonSerialize(): array
    {
        return [
            'class' => $this->class,
            'value' => $this->value,
        ];
    }
}
