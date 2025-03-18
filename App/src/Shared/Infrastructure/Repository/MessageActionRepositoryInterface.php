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

use XGuard\Bot\Shared\Domain\Entity\ChannelToBotEntity;
use XGuard\Bot\Shared\Domain\Entity\MessageActionEntity;
use XGuard\Bot\Shared\Domain\ValueObject\ActionValueObject;

/**
 *
 */
interface MessageActionRepositoryInterface
{

    /**
     * @param array<string, mixed> $criteria
     *
     * @return MessageActionEntity|null
     */
    public function findOne(array $criteria = []): ?MessageActionEntity;

    /**
     * @param ChannelToBotEntity $channelToBotEntity
     * @param ActionValueObject  $action
     *
     * @return array<int, MessageActionEntity>
     */
    public function findAllByChannelToBotByAction(
        ChannelToBotEntity $channelToBotEntity,
        ActionValueObject $action,
    ): array;

    /**
     * @param MessageActionEntity $messageActionEntity
     *
     * @return void
     */
    public function save(MessageActionEntity $messageActionEntity): void;

    /**
     * @return void
     */
    public function flush(): void;
}
