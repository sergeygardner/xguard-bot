<?php declare(strict_types=1);

namespace Test\XGuard\Bot\Facebook\Domain\Exception;

use Test\XGuard\Bot\AbstractTestCase;
use XGuard\Bot\Facebook\Domain\Exception\BotAggregateGetMessagesRuntimeException;

/**
 *
 */
final class BotAggregateGetMessagesRuntimeExceptionTest extends AbstractTestCase
{

    /**
     * @return void
     * @throws BotAggregateGetMessagesRuntimeException
     */
    public function testConstruct(): void
    {
        $this->expectException(BotAggregateGetMessagesRuntimeException::class);

        throw new BotAggregateGetMessagesRuntimeException();
    }
}
