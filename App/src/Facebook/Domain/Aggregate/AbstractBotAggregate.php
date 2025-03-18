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

namespace XGuard\Bot\Facebook\Domain\Aggregate;

use DateTimeImmutable;
use XGuard\Bot\Facebook\Domain\Entity\BotEntity;
use XGuard\Bot\Facebook\Domain\Entity\ChannelEntity;
use XGuard\Bot\Facebook\Domain\Entity\ChannelToBotEntity;
use XGuard\Bot\Facebook\Domain\Exception\BotAggregateBuildDomainException;
use XGuard\Bot\Facebook\Infrastructure\Repository\BotRepositoryInterface;
use XGuard\Bot\Facebook\Infrastructure\Repository\ChannelRepositoryInterface;
use XGuard\Bot\Facebook\Infrastructure\Repository\ChannelToBotRepositoryInterface;
use XGuard\Bot\Facebook\Infrastructure\Service\CriteriaServiceInterface;
use XGuard\Bot\Facebook\Infrastructure\Service\RequestServiceInterface;
use XGuard\Bot\Shared\Domain\Entity\MessageActionEntity;
use XGuard\Bot\Shared\Domain\Entity\MessageEntity;
use XGuard\Bot\Shared\Domain\ValueObject\ActionValueObject;
use XGuard\Bot\Shared\Domain\ValueObject\TextValueObject;
use XGuard\Bot\Shared\Domain\ValueObject\UuidValueObject;
use XGuard\Bot\Shared\Infrastructure\Repository\MessageActionRepositoryInterface;
use XGuard\Bot\Shared\Infrastructure\Repository\MessageRepositoryInterface;

/**
 *
 */
abstract class AbstractBotAggregate implements BotAggregateInterface
{
    /**
     *
     */
    public function __construct(
        public readonly BotRepositoryInterface $botRepository,
        public readonly ChannelRepositoryInterface $channelRepository,
        public readonly ChannelToBotRepositoryInterface $channelToBotRepository,
        public readonly MessageRepositoryInterface $messageRepository,
        public readonly MessageActionRepositoryInterface $messageActionRepository,
        public readonly RequestServiceInterface $requestService,
        public readonly CriteriaServiceInterface $criteriaService,
    ) {
    }

    /**
     * @return BotEntity
     */
    public function findBotEntity(): BotEntity
    {
        $botEntity = $this->botRepository->findOne($this->criteriaService->getBotCriteria()->value);

        if ($botEntity === null) {
            throw new BotAggregateBuildDomainException('The bot entity is empty!');
        }

        return $botEntity;
    }

    /**
     * @return ChannelEntity
     */
    public function findChannelEntity(): ChannelEntity
    {
        $channelEntity = $this->channelRepository->findOne($this->criteriaService->getChannelCriteria()->value);

        if ($channelEntity === null) {
            throw new BotAggregateBuildDomainException('The channel entity is empty!');
        }

        return $channelEntity;
    }

    /**
     * @param BotEntity $botEntity
     *
     * @return ChannelToBotEntity
     */
    public function findChannelToBotEntity(BotEntity $botEntity): ChannelToBotEntity
    {
        $channelToBotEntity = $this->channelToBotRepository->findOneByBotId($botEntity->getId());

        if ($channelToBotEntity === null) {
            throw new BotAggregateBuildDomainException('The ChannelToBot entity is empty!');
        }

        return $channelToBotEntity;
    }

    /**
     * @inheritDoc
     */
    public function launchGetPosts(ChannelEntity $channelEntity, ChannelToBotEntity $channelToBotEntity): void
    {
        $channelId = (string)$channelEntity->getId()->getValue();

        foreach ($this->getPosts($channelEntity) as $post) {
            $messageEntity = new MessageEntity(
                UuidValueObject::generate(),
                $post->created_time,
                new UuidValueObject($channelId),
                new TextValueObject($post->message),
            );

            $this->messageRepository->save($messageEntity);
            $this->messageActionRepository->save(
                new MessageActionEntity(
                    UuidValueObject::generate(),
                    $messageEntity->getId(),
                    $channelToBotEntity->getId(),
                    new DateTimeImmutable(),
                    ActionValueObject::createOpen(),
                ),
            );
        }

        $this->messageActionRepository->flush();
    }

    /**
     * @inheritDoc
     */
    public function getPosts(ChannelEntity $channelEntity): array
    {
        return $this->requestService->do($channelEntity);
    }
}
