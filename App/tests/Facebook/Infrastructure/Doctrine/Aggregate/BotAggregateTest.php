<?php declare(strict_types=1);

namespace Test\XGuard\Bot\Facebook\Infrastructure\Doctrine\Aggregate;

use GuzzleHttp\Client;
use Test\XGuard\Bot\AbstractTestCase;
use XGuard\Bot\Facebook\Application\Service\DTOFactoryService;
use XGuard\Bot\Facebook\Domain\Entity\BotEntity;
use XGuard\Bot\Facebook\Domain\Entity\ChannelEntity;
use XGuard\Bot\Facebook\Domain\Exception\BotAggregateBuildDomainException;
use XGuard\Bot\Facebook\Infrastructure\Doctrine\Aggregate\BotAggregate;
use XGuard\Bot\Facebook\Infrastructure\Doctrine\Repository\BotRepository;
use XGuard\Bot\Facebook\Infrastructure\Doctrine\Repository\ChannelRepository;
use XGuard\Bot\Facebook\Infrastructure\Service\CriteriaService;
use XGuard\Bot\Facebook\Infrastructure\Service\GuzzleAuthenticationService;
use XGuard\Bot\Facebook\Infrastructure\Service\GuzzleRequestService;
use XGuard\Bot\Facebook\Infrastructure\Service\RequestURIService;
use XGuard\Bot\Shared\Domain\DTO\CriteriaDTO;
use XGuard\Bot\Shared\Domain\Entity\ChannelToBotEntity;
use XGuard\Bot\Shared\Domain\Entity\MessageActionEntity;
use XGuard\Bot\Shared\Domain\Entity\MessageEntity;
use XGuard\Bot\Shared\Domain\ValueObject\BaseURIValueObject;
use XGuard\Bot\Shared\Domain\ValueObject\BotNameValueObject;
use XGuard\Bot\Shared\Domain\ValueObject\ChannelNameValueObject;
use XGuard\Bot\Shared\Infrastructure\Doctrine\Repository\ChannelToBotRepository;
use XGuard\Bot\Shared\Infrastructure\Doctrine\Repository\MessageActionRepository;
use XGuard\Bot\Shared\Infrastructure\Doctrine\Repository\MessageRepository;

/**
 *
 */
final class BotAggregateTest extends AbstractTestCase
{
    /**
     * @return void
     */
    public function testConstruct(): void
    {
        $this->expectException(BotAggregateBuildDomainException::class);
        
        $botAggregate = $this->getBotAggregate();

        $botEntity = $botAggregate->findBotEntity();

        self::assertIsObject($botEntity);
        self::assertIsObject($botAggregate->findChannelEntity());
        self::assertIsObject($botAggregate->findChannelToBotEntity($botEntity));
    }

    /**
     * @return void
     */
    public function testSave(): void
    {
        $this->markTestSkipped();
    }

    /**
     * @return void
     */
    public function testFlush(): void
    {
        $this->markTestSkipped();
    }

    private function getBotAggregate(): BotAggregate
    {
        $this->mockClassesMetadata(
            BotEntity::class,
            ChannelEntity::class,
            ChannelToBotEntity::class,
            MessageEntity::class,
            MessageActionEntity::class,
        );

        $guzzleClient      = new Client();
        $requestURIService = new RequestURIService(
            new BaseURIValueObject('baseURI'),
        );
        $DTOFactoryService = new DTOFactoryService();

        return new BotAggregate(
            botRepository: new BotRepository(
                $this->mockedEntityManager,
            ),
            channelRepository: new ChannelRepository(
                $this->mockedEntityManager,
            ),
            channelToBotRepository: new ChannelToBotRepository(
                $this->mockedEntityManager,
            ),
            messageRepository: new MessageRepository(
                $this->mockedEntityManager,
            ),
            messageActionRepository: new MessageActionRepository(
                $this->mockedEntityManager,
            ),
            requestService: new GuzzleRequestService(
                $guzzleClient,
                $requestURIService,
                $DTOFactoryService,
                new GuzzleAuthenticationService(
                    $guzzleClient,
                    $requestURIService,
                    $DTOFactoryService,
                ),
            ),
            criteriaService: new CriteriaService(
                new CriteriaDTO(
                    BotRepository::class,
                    [
                        'name' => new BotNameValueObject(
                            'botName',
                        ),
                    ],
                ),
                new CriteriaDTO(
                    ChannelRepository::class,
                    [
                        'name' => new ChannelNameValueObject(
                            'channelName',
                        ),
                    ],
                ),
            ),
        );
    }
}
