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

namespace XGuard\Bot\Telegram\Domain\Aggregate;

use DateTimeImmutable;
use XGuard\Bot\Shared\Domain\Entity\ChannelToBotEntity;
use XGuard\Bot\Shared\Domain\Entity\MessageActionEntity;
use XGuard\Bot\Shared\Domain\Entity\MessageEntity;
use XGuard\Bot\Shared\Domain\ValueObject\ActionValueObject;
use XGuard\Bot\Shared\Infrastructure\Repository\ChannelToBotRepositoryInterface;
use XGuard\Bot\Shared\Infrastructure\Repository\MessageActionRepositoryInterface;
use XGuard\Bot\Shared\Infrastructure\Repository\MessageRepositoryInterface;
use XGuard\Bot\Telegram\Domain\Bags\MessagesBag;
use XGuard\Bot\Telegram\Domain\DTO\MessageDTO;
use XGuard\Bot\Telegram\Domain\Entity\BotEntity;
use XGuard\Bot\Telegram\Domain\Entity\ChannelEntity;
use XGuard\Bot\Telegram\Domain\Exception\BotAggregateBuildDomainException;
use XGuard\Bot\Telegram\Domain\Exception\BotAggregatePostMessagesRuntimeException;
use XGuard\Bot\Telegram\Infrastructure\Repository\BotRepositoryInterface;
use XGuard\Bot\Telegram\Infrastructure\Repository\ChannelRepositoryInterface;
use XGuard\Bot\Telegram\Infrastructure\Service\CriteriaServiceInterface;
use XGuard\Bot\Telegram\Infrastructure\Service\RequestServiceInterface;

/**
 *
 */
abstract class AbstractBotAggregate implements BotAggregateInterface
{
    /**
     * @param BotRepositoryInterface           $botRepository
     * @param ChannelRepositoryInterface       $channelRepository
     * @param ChannelToBotRepositoryInterface  $channelToBotRepository
     * @param MessageRepositoryInterface       $messageRepository
     * @param MessageActionRepositoryInterface $messageActionRepository
     * @param CriteriaServiceInterface         $criteriaService
     * @param RequestServiceInterface          $requestService
     */
    public function __construct(
        public readonly BotRepositoryInterface $botRepository,
        public readonly ChannelRepositoryInterface $channelRepository,
        public readonly ChannelToBotRepositoryInterface $channelToBotRepository,
        public readonly MessageRepositoryInterface $messageRepository,
        public readonly MessageActionRepositoryInterface $messageActionRepository,
        public readonly CriteriaServiceInterface $criteriaService,
        public readonly RequestServiceInterface $requestService,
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
     * @param ChannelToBotEntity $channelToBotEntity
     *
     * @return array<int, MessageActionEntity>
     */
    public function findMessageActions(ChannelToBotEntity $channelToBotEntity): array
    {
        return $this->messageActionRepository->findAllByChannelToBotByAction(
            $channelToBotEntity,
            ActionValueObject::createOpen(),
        );
    }

    /**
     * @param MessageActionEntity ...$messageActionEntities
     *
     * @return array<int, MessageEntity>
     */
    public function findMessages(MessageActionEntity ...$messageActionEntities): array
    {
        $messageEntities = $this->messageRepository->findAllByActions(...$messageActionEntities);

        if (empty($messageEntities)) {
            throw new BotAggregateBuildDomainException('The message entities are empty!');
        }

        return $messageEntities;
    }

    /**
     * @inheritDoc
     */
    public function launchPostMessages(ChannelEntity $channelEntity, MessagesBag $messagesBag): void
    {
        foreach ($messagesBag->messageActionEntities as $messageAction) {
            $messageEntity = $messagesBag->messageEntities[$messageAction->getMessageId()->getValue()] ?? null;

            if (null === $messageEntity) {
                throw new BotAggregatePostMessagesRuntimeException('The message entity is empty!');
            }

            $this->postMessage(
                $channelEntity,
                $messageEntity,
            );

            $messageAction->setActionDate(new DateTimeImmutable());
            $messageAction->setAction(ActionValueObject::createSent());

            $this->messageActionRepository->save($messageAction);
        }

        $this->messageActionRepository->flush();
    }

    /**
     * @inheritDoc
     */
    public function postMessage(ChannelEntity $channelEntity, MessageEntity $messageEntity): MessageDTO
    {
        return $this->requestService->sendMessage($channelEntity, $messageEntity);
    }
}
