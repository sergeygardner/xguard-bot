<?php declare(strict_types=1);

namespace Test\XGuard\Bot\Facebook\Domain\DTO;

use JsonException;
use Test\XGuard\Bot\AbstractTestCase;
use XGuard\Bot\Facebook\Application\Service\DTOFactoryService;
use XGuard\Bot\Facebook\Domain\Exception\ModifyReadOnlyPropertyInDTOException;

/**
 *
 */
final class ReachFrequencySpecDTOTest extends AbstractTestCase
{

    /**
     * @return array[]
     */
    public static function dataProvider(): array
    {
        return [
            [
                [null],
            ],
            [
                [1],
            ],
            [
                ['test'],
            ],
        ];
    }

    /**
     * @param array $data
     *
     * @return void
     * @throws JsonException
     * @dataProvider dataProvider
     */
    public function testConstruct(array $data): void
    {
        $DTOFactoryService = new DTOFactoryService();

        self::assertNull($DTOFactoryService->createDTOFromReachFrequencySpec(null));

        $reachFrequencySpecDTO = $DTOFactoryService->createDTOFromReachFrequencySpec($data);

        self::assertIsObject($reachFrequencySpecDTO);
        self::assertEquals($data[0], $reachFrequencySpecDTO->{0});
        self::assertIsBool(isset($reachFrequencySpecDTO->{0}));
        self::assertEquals($data, $reachFrequencySpecDTO->jsonSerialize());
        self::assertEquals(
            json_encode($data, JSON_THROW_ON_ERROR),
            json_encode($reachFrequencySpecDTO, JSON_THROW_ON_ERROR)
        );

        $this->expectException(ModifyReadOnlyPropertyInDTOException::class);

        $reachFrequencySpecDTO->{0} = $data;
    }
}
