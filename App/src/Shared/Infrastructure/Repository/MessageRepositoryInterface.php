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

namespace XGuard\Bot\Shared\Infrastructure\Repository;

use XGuard\Bot\Shared\Domain\Entity\MessageActionEntity;
use XGuard\Bot\Shared\Domain\Entity\MessageEntity;

/**
 *
 */
interface MessageRepositoryInterface
{

    /**
     * @param array<string, mixed> $criteria
     *
     * @return MessageEntity|null
     */
    public function findOne(array $criteria = []): ?MessageEntity;

    /**
     * @param MessageActionEntity ...$messageActions
     *
     * @return array<MessageEntity>
     */
    public function findAllByActions(MessageActionEntity ...$messageActions): array;

    /**
     * @param MessageEntity $messageEntity
     *
     * @return void
     */
    public function save(MessageEntity $messageEntity): void;
}
