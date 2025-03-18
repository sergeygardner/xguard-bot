<?php declare(strict_types=1);

namespace Test\XGuard\Bot\Shared\Domain\Exception;

use Test\XGuard\Bot\AbstractTestCase;
use XGuard\Bot\Shared\Domain\Exception\InvalidObjectValueException;

/**
 *
 */
final class InvalidObjectValueExceptionTest extends AbstractTestCase
{

    /**
     * @return void
     */
    public function testConstruct(): void
    {
        $this->expectException(InvalidObjectValueException::class);

        throw new InvalidObjectValueException('test');
    }
}
