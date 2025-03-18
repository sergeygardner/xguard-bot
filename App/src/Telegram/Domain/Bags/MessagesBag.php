<?php

namespace XGuard\Bot\Telegram\Domain\Bags;

use XGuard\Bot\Shared\Domain\Entity\MessageActionEntity;
use XGuard\Bot\Shared\Domain\Entity\MessageEntity;

final class MessagesBag
{

    /**
     * @var array<int, MessageActionEntity>
     */
    public array $messageActionEntities = [];

    /**
     * @var array<int, MessageEntity>
     */
    public array $messageEntities = [];

    public function setMessageActionEntities(MessageActionEntity ...$messageActionEntities): void
    {
        $this->messageActionEntities = $messageActionEntities;
    }

    public function setMessageEntities(MessageEntity ...$messageEntities): void
    {
        $this->messageEntities = $messageEntities;
    }
}
