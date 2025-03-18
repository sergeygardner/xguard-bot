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

namespace XGuard\Bot\Shared\UI;

use Console_Table;
use Doctrine\DBAL\Exception;
use Doctrine\DBAL\Types\Type;
use Doctrine\ORM\Exception\MissingMappingDriverImplementation;
use Doctrine\ORM\Exception\ORMException;
use Throwable;
use XGuard\Bot\Facebook\Domain\Entity\ChannelToBotEntity as FacebookChannelToBotEntity;
use XGuard\Bot\Facebook\Infrastructure\Repository\ChannelToBotRepositoryInterface as FacebookChannelToBotRepositoryInterface;
use XGuard\Bot\Shared\Domain\Entity\ChannelToBotEntity as SharedChannelToBotEntity;
use XGuard\Bot\Shared\Domain\ValueObject\UuidValueObject;
use XGuard\Bot\Shared\Infrastructure\Doctrine\DBAL\Types\UuidType;
use XGuard\Bot\Shared\Infrastructure\Repository\ChannelToBotRepositoryInterface as SharedChannelToBotRepositoryInterface;
use XGuard\Bot\Telegram\Domain\Entity\ChannelToBotEntity as TelegramChannelToBotEntity;
use XGuard\Bot\Telegram\Infrastructure\Repository\ChannelToBotRepositoryInterface as TelegramChannelToBotRepositoryInterface;

/**
 *
 */
abstract class AbstractChannelToBot extends AbstractCommand
{

    /**
     * @var class-string
     */
    protected string $entityClassName;

    /**
     * @var FacebookChannelToBotRepositoryInterface|TelegramChannelToBotRepositoryInterface|SharedChannelToBotRepositoryInterface $channelToBotRepository
     */
    protected FacebookChannelToBotRepositoryInterface|TelegramChannelToBotRepositoryInterface|SharedChannelToBotRepositoryInterface $channelToBotRepository;

    /**
     * @param array<string, mixed> $options
     *
     * @throws Exception
     * @throws MissingMappingDriverImplementation
     * @throws ORMException
     */
    public function __construct(array $options)
    {
        Type::addType('UuidType', UuidType::class);

        parent::__construct($options);
    }

    /**
     * @return void
     */
    public function create(): void
    {
        try {
            $channel = $this->channelToBotRepository->findOne(
                [
                    'channel_id' => new UuidValueObject($this->consoleOptionService->getChannelId()),
                    'bot_id'     => new UuidValueObject($this->consoleOptionService->getBotId()),
                ],
            );

            if (null === $channel) {
                $this->entityManager->persist(
                    new ($this->entityClassName)(
                        UuidValueObject::generate(),
                        new UuidValueObject($this->consoleOptionService->getChannelId()),
                        new UuidValueObject($this->consoleOptionService->getBotId()),
                    ),
                );
                $this->entityManager->flush();
            }

            $this->read();
        } catch (Throwable $e) {
            echo PHP_EOL, $e->getMessage(), PHP_EOL, UuidValueObject::generate(), PHP_EOL;
        }
    }

    /**
     * @return void
     */
    public function read(): void
    {
        try {
            $consoleTable = new Console_Table();

            $consoleTable->setHeaders(['channel_bot_id', 'channel_id', 'bot_id']);

            foreach ($this->channelToBotRepository->findAll() as $channel) {
                /**
                 * @var FacebookChannelToBotEntity|TelegramChannelToBotEntity|SharedChannelToBotEntity $channel
                 */
                $consoleTable->addRow($channel->jsonSerialize());
            }

            echo $consoleTable->getTable();
        } catch (Throwable $e) {
            echo PHP_EOL, $e->getMessage(), PHP_EOL, UuidValueObject::generate(), PHP_EOL;
        }
    }

    /**
     * @return void
     */
    public function update(): void
    {
        try {
            $channel = $this->channelToBotRepository->findOne(
                [
                    'id'         => new UuidValueObject($this->consoleOptionService->getId()),
                    'channel_id' => new UuidValueObject($this->consoleOptionService->getChannelId()),
                    'bot_id'     => new UuidValueObject($this->consoleOptionService->getBotId()),
                ],
            );

            if (null !== $channel) {
                $channel->setChannelId(new UuidValueObject($this->consoleOptionService->getNewChannelId()));
                $channel->setBotId(new UuidValueObject($this->consoleOptionService->getNewBotId()));

                $this->entityManager->persist($channel);
                $this->entityManager->flush();
            }

            $this->read();

        } catch (Throwable $e) {
            echo PHP_EOL, $e->getMessage(), PHP_EOL, UuidValueObject::generate(), PHP_EOL;
        }
    }

    /**
     * @return void
     */
    public function delete(): void
    {
        try {
            $channel = $this->channelToBotRepository->findOne(
                [
                    'id'         => new UuidValueObject($this->consoleOptionService->getId()),
                    'channel_id' => new UuidValueObject($this->consoleOptionService->getChannelId()),
                    'bot_id'     => new UuidValueObject($this->consoleOptionService->getBotId()),
                ],
            );

            if (null !== $channel) {
                $this->entityManager->remove($channel);
                $this->entityManager->flush();
            }

            $this->read();

        } catch (Throwable $e) {
            echo PHP_EOL, $e->getMessage(), PHP_EOL, UuidValueObject::generate(), PHP_EOL;
        }
    }
}
