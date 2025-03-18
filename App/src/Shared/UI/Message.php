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
use XGuard\Bot\Shared\Domain\Entity\MessageEntity;
use XGuard\Bot\Shared\Domain\ValueObject\BotNameValueObject;
use XGuard\Bot\Shared\Domain\ValueObject\TextValueObject;
use XGuard\Bot\Shared\Domain\ValueObject\TokenValueObject;
use XGuard\Bot\Shared\Domain\ValueObject\UuidValueObject;
use XGuard\Bot\Shared\Infrastructure\Doctrine\DBAL\Types\TextType;
use XGuard\Bot\Shared\Infrastructure\Doctrine\DBAL\Types\UuidType;
use XGuard\Bot\Shared\Infrastructure\Doctrine\Repository\MessageRepository;

/**
 *
 */
final class Message extends AbstractCommand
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
        Type::addType('TextType', TextType::class);
        Type::addType('DateType', DateTimeImmutableType::class);

        parent::__construct($options);
    }

    /**
     * @return void
     */
    public function create(): void
    {
        try {
            $messageRepository = new MessageRepository($this->entityManager);
            $message           = $messageRepository->findOne(
                [
                    'token' => new TokenValueObject($this->consoleOptionService->getToken()),
                    'name'  => new BotNameValueObject($this->consoleOptionService->getBotName()),
                ],
            );

            if (null === $message) {
                $this->entityManager->persist(
                    new MessageEntity(
                        id: UuidValueObject::generate(),
                        date_create: new DateTimeImmutable(),
                        channel: new UuidValueObject($this->consoleOptionService->getChannelId()),
                        text: new TextValueObject($this->consoleOptionService->getText()),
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
            $messageRepository = new MessageRepository($this->entityManager);
            $consoleTable      = new Console_Table();

            $consoleTable->setHeaders(
                [
                    'id',
                    'date_create',
                    'channel',
                    'text',
                ],
            );

            foreach ($messageRepository->findAll() as $message) {
                $consoleTable->addRow($message->jsonSerialize());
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
            $messageRepository = new MessageRepository($this->entityManager);
            $message           = $messageRepository->findOne(
                [
                    'id' => new UuidValueObject($this->consoleOptionService->getId()),
                ],
            );

            if (null !== $message) {
                $message->setText(new TextValueObject($this->consoleOptionService->getText()));
                $this->entityManager->persist($message);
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
            $messageRepository = new MessageRepository($this->entityManager);
            $message           = $messageRepository->findOne(
                [
                    'id' => new UuidValueObject($this->consoleOptionService->getId()),
                ],
            );

            if (null !== $message) {
                $this->entityManager->remove($message);
                $this->entityManager->flush();
            }

            $this->read();

        } catch (Throwable $e) {
            echo PHP_EOL, $e->getMessage(), PHP_EOL, UuidValueObject::generate(), PHP_EOL;
        }
    }
}
