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

namespace XGuard\Bot\Telegram\Infrastructure\Repository;

use XGuard\Bot\Telegram\Domain\Entity\ChannelToBotEntity;

/**
 * @method array<ChannelToBotEntity> findAll()
 */
interface ChannelToBotRepositoryInterface
{

    /**
     * @param array<string, mixed> $criteria
     *
     * @return ChannelToBotEntity|null
     */
    public function findOne(array $criteria = []): ?ChannelToBotEntity;
}
