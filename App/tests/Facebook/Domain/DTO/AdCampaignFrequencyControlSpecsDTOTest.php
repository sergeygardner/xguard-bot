<?php
declare(strict_types=1);

namespace Test\XGuard\Bot\Facebook\Domain\DTO;

use JsonException;
use Test\XGuard\Bot\AbstractTestCase;
use TypeError;
use XGuard\Bot\Facebook\Application\Service\DTOFactoryService;
use XGuard\Bot\Facebook\Domain\Enum\AdCampaignFrequencyControlSpecsEnum;

/**
 *
 */
final class AdCampaignFrequencyControlSpecsDTOTest extends AbstractTestCase
{

    /**
     * @return array[]
     */
    public static function dataProvider(): array
    {
        return [
            [
                [
                    [
                        'event'         => AdCampaignFrequencyControlSpecsEnum::IMPRESSIONS->name,
                        'interval_days' => 1,
                        'max_frequency' => 2,
                    ],
                ],
                '',
            ],
            [
                [
                    [
                        'event'         => 'IMPRESSIONS2',//AdCampaignFrequencyControlSpecsEnum::IMPRESSIONS2?
                        'interval_days' => 1,
                        'max_frequency' => 2,
                    ],
                ],
                TypeError::class,
            ],
        ];
    }

    /**
     * @param array  $data
     * @param string $exception
     *
     * @return void
     * @throws JsonException
     * @dataProvider dataProvider
     */
    public function testConstruct(array $data, string $exception): void
    {
        if (!empty($exception)) {
            $this->expectException($exception);
        }

        $DTOFactoryService = new DTOFactoryService();

        self::assertNull($DTOFactoryService->createDTOFromAdCampaignFrequencyControlSpecs(null));

        $adCampaignFrequencyControlSpecsDTO = $DTOFactoryService->createDTOFromAdCampaignFrequencyControlSpecs($data);

        foreach ($adCampaignFrequencyControlSpecsDTO as $key => $adCampaignFrequencyControlSpecDTO) {
            self::assertIsObject($adCampaignFrequencyControlSpecDTO);
            self::assertEquals(
                constant((AdCampaignFrequencyControlSpecsEnum::class).'::'.$data[$key]['event']),
                $adCampaignFrequencyControlSpecDTO->event,
            );
            self::assertEquals($data[$key]['interval_days'], $adCampaignFrequencyControlSpecDTO->interval_days);
            self::assertEquals($data[$key]['max_frequency'], $adCampaignFrequencyControlSpecDTO->max_frequency);
        }

        self::assertEquals(
            json_encode($data, JSON_THROW_ON_ERROR),
            json_encode($adCampaignFrequencyControlSpecsDTO, JSON_THROW_ON_ERROR),
        );
    }
}
