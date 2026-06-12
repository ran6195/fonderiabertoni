<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Integrations\GooglePlaces\Api;

use ZOOlanders\YOOessentials\Integrations\Google\Api\GoogleApi;

// https://developers.google.com/maps/documentation/places/web-service
class GooglePlacesApi extends GoogleApi implements GooglePlacesApiInterface
{
    public const API_SEARCH_TEXT = 'https://places.googleapis.com/v1/places:searchText';
    public const API_PLACE_DETAILS = 'https://places.googleapis.com/v1/places/';

    private array $requestHeaders = [];

    public const FIELDS_PLACE = [
        'name',
        'displayName',
        'id',
        'reviews',
        'rating',
        'regularOpeningHours',
        'currentOpeningHours',
        'websiteUri',
        'photos',
        'formattedAddress',
        'location',
        'googleMapsUri',
        'nationalPhoneNumber',
        'internationalPhoneNumber',
        'shortFormattedAddress',
    ];

    public const FIELDS_SEARCH = [
        'places.id',
        'places.displayName',
        'places.formattedAddress'
    ];

    public function place(string $placeId, array $fields = self::FIELDS_PLACE): array
    {
        return $this
            ->withRequestHeaders([
                'X-Goog-Api-Key' => $this->apiKey,
                'X-Goog-FieldMask' => implode(',', $fields),
            ])
            ->get(self::API_PLACE_DETAILS . $placeId);
    }

    public function search(string $search, array $fields = self::FIELDS_SEARCH): array
    {
        $result = $this
            ->withRequestHeaders([
                'X-Goog-Api-Key' => $this->apiKey,
                'X-Goog-FieldMask' => implode(',', $fields),
            ])
            ->post(self::API_SEARCH_TEXT, [
                'textQuery' => $search
            ]);

        return $result['places'] ?? [];
    }

    protected function getHeaders(): array
    {
        $headers = parent::getHeaders();
        $headers += $this->requestHeaders();

        return $headers;
    }

    private function withRequestHeaders(array $headers): self
    {
        $this->requestHeaders = array_merge($this->requestHeaders, $headers);

        return $this;
    }

    private function requestHeaders(): array
    {
        $headers = $this->requestHeaders;
        $this->requestHeaders = [];

        return $headers;
    }
}
