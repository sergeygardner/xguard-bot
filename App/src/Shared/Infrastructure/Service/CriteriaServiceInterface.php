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

namespace XGuard\Bot\Shared\Infrastructure\Service;

use XGuard\Bot\Shared\Domain\DTO\CriteriaDTO;

/**
 *
 */
interface CriteriaServiceInterface
{

    /**
     * @return CriteriaDTO|null
     */
    public function getChannelToBotCriteria(): ?CriteriaDTO;

    /**
     * @return CriteriaDTO|null
     */
    public function getMessageCriteria(): ?CriteriaDTO;

    /**
     * @return CriteriaDTO|null
     */
    public function getMessageActionCriteria(): ?CriteriaDTO;
}
