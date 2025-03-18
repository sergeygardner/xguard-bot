<?php
declare(strict_types=1);
/*
 * This file is part of XGuardBot.
 *
 * 2023 (c) Sergei Gardner <sergeigardner@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace XGuard\Bot\Facebook\Application\Service;

use XGuard\Bot\Facebook\Domain\DTO\AdAccountDTO;
use XGuard\Bot\Facebook\Domain\DTO\AdAccountPromotableObjectsDTO;
use XGuard\Bot\Facebook\Domain\DTO\AdBidAdjustmentsDTO;
use XGuard\Bot\Facebook\Domain\DTO\AdCampaignBidConstraintDTO;
use XGuard\Bot\Facebook\Domain\DTO\AdCampaignFrequencyControlSpecsDTO;
use XGuard\Bot\Facebook\Domain\DTO\AdCampaignIssuesInfoDTO;
use XGuard\Bot\Facebook\Domain\DTO\AdCampaignLearningStageInfoDTO;
use XGuard\Bot\Facebook\Domain\DTO\AdLabelDTO;
use XGuard\Bot\Facebook\Domain\DTO\AdPromotedObjectDTO;
use XGuard\Bot\Facebook\Domain\DTO\AdRecommendationDataDTO;
use XGuard\Bot\Facebook\Domain\DTO\AdRecommendationDTO;
use XGuard\Bot\Facebook\Domain\DTO\AdSetDTO;
use XGuard\Bot\Facebook\Domain\DTO\AgencyClientDeclarationDTO;
use XGuard\Bot\Facebook\Domain\DTO\AgeRangeDTO;
use XGuard\Bot\Facebook\Domain\DTO\ApplicationAppEventsConfigDTO;
use XGuard\Bot\Facebook\Domain\DTO\ApplicationDTO;
use XGuard\Bot\Facebook\Domain\DTO\ApplicationObjectStoreURLsDTO;
use XGuard\Bot\Facebook\Domain\DTO\ApplicationRestrictionInfoDTO;
use XGuard\Bot\Facebook\Domain\DTO\ApplicationSDKInfoDTO;
use XGuard\Bot\Facebook\Domain\DTO\AttributionSpecDTO;
use XGuard\Bot\Facebook\Domain\DTO\Authentication\AccessTokenDTO;
use XGuard\Bot\Facebook\Domain\DTO\BindingDTO;
use XGuard\Bot\Facebook\Domain\DTO\BusinessDTO;
use XGuard\Bot\Facebook\Domain\DTO\BusinessManagedPartnerEligibilityDTO;
use XGuard\Bot\Facebook\Domain\DTO\BusinessUserDTO;
use XGuard\Bot\Facebook\Domain\DTO\CampaignDTO;
use XGuard\Bot\Facebook\Domain\DTO\ChildEventDTO;
use XGuard\Bot\Facebook\Domain\DTO\ContextualBundlingSpecDTO;
use XGuard\Bot\Facebook\Domain\DTO\CoordinateDTO;
use XGuard\Bot\Facebook\Domain\DTO\CopyrightAttributionInsightsDTO;
use XGuard\Bot\Facebook\Domain\DTO\CoverPhotoDTO;
use XGuard\Bot\Facebook\Domain\DTO\CurrencyDTO;
use XGuard\Bot\Facebook\Domain\DTO\DeliveryCheckDTO;
use XGuard\Bot\Facebook\Domain\DTO\EngagementDTO;
use XGuard\Bot\Facebook\Domain\DTO\EventDTO;
use XGuard\Bot\Facebook\Domain\DTO\ExperienceDTO;
use XGuard\Bot\Facebook\Domain\DTO\ExtendedCreditEmailDTO;
use XGuard\Bot\Facebook\Domain\DTO\ExtendedCreditInvoiceGroupDTO;
use XGuard\Bot\Facebook\Domain\DTO\FeedTargetingDTO;
use XGuard\Bot\Facebook\Domain\DTO\FundingSourceDetailsDTO;
use XGuard\Bot\Facebook\Domain\DTO\IGUserDTO;
use XGuard\Bot\Facebook\Domain\DTO\LocationDTO;
use XGuard\Bot\Facebook\Domain\DTO\MailingAddressDTO;
use XGuard\Bot\Facebook\Domain\DTO\ManagedPartnerBusinessDTO;
use XGuard\Bot\Facebook\Domain\DTO\MessagingFeatureStatusDTO;
use XGuard\Bot\Facebook\Domain\DTO\MessengerDestinationPageWelcomeMessageDTO;
use XGuard\Bot\Facebook\Domain\DTO\MusicVideoCopyrightDTO;
use XGuard\Bot\Facebook\Domain\DTO\PageCategoryDTO;
use XGuard\Bot\Facebook\Domain\DTO\PageDTO;
use XGuard\Bot\Facebook\Domain\DTO\PageParkingDTO;
use XGuard\Bot\Facebook\Domain\DTO\PagePaymentOptionsDTO;
use XGuard\Bot\Facebook\Domain\DTO\PageRestaurantServicesDTO;
use XGuard\Bot\Facebook\Domain\DTO\PageRestaurantSpecialtiesDTO;
use XGuard\Bot\Facebook\Domain\DTO\PageStartDateDTO;
use XGuard\Bot\Facebook\Domain\DTO\PageStartInfoDTO;
use XGuard\Bot\Facebook\Domain\DTO\PaymentPricePointsDTO;
use XGuard\Bot\Facebook\Domain\DTO\PlaceDTO;
use XGuard\Bot\Facebook\Domain\DTO\PostDTO;
use XGuard\Bot\Facebook\Domain\DTO\PrivacyDTO;
use XGuard\Bot\Facebook\Domain\DTO\ProfileDTO;
use XGuard\Bot\Facebook\Domain\DTO\ReachFrequencySpecDTO;
use XGuard\Bot\Facebook\Domain\DTO\ShareDTO;
use XGuard\Bot\Facebook\Domain\DTO\SystemUserDTO;
use XGuard\Bot\Facebook\Domain\DTO\TargetingDTO;
use XGuard\Bot\Facebook\Domain\DTO\UserDTO;
use XGuard\Bot\Facebook\Domain\DTO\VideoDTO;
use XGuard\Bot\Facebook\Domain\DTO\VideoFormatDTO;
use XGuard\Bot\Facebook\Domain\DTO\VideoStatusDTO;
use XGuard\Bot\Facebook\Domain\DTO\VideoUploadLimitsDTO;
use XGuard\Bot\Facebook\Domain\DTO\VoipInfoDTO;

/**
 *
 */
interface DTOFactoryServiceInterface
{

    /**
     * @param array<string, mixed>|null $adAccount
     *
     * @return AdAccountDTO|null
     */
    public function createDTOFromAdAccount(?array $adAccount): ?AdAccountDTO;

    /**
     * @param array<string, mixed>|null $adAccountPromotableObjects
     *
     * @return AdAccountPromotableObjectsDTO|null
     */
    public function createDTOFromAdAccountPromotableObjects(
        ?array $adAccountPromotableObjects,
    ): ?AdAccountPromotableObjectsDTO;

    /**
     * @param array<string, mixed>|null $adBidAdjustments
     *
     * @return AdBidAdjustmentsDTO|null
     */
    public function createDTOFromAdBidAdjustments(?array $adBidAdjustments): ?AdBidAdjustmentsDTO;

    /**
     * @param array<string, mixed>|null $adCampaignBidConstraint
     *
     * @return AdCampaignBidConstraintDTO|null
     */
    public function createDTOFromAdCampaignBidConstraint(?array $adCampaignBidConstraint): ?AdCampaignBidConstraintDTO;

    /**
     * @param array<string, mixed>|null $adCampaignFrequencyControlSpecs
     *
     * @return array<AdCampaignFrequencyControlSpecsDTO|null>|null
     */
    public function createDTOFromAdCampaignFrequencyControlSpecs(
        ?array $adCampaignFrequencyControlSpecs,
    ): ?array;

    /**
     * @param array<string, mixed>|null $adCampaignFrequencyControlSpec
     *
     * @return AdCampaignFrequencyControlSpecsDTO|null
     */
    public function createDTOFromAdCampaignFrequencyControlSpec(
        ?array $adCampaignFrequencyControlSpec,
    ): ?AdCampaignFrequencyControlSpecsDTO;

    /**
     * @param array<string, mixed>|null $adCampaignIssuesInfo
     *
     * @return array<int, AdCampaignIssuesInfoDTO>|null
     */
    public function createDTOFromAdCampaignIssuesInfo(?array $adCampaignIssuesInfo): ?array;

    /**
     * @param array<string, mixed>|null $adCampaignIssuesInfo
     *
     * @return AdCampaignIssuesInfoDTO|null
     */
    public function createDTOFromAdCampaignIssueInfo(?array $adCampaignIssuesInfo): ?AdCampaignIssuesInfoDTO;

    /**
     * @param array<string, mixed>|null $adCampaignLearningStageInfo
     *
     * @return AdCampaignLearningStageInfoDTO|null
     */
    public function createDTOFromAdCampaignLearningStageInfo(
        ?array $adCampaignLearningStageInfo,
    ): ?AdCampaignLearningStageInfoDTO;

    /**
     * @param array<string, mixed>|null $adLabel
     *
     * @return AdLabelDTO|null
     */
    public function createDTOFromAdLabel(?array $adLabel): ?AdLabelDTO;

    /**
     * @param array<string, mixed>|null $adLabels
     *
     * @return AdLabelDTO[]|null
     */
    public function createDTOFromAdLabels(?array $adLabels): ?array;

    /**
     * @param array<string, mixed>|null $adPromotedObject
     *
     * @return AdPromotedObjectDTO|null
     */
    public function createDTOFromAdPromotedObject(?array $adPromotedObject): ?AdPromotedObjectDTO;

    /**
     * @param array<string, mixed>|null $adRecommendationData
     *
     * @return AdRecommendationDataDTO|null
     */
    public function createDTOFromAdRecommendationData(?array $adRecommendationData): ?AdRecommendationDataDTO;

    /**
     * @param array<string, mixed>|null $adRecommendation
     *
     * @return AdRecommendationDTO|null
     */
    public function createDTOFromAdRecommendation(?array $adRecommendation): ?AdRecommendationDTO;

    /**
     * @param array<string, mixed>|null $adRecommendations
     *
     * @return AdRecommendationDTO[]|null
     */
    public function createDTOFromAdRecommendations(?array $adRecommendations): ?array;

    /**
     * @param array<string, mixed>|null $adSet
     *
     * @return AdSetDTO|null
     */
    public function createDTOFromAdSet(?array $adSet): ?AdSetDTO;

    /**
     * @param array<string, mixed>|null $agencyClientDeclaration
     *
     * @return AgencyClientDeclarationDTO|null
     */
    public function createDTOFromAgencyClientDeclaration(?array $agencyClientDeclaration): ?AgencyClientDeclarationDTO;

    /**
     * @param array<string, mixed>|null $ageRange
     *
     * @return AgeRangeDTO|null
     */
    public function createDTOFromAgeRange(?array $ageRange): ?AgeRangeDTO;

    /**
     * @param array<string, mixed>|null $applicationAppEventsConfig
     *
     * @return ApplicationAppEventsConfigDTO|null
     */
    public function createDTOFromApplicationAppEventsConfig(
        ?array $applicationAppEventsConfig,
    ): ?ApplicationAppEventsConfigDTO;

    /**
     * @param array<string, mixed>|null $application
     *
     * @return ApplicationDTO|null
     */
    public function createDTOFromApplication(?array $application): ?ApplicationDTO;

    /**
     * @param array<string, mixed>|null $applicationObjectStoreURLs
     *
     * @return ApplicationObjectStoreURLsDTO|null
     */
    public function createDTOFromApplicationObjectStoreURLs(
        ?array $applicationObjectStoreURLs,
    ): ?ApplicationObjectStoreURLsDTO;

    /**
     * @param array<string, mixed>|null $applicationRestrictionInfo
     *
     * @return ApplicationRestrictionInfoDTO|null
     */
    public function createDTOFromApplicationRestrictionInfo(
        ?array $applicationRestrictionInfo,
    ): ?ApplicationRestrictionInfoDTO;

    /**
     * @param array<string, mixed>|null $applicationSDKInfo
     *
     * @return ApplicationSDKInfoDTO|null
     */
    public function createDTOFromApplicationSDKInfo(?array $applicationSDKInfo): ?ApplicationSDKInfoDTO;

    /**
     * @param array<string, mixed>|null $attributionSpec
     *
     * @return array<int, AttributionSpecDTO>|null
     */
    public function createDTOFromAttributionSpec(?array $attributionSpec): ?array;

    /**
     * @param array<string, mixed>|null $binding
     *
     * @return BindingDTO|null
     */
    public function createDTOFromBinding(?array $binding): ?BindingDTO;

    /**
     * @param array<string, mixed>|null $bindings
     *
     * @return BindingDTO[]|null
     */
    public function createDTOFromBindings(?array $bindings): ?array;

    /**
     * @param array<string, mixed>|null $business
     *
     * @return BusinessDTO|null
     */
    public function createDTOFromBusiness(?array $business): ?BusinessDTO;

    /**
     * @param array<string, mixed>|null $businessManagedPartnerEligibility
     *
     * @return BusinessManagedPartnerEligibilityDTO|null
     */
    public function createDTOFromBusinessManagedPartnerEligibility(
        ?array $businessManagedPartnerEligibility,
    ): ?BusinessManagedPartnerEligibilityDTO;

    /**
     * @param array<string, mixed>|null $businessUser
     *
     * @return BusinessUserDTO|null
     */
    public function createDTOFromBusinessUser(?array $businessUser): ?BusinessUserDTO;

    /**
     * @param array<string, mixed>|null $campaign
     *
     * @return CampaignDTO|null
     */
    public function createDTOFromCampaign(?array $campaign): ?CampaignDTO;

    /**
     * @param array<string, mixed>|null $childEvent
     *
     * @return ChildEventDTO|null
     */
    public function createDTOFromChildEvent(?array $childEvent): ?ChildEventDTO;

    /**
     * @param array<string, mixed>|null $childEvents
     *
     * @return ChildEventDTO[]|null
     */
    public function createDTOFromChildEvents(?array $childEvents): ?array;

    /**
     * @param array<string, mixed>|null $contextualBundlingSpec
     *
     * @return ContextualBundlingSpecDTO|null
     */
    public function createDTOFromContextualBundlingSpec(?array $contextualBundlingSpec): ?ContextualBundlingSpecDTO;

    /**
     * @param array<string, mixed>|null $coordinate
     *
     * @return CoordinateDTO|null
     */
    public function createDTOFromCoordinate(?array $coordinate): ?CoordinateDTO;

    /**
     * @param array<string, mixed>|null $copyrightAttributionInsights
     *
     * @return CopyrightAttributionInsightsDTO|null
     */
    public function createDTOFromCopyrightAttributionInsights(
        ?array $copyrightAttributionInsights,
    ): ?CopyrightAttributionInsightsDTO;

    /**
     * @param array<string, mixed>|null $coverPhoto
     *
     * @return CoverPhotoDTO|null
     */
    public function createDTOFromCoverPhoto(?array $coverPhoto): ?CoverPhotoDTO;

    /**
     * @param array<string, mixed>|null $currency
     *
     * @return CurrencyDTO|null
     */
    public function createDTOFromCurrency(?array $currency): ?CurrencyDTO;

    /**
     * @param array<string, mixed>|null $deliveryCheck
     *
     * @return array<DeliveryCheckDTO>|null
     */
    public function createDTOFromDeliveryCheck(?array $deliveryCheck): ?array;

    /**
     * @param array<string, mixed>|null $engagement
     *
     * @return EngagementDTO|null
     */
    public function createDTOFromEngagement(?array $engagement): ?EngagementDTO;

    /**
     * @param array<string, mixed>|null $event
     *
     * @return EventDTO|null
     */
    public function createDTOFromEvent(?array $event): ?EventDTO;

    /**
     * @param array<string, mixed>|null $experience
     *
     * @return ExperienceDTO|null
     */
    public function createDTOFromExperience(?array $experience): ?ExperienceDTO;

    /**
     * @param array<string, mixed>|null $experiences
     *
     * @return ExperienceDTO[]|null
     */
    public function createDTOFromExperiences(?array $experiences): ?array;

    /**
     * @param array<string, mixed>|null $extendedCreditEmail
     *
     * @return ExtendedCreditEmailDTO|null
     */
    public function createDTOFromExtendedCreditEmail(?array $extendedCreditEmail): ?ExtendedCreditEmailDTO;

    /**
     * @param array<string, mixed>|null $extendedCreditInvoiceGroup
     *
     * @return ExtendedCreditInvoiceGroupDTO|null
     */
    public function createDTOFromExtendedCreditInvoiceGroup(
        ?array $extendedCreditInvoiceGroup,
    ): ?ExtendedCreditInvoiceGroupDTO;

    /**
     * @param array<string, mixed>|null $feedTargeting
     *
     * @return FeedTargetingDTO|null
     */
    public function createDTOFromFeedTargeting(?array $feedTargeting): ?FeedTargetingDTO;

    /**
     * @param array<string, mixed>|null $fundingSourceDetails
     *
     * @return FundingSourceDetailsDTO|null
     */
    public function createDTOFromFundingSourceDetails(?array $fundingSourceDetails): ?FundingSourceDetailsDTO;

    /**
     * @param array<string, mixed>|null $iGUser
     *
     * @return IGUserDTO|null
     */
    public function createDTOFromIGUser(?array $iGUser): ?IGUserDTO;

    /**
     * @param array<string, mixed>|null $location
     *
     * @return LocationDTO|null
     */
    public function createDTOFromLocation(?array $location): ?LocationDTO;

    /**
     * @param array<string, mixed>|null $mailingAddress
     *
     * @return MailingAddressDTO|null
     */
    public function createDTOFromMailingAddress(?array $mailingAddress): ?MailingAddressDTO;

    /**
     * @param array<string, mixed>|null $managedPartnerBusiness
     *
     * @return ManagedPartnerBusinessDTO|null
     */
    public function createDTOFromManagedPartnerBusiness(?array $managedPartnerBusiness): ?ManagedPartnerBusinessDTO;

    /**
     * @param array<string, mixed>|null $messagingFeatureStatus
     *
     * @return MessagingFeatureStatusDTO|null
     */
    public function createDTOFromMessagingFeatureStatus(?array $messagingFeatureStatus): ?MessagingFeatureStatusDTO;

    /**
     * @param array<string, mixed>|null $messengerDestinationPageWelcomeMessage
     *
     * @return MessengerDestinationPageWelcomeMessageDTO|null
     */
    public function createDTOFromMessengerDestinationPageWelcomeMessage(
        ?array $messengerDestinationPageWelcomeMessage,
    ): ?MessengerDestinationPageWelcomeMessageDTO;

    /**
     * @param array<string, mixed>|null $musicVideoCopyright
     *
     * @return MusicVideoCopyrightDTO|null
     */
    public function createDTOFromMusicVideoCopyright(?array $musicVideoCopyright): ?MusicVideoCopyrightDTO;

    /**
     * @param array<string, mixed>|null $pageCategory
     *
     * @return PageCategoryDTO|null
     */
    public function createDTOFromPageCategory(?array $pageCategory): ?PageCategoryDTO;

    /**
     * @param array<string, mixed>|null $pageCategories
     *
     * @return PageCategoryDTO[]|null
     */
    public function createDTOFromPageCategories(?array $pageCategories): ?array;

    /**
     * @param array<string, mixed>|null $page
     *
     * @return PageDTO|null
     */
    public function createDTOFromPage(?array $page): ?PageDTO;

    /**
     * @param array<string, mixed>|null $pageParking
     *
     * @return PageParkingDTO|null
     */
    public function createDTOFromPageParking(?array $pageParking): ?PageParkingDTO;

    /**
     * @param array<string, mixed>|null $pagePaymentOptions
     *
     * @return PagePaymentOptionsDTO|null
     */
    public function createDTOFromPagePaymentOptions(?array $pagePaymentOptions): ?PagePaymentOptionsDTO;

    /**
     * @param array<string, mixed>|null $pageRestaurantServices
     *
     * @return PageRestaurantServicesDTO|null
     */
    public function createDTOFromPageRestaurantServices(?array $pageRestaurantServices): ?PageRestaurantServicesDTO;

    /**
     * @param array<string, mixed>|null $pageRestaurantSpecialties
     *
     * @return PageRestaurantSpecialtiesDTO|null
     */
    public function createDTOFromPageRestaurantSpecialties(
        ?array $pageRestaurantSpecialties,
    ): ?PageRestaurantSpecialtiesDTO;

    /**
     * @param array<string, mixed>|null $pageStartDate
     *
     * @return PageStartDateDTO|null
     */
    public function createDTOFromPageStartDate(?array $pageStartDate): ?PageStartDateDTO;

    /**
     * @param array<string, mixed>|null $pageStartInfo
     *
     * @return PageStartInfoDTO|null
     */
    public function createDTOFromPageStartInfo(?array $pageStartInfo): ?PageStartInfoDTO;

    /**
     * @param array<string, mixed>|null $paymentPricePoints
     *
     * @return PaymentPricePointsDTO|null
     */
    public function createDTOFromPaymentPricePoints(?array $paymentPricePoints): ?PaymentPricePointsDTO;

    /**
     * @param array<string, mixed>|null $place
     *
     * @return PlaceDTO|null
     */
    public function createDTOFromPlace(?array $place): ?PlaceDTO;

    /**
     * @param array<string, mixed>|null $post
     *
     * @return PostDTO|null
     */
    public function createDTOFromPost(?array $post): ?PostDTO;

    /**
     * @param array<string, mixed>|null $privacy
     *
     * @return PrivacyDTO|null
     */
    public function createDTOFromPrivacy(?array $privacy): ?PrivacyDTO;

    /**
     * @param array<string, mixed>|null $profile
     *
     * @return ProfileDTO|null
     */
    public function createDTOFromProfile(?array $profile): ?ProfileDTO;

    /**
     * @param array<string, mixed>|null $reachFrequencySpec
     *
     * @return ReachFrequencySpecDTO|null
     */
    public function createDTOFromReachFrequencySpec(?array $reachFrequencySpec): ?ReachFrequencySpecDTO;

    /**
     * @param array<string, mixed>|null $share
     *
     * @return ShareDTO|null
     */
    public function createDTOFromShare(?array $share): ?ShareDTO;

    /**
     * @param array<string, mixed>|null $systemUser
     *
     * @return SystemUserDTO|null
     */
    public function createDTOFromSystemUser(?array $systemUser): ?SystemUserDTO;

    /**
     * @param array<string, mixed>|null $targeting
     *
     * @return TargetingDTO|null
     */
    public function createDTOFromTargeting(?array $targeting): ?TargetingDTO;

    /**
     * @param array<string, mixed>|null $user
     *
     * @return UserDTO|null
     */
    public function createDTOFromUser(?array $user): ?UserDTO;

    /**
     * @param array<string, mixed>|null $users
     *
     * @return UserDTO[]|null
     */
    public function createDTOFromUsers(?array $users): ?array;

    /**
     * @param array<string, mixed>|null $video
     *
     * @return VideoDTO|null
     */
    public function createDTOFromVideo(?array $video): ?VideoDTO;

    /**
     * @param array<string, mixed>|null $videoFormat
     *
     * @return VideoFormatDTO|null
     */
    public function createDTOFromVideoFormat(?array $videoFormat): ?VideoFormatDTO;

    /**
     * @param array<string, mixed>|null $videoFormats
     *
     * @return VideoFormatDTO[]|null
     */
    public function createDTOFromVideoFormats(?array $videoFormats): ?array;

    /**
     * @param array<string, mixed>|null $videoStatus
     *
     * @return VideoStatusDTO|null
     */
    public function createDTOFromVideoStatus(?array $videoStatus): ?VideoStatusDTO;

    /**
     * @param array<string, mixed>|null $videoUploadLimits
     *
     * @return VideoUploadLimitsDTO|null
     */
    public function createDTOFromVideoUploadLimits(?array $videoUploadLimits): ?VideoUploadLimitsDTO;

    /**
     * @param array<string, mixed>|null $voipInfo
     *
     * @return VoipInfoDTO|null
     */
    public function createDTOFromVoipInfo(?array $voipInfo): ?VoipInfoDTO;

    /**
     * @param array<string, mixed>|null $userApplicationBusinessUser
     *
     * @return UserDTO|ApplicationDTO|BusinessUserDTO|null
     */
    public function createDTOFromUserApplicationBusinessUser(
        ?array $userApplicationBusinessUser,
    ): null|UserDTO|ApplicationDTO|BusinessUserDTO;

    /**
     * @param array<string, mixed>|null $businessUserSystemUser
     *
     * @return BusinessUserDTO|SystemUserDTO|null
     */
    public function createDTOFromBusinessUserSystemUser(
        ?array $businessUserSystemUser,
    ): null|BusinessUserDTO|SystemUserDTO;

    /**
     * @param array<string, mixed>|null $userPage
     *
     * @return UserDTO|PageDTO|null
     */
    public function createDTOFromUserPage(?array $userPage): null|UserDTO|PageDTO;

    /**
     * @param array<string, mixed>|null $accessToken
     *
     * @return AccessTokenDTO|null
     */
    public function createDTOFromAccessToken(?array $accessToken): ?AccessTokenDTO;

    /**
     * @param string|null ...$arrayOfStrings
     *
     * @return string[]|null
     */
    public function checkArrayOfStrings(?string ...$arrayOfStrings): ?array;

    /**
     * @param int|null ...$arrayOfIntegers
     *
     * @return int[]|null
     */
    public function checkArrayOfIntegers(?int ...$arrayOfIntegers): ?array;

    /**
     * @param array<int, array<int, int|null>>|null $arrayOfArrayOfIntegers
     *
     * @return array<int, array<int, int>>|null
     */
    public function checkArrayOfArrayOfIntegers(?array $arrayOfArrayOfIntegers): ?array;

    /**
     * @param bool|null ...$arrayOfBooleans
     *
     * @return bool[]|null
     */
    public function checkArrayOfBooleans(?bool ...$arrayOfBooleans): ?array;

    /**
     * @param array<string, mixed>|null $map
     *
     * @return string[]|null
     * @example ['KEY'=>'VALUE']
     */
    public function checkArrayAsMap(?array $map): ?array;
}
