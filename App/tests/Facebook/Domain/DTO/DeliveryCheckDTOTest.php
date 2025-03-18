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
final class DeliveryCheckDTOTest extends AbstractTestCase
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

        self::assertNull($DTOFactoryService->createDTOFromDeliveryCheck(null));

        $deliveryChecksDTO = $DTOFactoryService->createDTOFromDeliveryCheck($data);

        foreach ($deliveryChecksDTO as $key => $deliveryCheckDTO) {
            self::assertIsObject($deliveryCheckDTO);
            self::assertEquals($data[$key][0], $deliveryCheckDTO->{0});
            self::assertIsBool(isset($deliveryCheckDTO->{0}));
            self::assertEquals($data[$key], $deliveryCheckDTO->jsonSerialize());
            self::assertEquals(
                json_encode($data[$key], JSON_THROW_ON_ERROR),
                json_encode($deliveryCheckDTO, JSON_THROW_ON_ERROR),
            );

            $this->expectException(ModifyReadOnlyPropertyInDTOException::class);

            $deliveryCheckDTO->{0} = $data[$key];
        }
    }
}
