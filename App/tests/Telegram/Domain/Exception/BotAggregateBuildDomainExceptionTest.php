<?php declare(strict_types=1);

namespace Test\XGuard\Bot\Telegram\Domain\Exception;

use Test\XGuard\Bot\AbstractTestCase;
use XGuard\Bot\Telegram\Domain\Exception\BotAggregateBuildDomainException;

/**
 *
 */
final class BotAggregateBuildDomainExceptionTest extends AbstractTestCase
{

    /**
     * @return void
     */
    public function testConstruct(): void
    {
        $this->expectException(BotAggregateBuildDomainException::class);

        throw new BotAggregateBuildDomainException('test');
    }
}
