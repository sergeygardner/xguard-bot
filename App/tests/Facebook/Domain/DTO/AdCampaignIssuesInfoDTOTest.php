<?php
declare(strict_types=1);

namespace Test\XGuard\Bot\Facebook\Domain\DTO;

use JsonException;
use Test\XGuard\Bot\AbstractTestCase;
use XGuard\Bot\Facebook\Application\Service\DTOFactoryService;

/**
 *
 */
final class AdCampaignIssuesInfoDTOTest extends AbstractTestCase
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
                        'error_code'    => 444,
                        'error_message' => 'error_message',
                        'error_summary' => 'error_summary',
                        'error_type'    => 'error_type',
                        'level'         => 'level',
                    ],
                ],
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

        self::assertNull($DTOFactoryService->createDTOFromAdCampaignIssuesInfo(null));

        $adCampaignIssuesInfoDTO = $DTOFactoryService->createDTOFromAdCampaignIssuesInfo($data);

        foreach ($adCampaignIssuesInfoDTO as $key => $adCampaignIssueInfoDTO) {
            self::assertIsObject($adCampaignIssueInfoDTO);
            self::assertEquals($data[$key]['error_code'], $adCampaignIssueInfoDTO->error_code);
            self::assertEquals($data[$key]['error_message'], $adCampaignIssueInfoDTO->error_message);
            self::assertEquals($data[$key]['error_summary'], $adCampaignIssueInfoDTO->error_summary);
            self::assertEquals($data[$key]['error_type'], $adCampaignIssueInfoDTO->error_type);
            self::assertEquals($data[$key]['level'], $adCampaignIssueInfoDTO->level);
        }

        self::assertEquals(
            json_encode($data, JSON_THROW_ON_ERROR),
            json_encode($adCampaignIssuesInfoDTO, JSON_THROW_ON_ERROR),
        );
    }
}
