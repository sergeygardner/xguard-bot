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
use DateTimeImmutable;
use Doctrine\DBAL\Exception;
use Doctrine\DBAL\Types\DateTimeImmutableType;
use Doctrine\DBAL\Types\Type;
use Doctrine\ORM\Exception\MissingMappingDriverImplementation;
use Doctrine\ORM\Exception\ORMException;
use Throwable;
use XGuard\Bot\Shared\Domain\Entity\MessageActionEntity;
use XGuard\Bot\Shared\Domain\ValueObject\ActionValueObject;
use XGuard\Bot\Shared\Domain\ValueObject\BotNameValueObject;
use XGuard\Bot\Shared\Domain\ValueObject\TokenValueObject;
use XGuard\Bot\Shared\Domain\ValueObject\UuidValueObject;
use XGuard\Bot\Shared\Infrastructure\Doctrine\DBAL\Types\ActionType;
use XGuard\Bot\Shared\Infrastructure\Doctrine\DBAL\Types\UuidType;
use XGuard\Bot\Shared\Infrastructure\Doctrine\Repository\MessageActionRepository;

/**
 *
 */
final class MessageAction extends AbstractCommand
{

    /**
     * @param array<string, mixed> $options
     *
     * @throws Exception
     * @throws MissingMappingDriverImplementation|ORMException
     */
    public function __construct(array $options)
    {
        Type::addType('UuidType', UuidType::class);
        Type::addType('ActionType', ActionType::class);
        Type::addType('DateType', DateTimeImmutableType::class);

        parent::__construct($options);
    }

    /**
     * @return void
     */
    public function create(): void
    {
        try {
            $messageActionRepository = new MessageActionRepository($this->entityManager);
            $messageAction           = $messageActionRepository->findOne(
                [
                    'token' => new TokenValueObject($this->consoleOptionService->getToken()),
                    'name'  => new BotNameValueObject($this->consoleOptionService->getBotName()),
                ],
            );

            if (null === $messageAction) {
                $this->entityManager->persist(
                    new MessageActionEntity(
                        id: UuidValueObject::generate(),
                        message_id: UuidValueObject::generate(),
                        channel_to_bot_id: UuidValueObject::generate(),
                        action_date: new DateTimeImmutable(),
                        action: new ActionValueObject($this->consoleOptionService->getAction()),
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
            $messageActionRepository = new MessageActionRepository($this->entityManager);
            $consoleTable            = new Console_Table();

            $consoleTable->setHeaders(
                [
                    'id',
                    'message_id',
                    'channel_to_bot_id',
                    'action_date',
                    'action',
                ],
            );

            foreach ($messageActionRepository->findAll() as $messageAction) {
                $consoleTable->addRow($messageAction->jsonSerialize());
            }

            echo $consoleTable->getTable();
        } catch (Throwable $e) {
            echo PHP_EOL, $e->getMessage(), PHP_EOL, UuidValueObject::generate(), PHP_EOL, $e->getTraceAsString();
        }
    }

    /**
     * @return void
     */
    public function update(): void
    {
        try {
            $messageActionRepository = new MessageActionRepository($this->entityManager);
            $messageAction           = $messageActionRepository->findOne(
                [
                    'id' => new UuidValueObject($this->consoleOptionService->getId()),
                ],
            );

            if (null !== $messageAction) {
                $messageAction->setAction(new ActionValueObject($this->consoleOptionService->getAction()));

                $this->entityManager->persist($messageAction);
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
            $messageActionRepository = new MessageActionRepository($this->entityManager);
            $messageAction           = $messageActionRepository->findOne(
                [
                    'id' => new UuidValueObject($this->consoleOptionService->getId()),
                ],
            );

            if (null !== $messageAction) {
                $this->entityManager->remove($messageAction);
                $this->entityManager->flush();
            }

            $this->read();

        } catch (Throwable $e) {
            echo PHP_EOL, $e->getMessage(), PHP_EOL, UuidValueObject::generate(), PHP_EOL;
        }
    }
}
