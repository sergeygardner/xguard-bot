<?php declare(strict_types=1);

namespace Test\XGuard\Bot\Facebook\Domain\Enum;

use JsonException;
use Test\XGuard\Bot\AbstractTestCase;
use XGuard\Bot\Facebook\Domain\Enum\AdCampaignFrequencyControlSpecsEnum;

/**
 *
 */
final class AdCampaignFrequencyControlSpecsEnumTest extends AbstractTestCase
{

    /**
     * @return void
     * @throws JsonException
     */
    public function testJsonSerialize(): void
    {
        foreach (AdCampaignFrequencyControlSpecsEnum::cases() as $case) {
            self::assertEquals(json_encode($case->name, JSON_THROW_ON_ERROR), json_encode($case, JSON_THROW_ON_ERROR));
        }
    }
}
