<?php
/**
 * @package   Essentials YOOtheme Pro 3.0.7 build 0519.1530
 * @author    ZOOlanders https://www.zoolanders.com
 * @copyright Copyright (C) Joolanders, SL
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 */

namespace ZOOlanders\YOOessentials\Source\Provider\GooglePlaces;

use function YOOtheme\app;
use YOOtheme\Event;
use ZOOlanders\YOOessentials\Auth\Auth;
use ZOOlanders\YOOessentials\Auth\AuthManager;
use ZOOlanders\YOOessentials\Integrations\GooglePlaces\Api\GooglePlacesApiInterface;
use ZOOlanders\YOOessentials\Source\Provider\GooglePlaces\Type\GooglePlaceAuthorType;
use ZOOlanders\YOOessentials\Source\Provider\GooglePlaces\Type\GooglePlaceOpeningHours;
use ZOOlanders\YOOessentials\Source\Provider\GooglePlaces\Type\GooglePlacePhotoType;
use ZOOlanders\YOOessentials\Source\Provider\GooglePlaces\Type\GooglePlaceQueryType;
use ZOOlanders\YOOessentials\Source\Provider\GooglePlaces\Type\GooglePlaceReviewType;
use ZOOlanders\YOOessentials\Source\Provider\GooglePlaces\Type\GooglePlaceType;
use ZOOlanders\YOOessentials\Source\Resolver\HasCacheTimes;
use ZOOlanders\YOOessentials\Source\Type\AbstractSourceType;
use ZOOlanders\YOOessentials\Source\Type\SourceInterface;

class GooglePlacesSource extends AbstractSourceType implements HasCacheTimes
{
    public string $account;

    public string $placeId;

    private ?GooglePlacesApiInterface $api = null;

    public function bind(array $config): SourceInterface
    {
        parent::bind($config);

        $this->account = $config['account'] ?? '';
        $this->placeId = $config['placeId'] ?? '';

        return $this;
    }

    public function types(): array
    {
        return [
            new GooglePlaceOpeningHours(),
            new GooglePlaceAuthorType(),
            new GooglePlacePhotoType(),
            new GooglePlaceReviewType(),
            new GooglePlaceType(),
            new GooglePlaceQueryType($this)
        ];
    }

    public function defaultName(): string
    {
        return 'Google Places';
    }

    public function auth(): ?Auth
    {
        return app(AuthManager::class)->auth($this->account);
    }

    public function api(): GooglePlacesApiInterface
    {
        if ($this->api) {
            return $this->api;
        }

        if (!$this->auth()) {
            Event::emit('yooessentials.error', [
                'addon' => 'source',
                'provider' => 'google-places',
                'error' => 'Missing Auth',
            ]);
        }

        return $this->api = app(GooglePlacesApiInterface::class)->withApiKey($this->auth()->key);
    }

    public function defaultCacheTime(): int
    {
        return $this->config('cache_default', HasCacheTimes::DEFAULT_CACHE_TIME);
    }

    public function minCacheTime(): int
    {
        return 0;
    }
}
