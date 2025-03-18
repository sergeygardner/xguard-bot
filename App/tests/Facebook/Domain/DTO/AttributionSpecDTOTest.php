<?php
declare(strict_types=1);

namespace Test\XGuard\Bot\Facebook\Domain\DTO;

use JsonException;
use Test\XGuard\Bot\AbstractTestCase;
use XGuard\Bot\Facebook\Application\Service\DTOFactoryService;
use XGuard\Bot\Facebook\Domain\Exception\ModifyReadOnlyPropertyInDTOException;

/**
 *
 */
final class AttributionSpecDTOTest extends AbstractTestCase
{

    /**
     * @return array[]
     */
    public static function dataProvider(): array
    {
        return [
            [
                [[null]],
            ],
            [
                [[1]],
            ],
            [
                [['test']],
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

        self::assertNull($DTOFactoryService->createDTOFromAttributionSpec(null));

        $attributionSpecsDTO = $DTOFactoryService->createDTOFromAttributionSpec($data);

        foreach ($attributionSpecsDTO as $key => $attributionSpecDTO) {
            self::assertIsObject($attributionSpecDTO);
            self::assertEquals($data[$key][0], $attributionSpecDTO->{0});
            self::assertIsBool(isset($attributionSpecDTO->{0}));
            self::assertEquals($data[$key], $attributionSpecDTO->jsonSerialize());
            self::assertEquals(
                json_encode($data[$key], JSON_THROW_ON_ERROR),
                json_encode($attributionSpecDTO, JSON_THROW_ON_ERROR),
            );

            $this->expectException(ModifyReadOnlyPropertyInDTOException::class);

            $attributionSpecDTO->{0} = $data[$key];
        }
    }
}
