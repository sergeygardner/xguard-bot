<?php declare(strict_types=1);

namespace Test\XGuard\Bot\Shared\Domain\DTO;

use JsonException;
use Test\XGuard\Bot\AbstractTestCase;
use XGuard\Bot\Shared\Domain\DTO\CriteriaDTO;

/**
 *
 */
final class CriteriaDTOTest extends AbstractTestCase
{

    /**
     * @return array[]
     */
    public static function dataProvider(): array
    {
        return [
            [
                [
                    'id' => 'id',
                ],
            ],
        ];
    }

    /**
     * @param array $data
     *
     * @return void
     * @dataProvider dataProvider
     * @throws JsonException
     */
    public function testConstruct(array $data): void
    {
        self::assertEquals(
            json_encode(['class' => self::class, 'value' => $data], JSON_THROW_ON_ERROR),
            json_encode(new CriteriaDTO(self::class, $data), JSON_THROW_ON_ERROR)
        );
    }
}
