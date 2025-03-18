<?php declare(strict_types=1);

namespace Test\XGuard\Bot\Facebook\Domain\Exception;

use Test\XGuard\Bot\AbstractTestCase;
use XGuard\Bot\Facebook\Domain\Exception\ModifyReadOnlyPropertyInDTOException;

/**
 *
 */
final class ModifyReadOnlyPropertyInDTOExceptionTest extends AbstractTestCase
{

    /**
     * @return void
     * @throws ModifyReadOnlyPropertyInDTOException
     */
    public function testConstruct(): void
    {
        $this->expectException(ModifyReadOnlyPropertyInDTOException::class);

        throw new ModifyReadOnlyPropertyInDTOException(self::class, 'name', '');
    }
}
